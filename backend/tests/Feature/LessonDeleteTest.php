<?php

namespace Tests\Feature;

use App\Actions\MaterializeSeries;
use App\Enums\LessonStatus;
use App\Models\Group;
use App\Models\Lesson;
use App\Models\LessonSeries;
use App\Models\LessonSlot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Bekor qilingan darsni Administrator o'chiradi. */
class LessonDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_deletes_cancelled_lesson_and_its_zoom_meeting(): void
    {
        $this->fakeZoom(['api.zoom.us/v2/meetings/*' => Http::response(null, 204)]);
        $admin = User::factory()->superAdmin()->create();
        $lesson = Lesson::factory()->create(['status' => LessonStatus::Cancelled, 'zoom_meeting_id' => '81234567890']);

        $this->actingAsUser($admin)->getJson('/api/lessons?status=cancelled')->assertJsonPath('data.0.can.delete', true);
        $this->actingAsUser($admin)->deleteJson("/api/lessons/{$lesson->id}")->assertNoContent();

        $this->assertModelMissing($lesson);
        $this->assertDatabaseMissing('lesson_group', ['lesson_id' => $lesson->id]);
        Http::assertSent(fn (Request $request) => $request->method() === 'DELETE' && str_ends_with($request->url(), '/meetings/81234567890'));
        $this->assertDatabaseHas('audit_logs', ['action' => 'lesson.deleted', 'user_id' => $admin->id]);
    }

    public function test_only_admin_and_only_cancelled_lessons(): void
    {
        $this->fakeZoom();
        $admin = User::factory()->superAdmin()->create();
        $cancelled = Lesson::factory()->create(['status' => LessonStatus::Cancelled]);
        $scheduled = Lesson::factory()->create();
        $finished = Lesson::factory()->finished()->create();

        $this->actingAsUser($admin)->deleteJson("/api/lessons/{$scheduled->id}")->assertForbidden();
        $this->actingAsUser($admin)->deleteJson("/api/lessons/{$finished->id}")->assertForbidden();
        $this->actingAsUser(User::factory()->education()->create())->deleteJson("/api/lessons/{$cancelled->id}")->assertForbidden();
        $this->actingAsUser($cancelled->teacher)->deleteJson("/api/lessons/{$cancelled->id}")->assertForbidden();
        $this->actingAsUser($cancelled->teacher)->getJson('/api/lessons?status=cancelled')->assertJsonPath('data.0.can.delete', false);
        $this->assertSame(3, Lesson::count());
    }

    public function test_zoom_failure_does_not_block_and_weekly_day_stays_cancelled(): void
    {
        $wednesday = now()->next(Carbon::WEDNESDAY)->setTime(12, 10);
        $this->travelTo($wednesday);
        $this->fakeZoom(['api.zoom.us/v2/meetings/*' => Http::response(['message' => 'server error'], 500)]);
        $admin = User::factory()->superAdmin()->create();
        $series = LessonSeries::create([
            'user_id' => User::factory()->create()->id,
            'group_id' => Group::factory()->create()->id,
            'lesson_slot_id' => LessonSlot::factory()->create(['starts_at' => '13:00'])->id,
            'weekday' => 3,
            'starts_on' => today()->toDateString(),
        ]);
        $lesson = Lesson::factory()->create([
            'lesson_series_id' => $series->id, 'group_id' => $series->group_id, 'status' => LessonStatus::Cancelled,
            'starts_at' => $wednesday->copy()->setTime(13, 0), 'ends_at' => $wednesday->copy()->setTime(14, 20),
        ]);

        $this->actingAsUser($admin)->deleteJson("/api/lessons/{$lesson->id}")->assertNoContent();
        $this->assertDatabaseHas('lesson_series_skips', ['lesson_series_id' => $series->id]);

        // Tizim shu kunga darsni qayta yaratmaydi.
        $this->assertSame(['created' => 0, 'failed' => 0], app(MaterializeSeries::class)->run());
        $this->assertSame(0, Lesson::count());
    }
}
