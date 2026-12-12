<?php

namespace Tests\Feature;

use App\Models\ConditionLog;
use App\Models\Task;
use App\Models\TimeLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_dashboard_displays_stats_top_tasks_and_condition_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Task::factory()->done()->for($user)->create(['title' => 'Sudah Beres']);
        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas Q1 Mendesak',
            'is_important' => true,
            'is_urgent' => true,
            'deadline' => now()->subHour(),
        ]);
        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas Q2 Besok',
            'is_important' => true,
            'is_urgent' => false,
            'deadline' => now()->addDay(),
        ]);
        Task::factory()->todo()->for($otherUser)->create(['title' => 'Tugas Rahasia Orang Lain']);

        TimeLog::factory()->for($user)->create([
            'started_at' => now()->subHour(),
            'ended_at' => now(),
            'duration_seconds' => 3600,
        ]);

        ConditionLog::factory()->for($user)->create([
            'energy' => 9,
            'stress' => 1,
            'workload' => 2.0,
            'score' => 86.25,
            'label' => 'Siap tancap gas',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard');
        $response->assertSee('Tugas Q1 Mendesak');
        $response->assertSee('Tugas Q2 Besok');
        $response->assertSee('Siap tancap gas');
        $response->assertSee('86.25');
        $response->assertSee('1j');
        $response->assertDontSee('Tugas Rahasia Orang Lain');
    }
}
