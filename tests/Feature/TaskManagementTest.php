<?php

namespace Tests\Feature;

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
        $this->get(route('tasks.index'))->assertRedirect(route('login'));
        $this->get(route('tasks.create'))->assertRedirect(route('login'));
        $this->post(route('tasks.store'), ['title' => 'Tugas'])->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_create_form(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('tasks.create'));

        $response->assertOk();
        $response->assertViewIs('tasks.create');
        $response->assertSee('Tambah Subtugas');
    }

    public function test_user_can_create_task_with_subtasks(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('tasks.store'), [
            'title' => 'Selesaikan laporan praktikum',
            'description' => 'Kumpulkan besok malam.',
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

    public function test_task_index_orders_tasks_by_nearest_deadline(): void
    {
        $user = User::factory()->create();

        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas tanpa deadline',
            'deadline' => null,
        ]);

        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas jauh',
            'deadline' => now()->addDays(10),
        ]);

        Task::factory()->todo()->for($user)->create([
            'title' => 'Tugas dekat',
            'deadline' => now()->addDay(),
        ]);

        $response = $this->actingAs($user)->get(route('tasks.index'));

        $response->assertOk();
        $response->assertSeeInOrder([
            'Tugas dekat',
            'Tugas jauh',
            'Tugas tanpa deadline',
        ]);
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
