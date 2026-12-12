<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\TimeLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StopwatchTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_start_or_stop_timer(): void
    {
        $task = Task::factory()->todo()->create();

        $this->post(route('tasks.timer.start', $task))->assertRedirect(route('login'));
        $this->post(route('timer.stop'))->assertRedirect(route('login'));
    }

    public function test_user_cannot_start_timer_for_another_users_task(): void
    {
        $user = User::factory()->create();
        $otherTask = Task::factory()->todo()->create();

        $this->actingAs($user)
            ->post(route('tasks.timer.start', $otherTask))
            ->assertForbidden();

        $this->assertDatabaseCount('time_logs', 0);
    }

    public function test_starting_timer_creates_active_log_and_marks_task_doing(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->todo()->for($user)->create();

        $response = $this->actingAs($user)
            ->post(route('tasks.timer.start', $task));

        $response->assertRedirect(route('tasks.show', $task));

        $this->assertDatabaseHas('time_logs', [
            'task_id' => $task->id,
            'user_id' => $user->id,
            'ended_at' => null,
            'duration_seconds' => null,
        ]);

        $this->assertSame('doing', $task->fresh()->status);
    }

    public function test_starting_timer_on_another_task_auto_stops_previous_active_timer(): void
    {
        $this->travelTo(now()->startOfMinute());

        $user = User::factory()->create();
        $firstTask = Task::factory()->for($user)->create(['status' => 'doing']);
        $secondTask = Task::factory()->todo()->for($user)->create();

        $firstLog = TimeLog::factory()->for($firstTask)->for($user)->create([
            'started_at' => now()->subMinutes(10),
            'ended_at' => null,
            'duration_seconds' => null,
        ]);

        $this->actingAs($user)
            ->post(route('tasks.timer.start', $secondTask))
            ->assertRedirect(route('tasks.show', $secondTask));

        $firstLog->refresh();
        $this->assertNotNull($firstLog->ended_at);
        $this->assertSame(600, $firstLog->duration_seconds);

        $this->assertSame(
            1,
            $user->timeLogs()->whereNull('ended_at')->count(),
        );
        $this->assertDatabaseHas('time_logs', [
            'task_id' => $secondTask->id,
            'user_id' => $user->id,
            'ended_at' => null,
        ]);
    }

    public function test_stopping_timer_records_duration_and_updates_task_total_seconds(): void
    {
        $this->travelTo(now()->startOfMinute());

        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create(['status' => 'doing']);

        TimeLog::factory()->for($task)->for($user)->create([
            'started_at' => now()->subMinutes(30),
            'ended_at' => now()->subMinutes(20),
            'duration_seconds' => 600,
        ]);

        $activeLog = TimeLog::factory()->for($task)->for($user)->create([
            'started_at' => now()->subMinutes(5),
            'ended_at' => null,
            'duration_seconds' => null,
        ]);

        $this->actingAs($user)
            ->from(route('tasks.show', $task))
            ->post(route('timer.stop'))
            ->assertRedirect(route('tasks.show', $task));

        $activeLog->refresh();
        $this->assertNotNull($activeLog->ended_at);
        $this->assertSame(300, $activeLog->duration_seconds);
        $this->assertSame(900, $task->totalSeconds());
    }
}
