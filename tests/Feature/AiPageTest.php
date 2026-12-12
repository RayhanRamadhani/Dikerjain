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
            ->assertSee('Ceritakan tugasmu')
            ->assertSee('Belum ada rencana')
            ->assertSee('Rencanakan dengan AI');
    }

    public function test_it_shows_the_ai_plan_preview(): void
    {
        $user = User::factory()->create();

        $this->mock(AiService::class)
            ->shouldReceive('planTasks')
            ->once()
            ->with($user, 'Besok kirim laporan.')
            ->andReturn([
                'summary' => 'Kerjakan laporan lebih dulu.',
                'tasks' => [
                    [
                        'title' => 'Kirim laporan',
                        'description' => 'Laporan bulanan.',
                        'quadrant' => 'Q1',
                        'is_important' => true,
                        'is_urgent' => true,
                        'deadline' => now()->addDay()->toDateTimeString(),
                        'reason' => 'Deadline paling dekat.',
                        'subtasks' => [
                            [
                                'title' => 'Kumpulkan data',
                                'quadrant' => 'Q1',
                                'is_important' => true,
                                'is_urgent' => true,
                            ],
                        ],
                    ],
                ],
            ]);

        $response = $this->actingAs($user)
            ->from(route('ai.index'))
            ->post(route('ai.plan'), ['description' => 'Besok kirim laporan.']);

        $response->assertRedirect(route('ai.index'));
        $response->assertSessionHas('status', 'Rencana tugas berhasil dibuat. Cek dulu sebelum ditambahkan.');
        $response->assertSessionHas('ai_task_draft');

        $this->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Kerjakan laporan lebih dulu.')
            ->assertSee('Kirim laporan')
            ->assertSee('Kumpulkan data')
            ->assertSee('Deadline paling dekat.')
            ->assertSee('Tambahkan ke list tugas');
    }

    public function test_it_handles_ai_plan_errors_friendly_and_keeps_the_description(): void
    {
        $user = User::factory()->create();

        $this->mock(AiService::class)
            ->shouldReceive('planTasks')
            ->once()
            ->andThrow(AiServiceException::unavailable());

        $response = $this->actingAs($user)
            ->from(route('ai.index'))
            ->post(route('ai.plan'), ['description' => 'Besok kirim laporan.']);

        $response->assertRedirect(route('ai.index'));
        $response->assertSessionHas('error', 'AI lagi sibuk, coba lagi.');
        $response->assertSessionHasInput('description', 'Besok kirim laporan.');
        $response->assertSessionMissing('ai_task_draft');

        $this->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Besok kirim laporan.');
    }

    public function test_it_validates_the_task_description(): void
    {
        $user = User::factory()->create();

        $this->mock(AiService::class)
            ->shouldNotReceive('planTasks');

        $this->actingAs($user)
            ->from(route('ai.index'))
            ->post(route('ai.plan'), ['description' => '   '])
            ->assertRedirect(route('ai.index'))
            ->assertSessionHasErrors('description');

        $this->from(route('ai.index'))
            ->post(route('ai.plan'), ['description' => str_repeat('a', 5001)])
            ->assertRedirect(route('ai.index'))
            ->assertSessionHasErrors('description');
    }

    public function test_it_adds_the_draft_to_the_task_list(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession([
                'ai_task_draft' => [
                    'source' => 'Besok kirim laporan.',
                    'summary' => 'Kerjakan laporan lebih dulu.',
                    'tasks' => [
                        [
                            'title' => 'Kirim laporan',
                            'description' => 'Laporan bulanan.',
                            'quadrant' => 'Q1',
                            'is_important' => true,
                            'is_urgent' => true,
                            'deadline' => now()->addDay()->toDateTimeString(),
                            'reason' => 'Deadline paling dekat.',
                            'subtasks' => [
                                [
                                    'title' => 'Kumpulkan data',
                                    'quadrant' => 'Q1',
                                    'is_important' => true,
                                    'is_urgent' => true,
                                ],
                                [
                                    'title' => 'Tulis ringkasan',
                                    'quadrant' => 'Q2',
                                    'is_important' => true,
                                    'is_urgent' => false,
                                ],
                            ],
                        ],
                    ],
                ],
            ])
            ->post(route('ai.tasks.store'))
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas('status', 'Tugas berhasil ditambahkan ke list.')
            ->assertSessionMissing('ai_task_draft');

        $task = Task::query()->where('user_id', $user->id)->firstOrFail();
        $subtasks = $task->subtasks()->orderBy('id')->get();

        $this->assertSame('Kirim laporan', $task->title);
        $this->assertSame('Laporan bulanan.', $task->description);
        $this->assertTrue($task->is_important);
        $this->assertTrue($task->is_urgent);
        $this->assertSame('todo', $task->status);
        $this->assertNotNull($task->deadline);
        $this->assertSame(['Kumpulkan data', 'Tulis ringkasan'], $subtasks->pluck('title')->all());
        $this->assertTrue($subtasks[0]->is_important);
        $this->assertFalse($subtasks[1]->is_urgent);
    }

    public function test_it_does_not_add_an_empty_draft(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('ai.tasks.store'))
            ->assertRedirect(route('ai.index'))
            ->assertSessionHas('error', 'Belum ada rencana tugas untuk ditambahkan.');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_it_clears_the_draft(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession([
                'ai_task_draft' => [
                    'source' => 'Besok kirim laporan.',
                    'summary' => 'Kerjakan laporan lebih dulu.',
                    'tasks' => [
                        [
                            'title' => 'Kirim laporan',
                            'description' => null,
                            'quadrant' => 'Q1',
                            'is_important' => true,
                            'is_urgent' => true,
                            'deadline' => null,
                            'reason' => 'Deadline paling dekat.',
                            'subtasks' => [],
                        ],
                    ],
                ],
            ])
            ->post(route('ai.clear'))
            ->assertRedirect(route('ai.index'))
            ->assertSessionMissing('ai_task_draft')
            ->assertSessionHas('status', 'Rencana AI dibersihkan.');
    }

    public function test_ai_plan_requests_are_throttled_to_twenty_per_minute(): void
    {
        $user = User::factory()->create();

        $this->mock(AiService::class)
            ->shouldReceive('planTasks')
            ->times(20)
            ->andReturn([
                'summary' => 'Rencana.',
                'tasks' => [
                    [
                        'title' => 'Tugas',
                        'description' => null,
                        'quadrant' => 'Q4',
                        'is_important' => false,
                        'is_urgent' => false,
                        'deadline' => null,
                        'reason' => 'Alasan.',
                        'subtasks' => [],
                    ],
                ],
            ]);

        $this->actingAs($user);

        for ($attempt = 0; $attempt < 20; $attempt++) {
            $this->post(route('ai.plan'), ['description' => "Deskripsi {$attempt}"])
                ->assertRedirect(route('ai.index'));
        }

        $this->post(route('ai.plan'), ['description' => 'Deskripsi terakhir'])
            ->assertStatus(429);
    }
}
