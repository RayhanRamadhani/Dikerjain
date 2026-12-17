<?php

namespace Tests\Feature;

use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Models\Subtask;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_task_pages(): void
    {
        $task = Task::factory()->create();

        $this->get(route('tasks.index'))->assertRedirect(route('login'));
        $this->get(route('tasks.create'))->assertRedirect(route('login'));
        $this->get(route('tasks.show', $task))->assertRedirect(route('login'));
        $this->post(route('tasks.store'), ['title' => 'Tugas'])->assertRedirect(route('login'));
        $this->patch(route('tasks.complete', $task))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_create_form(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('tasks.create'));

        $response->assertOk();
        $response->assertViewIs('tasks.create');
        $response->assertSee('Asisten AI');
        $response->assertSee('Tambah Subtugas');
        $response->assertSee('Seberapa penting tugasnya?');
        $response->assertDontSee('Prioritas Eisenhower');
    }

    public function test_create_form_shows_the_active_ai_plan_for_autofill(): void
    {
        $user = User::factory()->create();
        $conversation = AiConversation::factory()->for($user)->create([
            'title' => 'Rencana laporan.',
        ]);

        AiMessage::factory()->for($conversation, 'conversation')->create([
            'role' => 'user',
            'content' => 'Besok kirim laporan.',
        ]);

        AiMessage::factory()
            ->for($conversation, 'conversation')
            ->assistantPlan([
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
            ])
            ->create();

        $this->actingAs($user)
            ->withSession(['ai_conversation_id' => $conversation->id])
            ->get(route('tasks.create'))
            ->assertOk()
            ->assertSee('Besok kirim laporan.')
            ->assertSee('Kirim laporan')
            ->assertSee('Rencana prioritas teratas otomatis mengisi form.')
            ->assertSee('fill-task-form', false)
            ->assertSee('data-ai-autofill', false)
            ->assertSee('ai-description');
    }

    public function test_create_form_hides_a_plan_that_is_already_added(): void
    {
        $user = User::factory()->create();
        $conversation = AiConversation::factory()->for($user)->create();

        $planMessage = AiMessage::factory()
            ->for($conversation, 'conversation')
            ->assistantPlan([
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
            ])
            ->create([
                'added_at' => now(),
            ]);

        $this->assertNotNull($planMessage->added_at);

        $this->actingAs($user)
            ->withSession(['ai_conversation_id' => $conversation->id])
            ->get(route('tasks.create'))
            ->assertOk()
            ->assertSee('Asisten AI')
            ->assertDontSee('data-ai-autofill', false);
    }

    public function test_saving_an_ai_filled_task_consumes_the_plan(): void
    {
        $user = User::factory()->create();
        $conversation = AiConversation::factory()->for($user)->create();

        $planMessage = AiMessage::factory()
            ->for($conversation, 'conversation')
            ->assistantPlan([
                'summary' => 'Kerjakan laporan lebih dulu.',
                'tasks' => [
                    [
                        'title' => 'Kirim laporan',
                        'description' => 'Laporan bulanan.',
                        'quadrant' => 'Q1',
                        'is_important' => true,
                        'is_urgent' => true,
                        'deadline' => null,
                        'reason' => 'Deadline paling dekat.',
                        'subtasks' => [],
                    ],
                ],
            ])
            ->create();

        $this->actingAs($user)
            ->withSession(['ai_conversation_id' => $conversation->id])
            ->post(route('tasks.store'), [
                'title' => 'Kirim laporan',
                'description' => 'Laporan bulanan.',
                'has_deadline' => '0',
                'is_important' => '1',
                'is_urgent' => '1',
                'from_ai_plan' => '1',
            ])
            ->assertRedirect(route('tasks.index'));

        $this->assertNotNull($planMessage->fresh()->added_at);
    }

    public function test_user_can_create_task_with_subtasks(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('tasks.store'), [
            'title' => 'Selesaikan laporan praktikum',
            'description' => 'Kumpulkan besok malam.',
            'start_date' => '2026-12-18T09:00',
            'has_deadline' => '1',
            'deadline' => '2026-12-20T23:59',
            'is_important' => '1',
            'is_urgent' => '0',
            'subtasks' => [
                ['id' => '', 'title' => 'Kumpulkan data', 'is_important' => '1', 'is_urgent' => '1'],
                ['id' => '', 'title' => 'Buat grafik', 'is_important' => '0', 'is_urgent' => '0'],
                ['id' => '', 'title' => '   ', 'is_important' => '1', 'is_urgent' => '1'],
            ],
        ]);

        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHas('status');

        $task = Task::query()->whereBelongsTo($user)->firstOrFail();

        $this->assertSame('Selesaikan laporan praktikum', $task->title);
        $this->assertSame('Kumpulkan besok malam.', $task->description);
        $this->assertTrue($task->is_important);
        $this->assertFalse($task->is_urgent);
        $this->assertSame('2026-12-18 09:00:00', $task->start_date?->format('Y-m-d H:i:s'));
        $this->assertSame('2026-12-20 23:59:00', $task->deadline?->format('Y-m-d H:i:s'));

        $this->assertDatabaseCount('subtasks', 2);
        $this->assertDatabaseHas('subtasks', [
            'task_id' => $task->id,
            'title' => 'Kumpulkan data',
            'is_important' => true,
            'is_urgent' => true,
        ]);
        $this->assertDatabaseHas('subtasks', [
            'task_id' => $task->id,
            'title' => 'Buat grafik',
            'is_important' => false,
            'is_urgent' => false,
        ]);
    }

    public function test_deadline_cannot_be_earlier_than_the_start_date(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('tasks.store'), [
            'title' => 'Tugas dengan tanggal terbalik',
            'start_date' => '2026-12-20T10:00',
            'has_deadline' => '1',
            'deadline' => '2026-12-19T10:00',
            'is_important' => '1',
            'is_urgent' => '0',
            'subtasks' => [],
        ]);

        $response->assertSessionHasErrors(['deadline']);
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_unchecking_deadline_clears_it_when_updating(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->todo()->for($user)->create([
            'start_date' => now(),
            'deadline' => now()->addDay(),
        ]);

        $response = $this->actingAs($user)->put(route('tasks.update', $task), [
            'title' => 'Tugas tanpa tenggat',
            'start_date' => now()->format('Y-m-d\TH:i'),
            'is_important' => '1',
            'is_urgent' => '0',
            'subtasks' => [],
        ]);

        $response->assertRedirect(route('tasks.index'));
        $this->assertNull($task->refresh()->deadline);
        $this->assertNotNull($task->start_date);
    }

    public function test_create_task_requires_a_title(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('tasks.store'), [
            'title' => '',
            'subtasks' => [
                ['id' => '', 'title' => 'Langkah pertama', 'is_important' => '0', 'is_urgent' => '0'],
            ],
        ]);

        $response->assertSessionHasErrors(['title']);
        $this->assertDatabaseCount('tasks', 0);
        $this->assertDatabaseCount('subtasks', 0);
    }

    public function test_user_can_view_edit_form_with_existing_subtasks(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create(['title' => 'Tugas lama']);
        Subtask::factory()->for($task)->create(['title' => 'Langkah lama']);

        $response = $this->actingAs($user)->get(route('tasks.edit', $task));

        $response->assertOk();
        $response->assertViewIs('tasks.edit');
        $response->assertSee('Tugas lama');
        $response->assertSee('Langkah lama');
    }

    public function test_user_can_view_task_details_with_ordered_subtasks(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->todo()->for($user)->create([
            'title' => 'Detail tugas',
            'description' => 'Deskripsi lengkap.',
            'is_important' => true,
            'is_urgent' => false,
        ]);

        Subtask::factory()->for($task)->create([
            'title' => 'Subtugas Q4',
            'is_important' => false,
            'is_urgent' => false,
        ]);
        Subtask::factory()->for($task)->create([
            'title' => 'Subtugas Q1',
            'is_important' => true,
            'is_urgent' => true,
        ]);

        $response = $this->actingAs($user)->get(route('tasks.show', $task));

        $response->assertOk();
        $response->assertViewIs('tasks.show');
        $response->assertSee('Detail tugas');
        $response->assertSee('Deskripsi lengkap.');
        $response->assertSeeInOrder([
            'Subtugas Q1',
            'Subtugas Q4',
        ]);
        $response->assertSee('Tandai selesai');
    }

    public function test_user_can_update_task_and_sync_subtasks(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create([
            'title' => 'Judul lama',
            'is_important' => false,
            'is_urgent' => true,
        ]);

        $keptSubtask = Subtask::factory()->for($task)->create([
            'title' => 'Langkah lama',
            'is_done' => true,
            'is_important' => false,
            'is_urgent' => false,
        ]);
        $removedSubtask = Subtask::factory()->for($task)->create(['title' => 'Langkah dihapus']);

        $response = $this->actingAs($user)->put(route('tasks.update', $task), [
            'title' => 'Judul baru',
            'description' => 'Deskripsi baru',
            'start_date' => '2026-12-18T08:00',
            'deadline' => null,
            'is_important' => '1',
            'is_urgent' => '0',
            'subtasks' => [
                [
                    'id' => $keptSubtask->id,
                    'title' => 'Langkah diperbarui',
                    'is_important' => '1',
                    'is_urgent' => '0',
                ],
                [
                    'id' => '',
                    'title' => 'Langkah baru',
                    'is_important' => '0',
                    'is_urgent' => '1',
                ],
            ],
        ]);

        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHas('status');

        $task->refresh();

        $this->assertSame('Judul baru', $task->title);
        $this->assertSame('Deskripsi baru', $task->description);
        $this->assertTrue($task->is_important);
        $this->assertFalse($task->is_urgent);
        $this->assertSame('2026-12-18 08:00:00', $task->start_date?->format('Y-m-d H:i:s'));
        $this->assertNull($task->deadline);

        $keptSubtask->refresh();

        $this->assertSame('Langkah diperbarui', $keptSubtask->title);
        $this->assertTrue($keptSubtask->is_important);
        $this->assertFalse($keptSubtask->is_urgent);
        $this->assertTrue($keptSubtask->is_done);

        $this->assertModelMissing($removedSubtask);
        $this->assertDatabaseHas('subtasks', [
            'task_id' => $task->id,
            'title' => 'Langkah baru',
            'is_important' => false,
            'is_urgent' => true,
        ]);
        $this->assertDatabaseCount('subtasks', 2);
    }

    public function test_task_index_only_shows_the_users_tasks(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas legendaris',
            'is_important' => true,
            'is_urgent' => true,
            'deadline' => now()->addDay(),
        ]);

        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas biasa',
            'is_important' => false,
            'is_urgent' => false,
            'deadline' => null,
        ]);

        Task::factory()->todo()->for($otherUser)->create([
            'title' => 'Tugas orang lain',
            'is_important' => true,
            'is_urgent' => true,
            'deadline' => now()->addDay(),
        ]);

        $response = $this->actingAs($user)->get(route('tasks.index'));

        $response->assertOk();
        $response->assertSee('Tugas legendaris');
        $response->assertSee('Tugas biasa');
        $response->assertSee('Tampilan daftar');
        $response->assertDontSee('Tugas orang lain');
    }

    public function test_task_index_filters_tasks_by_status(): void
    {
        $user = User::factory()->create();

        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas belum',
        ]);
        Task::factory()->for($user)->create([
            'title' => 'Tugas dikerjakan',
            'status' => 'doing',
            'completed_at' => null,
        ]);
        Task::factory()->done()->for($user)->create([
            'title' => 'Tugas selesai',
        ]);

        $response = $this->actingAs($user)->get(route('tasks.index', [
            'status' => 'doing',
        ]));

        $response->assertOk();
        $response->assertSee('Tugas dikerjakan');
        $response->assertDontSee('Tugas belum');
        $response->assertDontSee('Tugas selesai');
    }

    public function test_task_index_filters_tasks_by_quadrant(): void
    {
        $user = User::factory()->create();

        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas Q1',
            'is_important' => true,
            'is_urgent' => true,
        ]);
        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas Q2',
            'is_important' => true,
            'is_urgent' => false,
        ]);
        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas Q3',
            'is_important' => false,
            'is_urgent' => true,
        ]);
        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas Q4',
            'is_important' => false,
            'is_urgent' => false,
        ]);

        $response = $this->actingAs($user)->get(route('tasks.index', [
            'quadrant' => 'Q2',
        ]));

        $response->assertOk();
        $response->assertSee('Tugas Q2');
        $response->assertDontSee('Tugas Q1');
        $response->assertDontSee('Tugas Q3');
        $response->assertDontSee('Tugas Q4');
    }

    public function test_task_index_ignores_invalid_filters(): void
    {
        $user = User::factory()->create();
        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas tetap tampil',
        ]);

        $response = $this->actingAs($user)->get(route('tasks.index', [
            'status' => 'invalid',
            'quadrant' => 'Q9',
        ]));

        $response->assertOk();
        $response->assertSee('Tugas tetap tampil');
    }

    public function test_task_index_orders_tasks_by_quadrant_then_nearest_deadline(): void
    {
        $user = User::factory()->create();

        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas Q4 cepat',
            'is_important' => false,
            'is_urgent' => false,
            'deadline' => now()->addDay(),
        ]);

        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas Q3 cepat',
            'is_important' => false,
            'is_urgent' => true,
            'deadline' => now()->addDay(),
        ]);

        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas Q2 tanpa deadline',
            'is_important' => true,
            'is_urgent' => false,
            'deadline' => null,
        ]);

        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas Q1 jauh',
            'is_important' => true,
            'is_urgent' => true,
            'deadline' => now()->addDays(10),
        ]);

        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas Q1 dekat',
            'is_important' => true,
            'is_urgent' => true,
            'deadline' => now()->addDay(),
        ]);

        $response = $this->actingAs($user)->get(route('tasks.index'));

        $response->assertOk();
        $response->assertSeeInOrder([
            'Tugas Q1 dekat',
            'Tugas Q1 jauh',
            'Tugas Q2 tanpa deadline',
            'Tugas Q3 cepat',
            'Tugas Q4 cepat',
        ]);
    }

    public function test_subtasks_are_ordered_by_quadrant(): void
    {
        $task = Task::factory()->create();

        Subtask::factory()->for($task)->create([
            'title' => 'Subtugas Q4',
            'is_important' => false,
            'is_urgent' => false,
        ]);
        Subtask::factory()->for($task)->create([
            'title' => 'Subtugas Q2',
            'is_important' => true,
            'is_urgent' => false,
        ]);
        Subtask::factory()->for($task)->create([
            'title' => 'Subtugas Q1',
            'is_important' => true,
            'is_urgent' => true,
        ]);
        Subtask::factory()->for($task)->create([
            'title' => 'Subtugas Q3',
            'is_important' => false,
            'is_urgent' => true,
        ]);

        $this->assertSame([
            'Subtugas Q1',
            'Subtugas Q2',
            'Subtugas Q3',
            'Subtugas Q4',
        ], $task->subtasks()->pluck('title')->all());
    }

    public function test_user_can_mark_task_as_done_and_reopen_it(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->todo()->for($user)->create([
            'completed_at' => null,
        ]);

        $response = $this->actingAs($user)
            ->from(route('tasks.index'))
            ->patch(route('tasks.complete', $task));

        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHas('status');

        $task->refresh();

        $this->assertSame('done', $task->status);
        $this->assertNotNull($task->completed_at);

        $response = $this->actingAs($user)
            ->from(route('tasks.show', $task))
            ->patch(route('tasks.reopen', $task));

        $response->assertRedirect(route('tasks.show', $task));
        $response->assertSessionHas('status');

        $task->refresh();

        $this->assertSame('todo', $task->status);
        $this->assertNull($task->completed_at);
    }

    public function test_user_can_toggle_subtask_completion(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->todo()->for($user)->create();
        $subtask = Subtask::factory()->for($task)->create([
            'is_done' => false,
        ]);

        $response = $this->actingAs($user)
            ->patch(route('tasks.subtasks.toggle', [$task, $subtask]));

        $response->assertRedirect(route('tasks.show', $task));
        $response->assertSessionHas('status');

        $this->assertTrue($subtask->refresh()->is_done);

        $this->actingAs($user)
            ->patch(route('tasks.subtasks.toggle', [$task, $subtask]))
            ->assertRedirect(route('tasks.show', $task));

        $this->assertFalse($subtask->refresh()->is_done);
    }

    public function test_user_cannot_view_or_change_another_users_task(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $task = Task::factory()->todo()->for($owner)->create([
            'title' => 'Milik orang lain',
        ]);
        $subtask = Subtask::factory()->for($task)->create([
            'is_done' => false,
        ]);

        $this->actingAs($otherUser)
            ->get(route('tasks.show', $task))
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->patch(route('tasks.complete', $task))
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->patch(route('tasks.reopen', $task))
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->patch(route('tasks.subtasks.toggle', [$task, $subtask]))
            ->assertForbidden();

        $this->assertSame('todo', $task->fresh()->status);
        $this->assertFalse($subtask->fresh()->is_done);
    }

    public function test_user_cannot_edit_or_update_another_users_task(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $task = Task::factory()->for($owner)->create(['title' => 'Milik orang lain']);

        $this->actingAs($otherUser)
            ->get(route('tasks.edit', $task))
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->put(route('tasks.update', $task), [
                'title' => 'Dicoba diubah',
                'is_important' => '0',
                'is_urgent' => '0',
                'subtasks' => [],
            ])
            ->assertForbidden();

        $this->assertSame('Milik orang lain', $task->fresh()->title);
    }
}
