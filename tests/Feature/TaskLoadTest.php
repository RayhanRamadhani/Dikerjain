<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use App\Services\TaskLoad;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskLoadTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_zero_when_user_has_no_active_tasks(): void
    {
        $user = User::factory()->create();

        Task::factory()->done()->for($user)->create([
            'is_important' => true,
            'is_urgent' => true,
            'deadline' => now()->addDay(),
        ]);

        $this->assertSame(0.0, TaskLoad::forUser($user));
    }

    public function test_sums_quadrant_weights_for_active_tasks_only(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Task::factory()->todo()->for($user)->create([
            'is_important' => true,
            'is_urgent' => true,
            'deadline' => null,
        ]); // Q1 = 3.0

        Task::factory()->todo()->for($user)->create([
            'is_important' => true,
            'is_urgent' => false,
            'deadline' => now()->addDays(5),
        ]); // Q2 = 2.0

        Task::factory()->for($user)->create([
            'status' => 'doing',
            'is_important' => false,
            'is_urgent' => true,
            'deadline' => null,
        ]); // Q3 = 1.5

        Task::factory()->todo()->for($user)->create([
            'is_important' => false,
            'is_urgent' => false,
            'deadline' => null,
        ]); // Q4 = 0.5

        Task::factory()->todo()->for($otherUser)->create([
            'is_important' => true,
            'is_urgent' => true,
            'deadline' => now(),
        ]);

        $this->assertSame(7.0, TaskLoad::forUser($user));
    }

    public function test_adds_bonus_point_for_overdue_and_soon_deadlines(): void
    {
        $user = User::factory()->create();

        Task::factory()->todo()->for($user)->create([
            'is_important' => false,
            'is_urgent' => false,
            'deadline' => now()->subDay(),
        ]); // Q4 (0.5) + overdue (1.0) = 1.5

        Task::factory()->todo()->for($user)->create([
            'is_important' => false,
            'is_urgent' => false,
            'deadline' => now()->addDays(2),
        ]); // Q4 (0.5) + soon (1.0) = 1.5

        $this->assertSame(3.0, TaskLoad::forUser($user));
    }

    public function test_clamps_workload_at_ten(): void
    {
        $user = User::factory()->create();

        Task::factory()->todo()->count(5)->for($user)->create([
            'is_important' => true,
            'is_urgent' => true,
            'deadline' => now()->addDay(),
        ]);

        $this->assertSame(10.0, TaskLoad::forUser($user));
    }
}
