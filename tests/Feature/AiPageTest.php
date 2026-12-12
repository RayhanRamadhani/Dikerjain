<?php

namespace Tests\Feature;

use App\Exceptions\AiServiceException;
use App\Models\Task;
use App\Models\User;
use App\Services\AiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_the_ai_page(): void
    {
        $this->get(route('ai.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_view_the_ai_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Asisten AI')
            ->assertSee('Sortir Cerdas')
            ->assertSee('Tanya Jawab')
            ->assertSee('Belum ada percakapan')
            ->assertSee('Belum ada tugas aktif');
    }

    public function test_it_shows_the_ai_sort_result(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas prioritas',
        ]);

        $this->mock(AiService::class)
            ->shouldReceive('sortTasks')
            ->once()
            ->with($user)
            ->andReturn([
                [
                    'id' => $task->id,
                    'title' => $task->title,
                    'reason' => 'Deadline paling dekat.',
                ],
            ]);

        $response = $this->actingAs($user)
            ->from(route('ai.index'))
            ->post(route('ai.sort'));

        $response->assertRedirect(route('ai.index'));
        $response->assertSessionHas('status', 'Tugas berhasil diurutkan oleh AI.');
        $response->assertSessionHas('ai_sort_result', [
            [
                'id' => $task->id,
                'title' => 'Tugas prioritas',
                'reason' => 'Deadline paling dekat.',
            ],
        ]);

        $this->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Tugas prioritas')
            ->assertSee('Deadline paling dekat.');
    }

    public function test_it_reports_when_there_are_no_active_tasks_to_sort(): void
    {
        $user = User::factory()->create();

        $this->mock(AiService::class)
            ->shouldReceive('sortTasks')
            ->once()
            ->with($user)
            ->andReturn([]);

        $response = $this->actingAs($user)
            ->from(route('ai.index'))
            ->post(route('ai.sort'));

        $response->assertRedirect(route('ai.index'));
        $response->assertSessionHas('status', 'Belum ada tugas aktif untuk diurutkan.');
        $response->assertSessionMissing('ai_sort_result');
    }

    public function test_it_handles_ai_sort_errors_friendly(): void
    {
        $user = User::factory()->create();

        $this->mock(AiService::class)
            ->shouldReceive('sortTasks')
            ->once()
            ->andThrow(AiServiceException::unavailable());

        $response = $this->actingAs($user)
            ->from(route('ai.index'))
            ->post(route('ai.sort'));

        $response->assertRedirect(route('ai.index'));
        $response->assertSessionHas('error', 'AI lagi sibuk, coba lagi.');
        $response->assertSessionMissing('ai_sort_result');
    }

    public function test_it_keeps_the_chat_history_in_the_session(): void
    {
        $user = User::factory()->create();

        $mock = $this->mock(AiService::class);
        $mock->shouldReceive('ask')
            ->once()
            ->with($user, 'Mana dulu?', [])
            ->andReturn('Kerjakan tugas Q1 dulu.');
        $mock->shouldReceive('ask')
            ->once()
            ->with($user, 'Lalu apa?', [
                ['role' => 'user', 'content' => 'Mana dulu?'],
                ['role' => 'assistant', 'content' => 'Kerjakan tugas Q1 dulu.'],
            ])
            ->andReturn('Lanjut ke tugas Q2.');

        $this->actingAs($user)
            ->post(route('ai.ask'), ['question' => 'Mana dulu?'])
            ->assertRedirect(route('ai.index'));

        $this->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Mana dulu?')
            ->assertSee('Kerjakan tugas Q1 dulu.');

        $this->post(route('ai.ask'), ['question' => 'Lalu apa?'])
            ->assertRedirect(route('ai.index'));

        $this->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Lalu apa?')
            ->assertSee('Lanjut ke tugas Q2.');
    }

    public function test_it_validates_the_ai_question(): void
    {
        $user = User::factory()->create();

        $this->mock(AiService::class)
            ->shouldNotReceive('ask');

        $this->actingAs($user)
            ->from(route('ai.index'))
            ->post(route('ai.ask'), ['question' => '   '])
            ->assertRedirect(route('ai.index'))
            ->assertSessionHasErrors('question');

        $this->from(route('ai.index'))
            ->post(route('ai.ask'), ['question' => str_repeat('a', 1001)])
            ->assertRedirect(route('ai.index'))
            ->assertSessionHasErrors('question');
    }

    public function test_it_handles_ai_chat_errors_friendly_and_keeps_the_question(): void
    {
        $user = User::factory()->create();

        $this->mock(AiService::class)
            ->shouldReceive('ask')
            ->once()
            ->andThrow(AiServiceException::unavailable());

        $response = $this->actingAs($user)
            ->from(route('ai.index'))
            ->post(route('ai.ask'), ['question' => 'Mana dulu?']);

        $response->assertRedirect(route('ai.index'));
        $response->assertSessionHas('error', 'AI lagi sibuk, coba lagi.');
        $response->assertSessionHasInput('question', 'Mana dulu?');
        $response->assertSessionMissing('ai_chat');

        $this->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Mana dulu?');
    }

    public function test_it_clears_ai_history(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession([
                'ai_chat' => [
                    ['role' => 'user', 'content' => 'Halo'],
                ],
                'ai_sort_result' => [
                    ['id' => 1, 'title' => 'Tugas', 'reason' => 'Alasan'],
                ],
            ])
            ->post(route('ai.clear'))
            ->assertRedirect(route('ai.index'))
            ->assertSessionMissing('ai_chat')
            ->assertSessionMissing('ai_sort_result')
            ->assertSessionHas('status', 'Riwayat AI dibersihkan.');
    }

    public function test_ai_requests_are_throttled_to_twenty_per_minute(): void
    {
        $user = User::factory()->create();

        $this->mock(AiService::class)
            ->shouldReceive('ask')
            ->times(20)
            ->andReturn('Jawaban AI.');

        $this->actingAs($user);

        for ($attempt = 0; $attempt < 20; $attempt++) {
            $this->post(route('ai.ask'), ['question' => "Pertanyaan {$attempt}"])
                ->assertRedirect(route('ai.index'));
        }

        $this->post(route('ai.ask'), ['question' => 'Pertanyaan terakhir'])
            ->assertStatus(429);
    }
}
