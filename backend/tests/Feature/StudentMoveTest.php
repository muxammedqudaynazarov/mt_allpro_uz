<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\Lesson;
use App\Models\LessonAttendance;
use App\Models\Student;
use App\Models\StudentAlias;
use App\Models\User;
use App\Models\ZoomParticipation;
use App\Support\StudentName;
use App\Support\StudentResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Talabani boshqa guruhga o'tkazish. */
class StudentMoveTest extends TestCase
{
    use RefreshDatabase;

    private function student(Group $group, string $name, ?string $zoomId = null, ?string $hemisId = null): Student
    {
        $student = Student::create(['group_id' => $group->id, 'name' => $name, 'hemis_id' => $hemisId]);
        StudentAlias::create(['student_id' => $student->id, 'group_id' => $group->id, 'type' => StudentAlias::NAME, 'value' => StudentName::key($name)]);
        if ($zoomId) {
            StudentAlias::create(['student_id' => $student->id, 'group_id' => $group->id, 'type' => StudentAlias::ZOOM_ID, 'value' => $zoomId]);
        }

        return $student;
    }

    public function test_student_moves_with_aliases_and_keeps_past_attendance(): void
    {
        $from = Group::factory()->create(['name' => '101']);
        $to = Group::factory()->create(['name' => '102']);
        $ali = $this->student($from, 'Ali Valiyev', 'zoom-ali');
        $lesson = Lesson::factory()->finished()->create(['group_id' => $from->id]);
        LessonAttendance::create(['lesson_id' => $lesson->id, 'student_id' => $ali->id, 'first_joined_at' => $lesson->starts_at, 'last_left_at' => $lesson->ends_at, 'seconds' => 3600, 'late_seconds' => 0, 'sessions' => 1]);
        $admin = User::factory()->education()->create();

        $this->actingAsUser($admin)->postJson("/api/groups/{$from->id}/students/move", ['student_ids' => [$ali->id], 'group_id' => $to->id])
            ->assertOk()
            ->assertJsonPath('data.moved', 1)
            ->assertJsonPath('data.merged', 0)
            ->assertJsonPath('data.group.name', '102');

        $this->assertSame($to->id, $ali->fresh()->group_id);
        $this->assertSame([$to->id], StudentAlias::where('student_id', $ali->id)->distinct()->pluck('group_id')->all());
        $this->assertDatabaseHas('lesson_attendances', ['lesson_id' => $lesson->id, 'student_id' => $ali->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'student.moved']);
        $this->actingAsUser($admin)->getJson("/api/groups/{$from->id}/students?from=2026-01-01&to=2027-01-01")->assertJsonCount(0, 'data.students');

        // Keyingi darslarda yangi guruhda Zoom ID bo'yicha taniladi.
        $this->assertSame($ali->id, (new StudentResolver)->resolve($to->id, 'Boshqa ism', null, 'zoom-ali')->id);
    }

    public function test_conflicting_keys_stay_with_target_student_and_same_hemis_id_is_merged(): void
    {
        $from = Group::factory()->create();
        $to = Group::factory()->create();
        $namesake = $this->student($to, 'Ali Valiyev');
        $ali = $this->student($from, 'Ali Valiyev', 'zoom-ali');
        $guli = $this->student($from, 'Guli (telefon)', null, '3222011');
        $official = $this->student($to, 'SAIDOVA GULI', null, '3222011');
        $lesson = Lesson::factory()->finished()->create(['group_id' => $from->id]);
        ZoomParticipation::create(['lesson_id' => $lesson->id, 'meeting_uuid' => 'u', 'name' => 'Guli (telefon)', 'is_host' => false, 'student_id' => $guli->id, 'joined_at' => $lesson->starts_at, 'left_at' => $lesson->ends_at]);

        $this->actingAsUser(User::factory()->superAdmin()->create())
            ->postJson("/api/groups/{$from->id}/students/move", ['student_ids' => [$ali->id, $guli->id], 'group_id' => $to->id])
            ->assertOk()
            ->assertJsonPath('data.moved', 2)
            ->assertJsonPath('data.merged', 1);

        // Ism kaliti yangi guruhda boshqa talabaniki — o'shanda qoladi; Zoom ID ko'chadi.
        $this->assertSame($namesake->id, StudentAlias::where(['group_id' => $to->id, 'type' => StudentAlias::NAME, 'value' => StudentName::key('Ali Valiyev')])->value('student_id'));
        $this->assertSame($ali->id, StudentAlias::where(['group_id' => $to->id, 'type' => StudentAlias::ZOOM_ID, 'value' => 'zoom-ali'])->value('student_id'));
        // Shu HEMIS ID li talaba bilan birlashtirildi: qatnashuv unga o'tdi.
        $this->assertModelMissing($guli);
        $this->assertSame($official->id, ZoomParticipation::where('lesson_id', $lesson->id)->value('student_id'));
        $this->assertDatabaseHas('lesson_attendances', ['lesson_id' => $lesson->id, 'student_id' => $official->id]);
    }

    public function test_move_is_validated(): void
    {
        $from = Group::factory()->create();
        $to = Group::factory()->create();
        $inactive = Group::factory()->create(['is_active' => false]);
        $ali = $this->student($from, 'Ali');
        $stranger = $this->student($to, 'Vali');
        $admin = User::factory()->education()->create();
        $move = fn (array $payload, ?User $user = null) => $this->actingAsUser($user ?? $admin)->postJson("/api/groups/{$from->id}/students/move", $payload);

        $move(['student_ids' => [$ali->id], 'group_id' => $from->id])->assertStatus(422)->assertJsonValidationErrors('group_id');
        $move(['student_ids' => [$ali->id], 'group_id' => $inactive->id])->assertStatus(422)->assertJsonValidationErrors('group_id');
        $move(['student_ids' => [$stranger->id], 'group_id' => $to->id])->assertStatus(422)->assertJsonValidationErrors('student_ids.0');
        $move(['student_ids' => [$ali->id], 'group_id' => $to->id], User::factory()->create())->assertForbidden();
        $this->assertSame($from->id, $ali->fresh()->group_id);
    }
}
