<?php

namespace App\Http\Controllers\Api;

use App\Actions\MergeStudents;
use App\Actions\MoveStudents;
use App\Actions\SyncStudentsFromHemis;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Lesson;
use App\Models\Student;
use App\Models\ZoomParticipation;
use App\Services\Hemis\HemisStudentApi;
use App\Support\Audit;
use App\Support\PersonName;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * Guruh talabalari va ularning davr bo'yicha davomati. Talabalar Zoom'dagi ismi
 * bo'yicha avtomatik paydo bo'ladi; administrator bir talabaning turli yozuvlarini
 * birlashtiradi, nomini to'g'rilaydi yoki "talaba emas" deb belgilaydi.
 */
class StudentController extends Controller
{
    public function index(Request $request, Group $group): JsonResponse
    {
        Gate::authorize('manageStudents', $group);
        $data = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);
        $from = isset($data['from']) ? Carbon::parse($data['from'])->startOfDay() : now()->subDays(29)->startOfDay();
        $to = isset($data['to']) ? Carbon::parse($data['to'])->endOfDay() : now()->endOfDay();

        $lessons = Lesson::query()
            ->forGroup($group->id)
            ->where('zoom_state', Lesson::ZOOM_ENDED)
            ->whereNotNull('attendance_synced_at')
            ->whereBetween('starts_at', [$from, $to])
            ->get(['id', 'zoom_minutes', 'zoom_started_at', 'zoom_ended_at']);
        $lessonIds = $lessons->pluck('id');
        $heldSeconds = $lessons->sum(fn (Lesson $lesson) => ($lesson->actualMinutes() ?? 0) * 60);
        $inPeriod = fn (Builder $q) => $q->whereIn('lesson_id', $lessonIds);

        $students = Student::query()
            ->where('group_id', $group->id)
            ->withCount(['attendances as lessons_attended' => $inPeriod])
            ->withSum(['attendances as seconds' => $inPeriod], 'seconds')
            ->withAvg(['attendances as avg_late_seconds' => $inPeriod], 'late_seconds')
            ->withMax(['attendances as last_seen_at' => $inPeriod], 'first_joined_at')
            ->get();

        $names = ZoomParticipation::query()
            ->whereIn('student_id', $students->pluck('id'))
            ->select(['student_id', 'name'])
            ->distinct()
            ->get()
            ->groupBy('student_id');

