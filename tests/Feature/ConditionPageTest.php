<?php

namespace Tests\Feature;

use App\Models\ConditionLog;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConditionPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_condition_page(): void
    {
        $this->get(route('condition.index'))->assertRedirect(route('login'));
        $this->post(route('condition.store'), ['energy' => 5, 'stress' => 5])->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_condition_page_with_workload(): void
    {
        $user = User::factory()->create();

        Task::factory()->todo()->for($user)->create([
            'is_important' => true,
            'is_urgent' => true,
            'deadline' => null,
        ]); // Q1 = 3.0

        $response = $this->actingAs($user)->get(route('condition.index'));

        $response->assertOk();
        $response->assertViewIs('condition.index');
        $response->assertViewHas('workload', 3.0);
        $response->assertSee('3.0');
    }

    public function test_user_can_submit_condition_and_store_log(): void
    {
        $user = User::factory()->create();

        Task::factory()->todo()->for($user)->create([
            'is_important' => false,
            'is_urgent' => false,
            'deadline' => null,
        ]); // Q4 = 0.5

        $response = $this->actingAs($user)->post(route('condition.store'), [
            'energy' => 9,
            'stress' => 1,
        ]);

        $response->assertRedirect(route('condition.index'));
        $response->assertSessionHas('status');
        $response->assertSessionHas('condition_result');

        $this->assertDatabaseHas('condition_logs', [
            'user_id' => $user->id,
            'energy' => 9,
            'stress' => 1,
            'workload' => 0.5,
            'label' => 'Siap tancap gas',
        ]);
    }

    public function test_validation_rejects_out_of_range_values(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('condition.store'), [
                'energy' => 0,
                'stress' => 11,
            ])
            ->assertSessionHasErrors(['energy', 'stress']);

        $this->assertDatabaseCount('condition_logs', 0);
    }

    public function test_user_only_sees_their_own_condition_history(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        ConditionLog::factory()->for($user)->create(['label' => 'Siap tancap gas', 'score' => 82.50]);
        ConditionLog::factory()->for($otherUser)->create(['label' => 'Perlu istirahat', 'score' => 21.15]);

        $response = $this->actingAs($user)->get(route('condition.index'));

        $response->assertOk();
        $response->assertSee('82.50');
        $response->assertDontSee('21.15');
    }
}
