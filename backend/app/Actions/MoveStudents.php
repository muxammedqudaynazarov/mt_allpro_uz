<?php

namespace App\Actions;

use App\Models\Group;
use App\Models\Student;
use App\Models\StudentAlias;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Talabalarni boshqa guruhga o'tkazadi (masalan, Zoom ismi bo'yicha noto'g'ri guruhda
 * aniqlangan yoki guruhi almashgan talaba). Zoom ID va ismlar ham yangi guruhga o'tadi —
 * keyingi darslarda shu guruhda taniladi; yangi guruhda shu kalit boshqa talabaga
 * tegishli bo'lsa, o'sha talabada qoladi. Yangi guruhda xuddi shu HEMIS ID li talaba
 * bo'lsa — ikkalasi birlashtiriladi. O'tgan darslardagi qatnashuv talabada qoladi.
 */
class MoveStudents
{
    public function __construct(private readonly MergeStudents $merge) {}

    /**
     * @param  Collection<int, Student>  $students
     * @return array{moved: int, merged: int}
     */
    public function handle(Collection $students, Group $target, User $actor): array
    {
        $merged = 0;
        $from = $students->first()?->group;

        $groupIds = $students->pluck('group_id')->push($target->id)->unique()->sort()->values()->all();
        SyncLessonAttendance::withGroupLocks($groupIds, function () use ($students, $target, $actor, &$merged) {
            DB::transaction(function () use ($students, $target, $actor, &$merged) {
                foreach ($students as $student) {
                    // Yangi guruhda shu HEMIS ID li talaba bor — bu o'sha talaba: o'tkazilgach birlashtiriladi.
                    $same = $student->hemis_id
                        ? Student::query()->where('group_id', $target->id)->where('hemis_id', $student->hemis_id)->first()
                        : null;

                    $taken = StudentAlias::query()->where('group_id', $target->id)->get(['type', 'value'])
                        ->map(fn (StudentAlias $alias) => $alias->type.'|'.$alias->value)->flip();
                    foreach (StudentAlias::query()->where('student_id', $student->id)->get() as $alias) {
                        $taken->has($alias->type.'|'.$alias->value) ? $alias->delete() : $alias->forceFill(['group_id' => $target->id])->save();
                    }
                    $student->forceFill(['group_id' => $target->id] + ($same ? ['hemis_id' => null] : []))->save();

                    if ($same) {
                        $this->merge->handle($same, collect([$student]), $actor);
                        $merged++;
                    }
                }
            });
        });

        Audit::log('student.moved', 'Talabalar boshqa guruhga oʻtkazildi: :names (:from → :to)', $target, ['student_ids' => $students->pluck('id')->all()], $actor, [
            'names' => $students->map(fn (Student $student) => $student->displayName())->implode(', '),
            'from' => $from?->name,
            'to' => $target->name,
        ]);

        return ['moved' => $students->count(), 'merged' => $merged];
    }
}