        return response()->json(['data' => [
            'group' => ['id' => $group->id, 'name' => $group->name, 'course' => $group->course],
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'lessons_held' => $lessons->count(),
            'hemis' => [
                'enabled' => app(HemisStudentApi::class)->enabled(),
                // "Talaba emas" deb belgilanganlar HEMIS'dan so'ralmaydi.
                'pending' => $students->filter(fn (Student $student) => ! $student->is_ignored && $student->hemisStatus() === 'pending')->count(),
            ],
            'students' => $students
                ->map(fn (Student $student) => [
                    'id' => $student->id,
                    'name' => $student->displayName(),
                    'hemis_id' => $student->hemis_id,
                    'hemis_status' => $student->hemisStatus(),
                    'hemis_error' => $student->hemis_error,
                    'picture_url' => $student->picture_url,
                    'ignored' => $student->is_ignored,
                    'names' => $names->get($student->id, collect())->pluck('name')->map(fn (string $name) => PersonName::upper($name))->unique()->values()->all(),
                    'lessons_attended' => (int) $student->lessons_attended,
                    'minutes' => (int) round(((int) $student->seconds) / 60),
                    'percent' => $heldSeconds > 0 ? min(100, (int) round(((int) $student->seconds) * 100 / $heldSeconds)) : null,
                    'avg_late_minutes' => $student->avg_late_seconds !== null ? (int) round($student->avg_late_seconds / 60) : null,
                    'last_seen_at' => $student->last_seen_at ? Carbon::parse($student->last_seen_at)->toIso8601String() : null,
                ])
                ->sortBy([['ignored', 'asc'], fn (array $a, array $b) => strcmp(mb_strtolower($a['name']), mb_strtolower($b['name']))])
                ->values(),
        ]]);
    }

    public function update(Request $request, Student $student): JsonResponse
    {
        Gate::authorize('manageStudents', $student->group);
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'min:1', 'max:120'],
            'ignored' => ['sometimes', 'boolean'],
            'hemis_id' => ['sometimes', 'nullable', 'string', 'max:32', 'regex:/^[0-9A-Za-z-]+$/', Rule::unique('students', 'hemis_id')->where('group_id', $student->group_id)->ignore($student->id)],
        ], [
            'hemis_id.regex' => __('HEMIS ID faqat raqam va harflardan iborat boʻladi.'),
            'hemis_id.unique' => __('Bu HEMIS ID guruhdagi boshqa talabaga kiritilgan.'),
        ]);

        $changes = [];
        if (array_key_exists('name', $data) && trim($data['name']) !== $student->name) {
            $student->name = trim($data['name']);
            $changes[] = 'name';
        }
        if (array_key_exists('ignored', $data) && $data['ignored'] !== $student->is_ignored) {
            $student->is_ignored = $data['ignored'];
            $changes[] = 'ignored';
        }
        if (array_key_exists('hemis_id', $data)) {
            $hemisId = filled($data['hemis_id']) ? trim($data['hemis_id']) : null;
            if ($hemisId !== $student->hemis_id) {
                $student->hemis_id = $hemisId;
                // Yangi ID uchun ma'lumot HEMIS SYNC'da olinadi; ID o'chirilsa — rasm ham.
                $student->hemis_error = null;
                if (! $hemisId) {
                    $student->picture_url = null;
                    $student->hemis_synced_id = null;
                }
                $changes[] = 'hemis_id';
            }
        }
        if ($changes) {
            $student->save();
            Audit::log('student.updated', 'Talaba maʼlumotlari oʻzgartirildi: :name (:fields)', $student, replace: ['name' => $student->displayName(), 'fields' => implode(', ', $changes)]);
        }

        return response()->json(['data' => [
            'id' => $student->id,
            'name' => $student->displayName(),
            'ignored' => $student->is_ignored,
            'hemis_id' => $student->hemis_id,
            'hemis_status' => $student->hemisStatus(),
        ]]);
    }

    /** HEMIS SYNC: o'zgargan HEMIS ID'lar uchun haqiqiy F.I.Sh. va rasm. */
    public function hemisSync(Group $group, SyncStudentsFromHemis $sync): JsonResponse
    {
        Gate::authorize('manageStudents', $group);

        return response()->json(['data' => $sync->handle($group)]);
    }

    /** Tanlangan talabalarni boshqa guruhga o'tkazish. */
    public function move(Request $request, Group $group, MoveStudents $move): JsonResponse
    {
        Gate::authorize('manageStudents', $group);
        $data = $request->validate([
            'student_ids' => ['required', 'array', 'min:1', 'max:100'],
            'student_ids.*' => ['integer', 'distinct', Rule::exists('students', 'id')->where('group_id', $group->id)],
            'group_id' => ['required', 'integer', Rule::notIn([$group->id]), Rule::exists('groups', 'id')->whereNull('deleted_at')->where('is_active', true)],
        ], [
            'group_id.required' => __('Guruhni tanlang.'),
            'group_id.not_in' => __('Talabalar allaqachon shu guruhda.'),
            'group_id.exists' => __('Tanlangan guruh topilmadi yoki nofaol.'),
        ]);
        $target = Group::findOrFail($data['group_id']);
        Gate::authorize('manageStudents', $target);

        $students = Student::query()->whereIn('id', $data['student_ids'])->with('group')->get();

        return response()->json(['data' => $move->handle($students, $target, $request->user()) + ['group' => ['id' => $target->id, 'name' => $target->name]]]);
    }

    public function merge(Request $request, Group $group, MergeStudents $merge): JsonResponse
    {
        Gate::authorize('manageStudents', $group);
        $inGroup = Rule::exists('students', 'id')->where('group_id', $group->id);
        $data = $request->validate([
            'target_id' => ['required', 'integer', $inGroup],
            'source_ids' => ['required', 'array', 'min:1', 'max:50'],
            'source_ids.*' => ['integer', 'distinct', $inGroup],
        ]);

        $target = Student::findOrFail($data['target_id']);
        $sources = Student::query()->whereIn('id', $data['source_ids'])->where('id', '!=', $target->id)->get();
        abort_if($sources->isEmpty(), 422, __('Birlashtirish uchun kamida ikki talabani tanlang.'));

        $merge->handle($target, $sources, $request->user());

        return response()->json(['data' => ['id' => $target->id, 'name' => $target->displayName(), 'merged' => $sources->count()]]);
    }
}
