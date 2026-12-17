<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_view_the_welcome_page_from_root(): void
    {
        $this->get(route('welcome'))
            ->assertOk()
            ->assertViewIs('welcome')
            ->assertSee('Dikerjain');
    }

    public function test_authenticated_users_are_redirected_to_dashboard_from_root(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/')->assertRedirect(route('dashboard'));
    }
}
