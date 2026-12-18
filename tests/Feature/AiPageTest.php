<?php

namespace Tests\Feature;

use App\Exceptions\AiServiceException;
use App\Models\AiConversation;
use App\Models\AiMessage;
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
            ->assertSee('Bima')
            ->assertSee('Ada tugas apa hari ini?')
            ->assertSee('Ceritakan tugasmu')
            ->assertSee('Kirim rencana tugas');
    }

    public function test_it_persists_the_conversation_and_plan_to_the_database(): void
    {
        $user = User::factory()->create();

        $this->mock(AiService::class)
            ->shouldReceive('planTasks')
            ->once()
            ->withArgs(fn (User $aiUser, string $description, array $history): bool => $aiUser->is($user)
                && $description === 'Besok kirim laporan.'
                && $history === [])
            ->andReturn($this->planPayload());

        $response = $this->actingAs($user)
            ->from(route('ai.index'))
            ->post(route('ai.plan'), ['description' => 'Besok kirim laporan.']);

        $response->assertRedirect(route('ai.index'));
        $response->assertSessionHas('status', 'Rencana tugas berhasil dibuat. Cek dulu sebelum ditambahkan.');
        $response->assertSessionHas('ai_conversation_id');

        $conversation = AiConversation::query()
            ->where('user_id', $user->id)
            ->firstOrFail();

        $this->assertSame('Besok kirim laporan.', $conversation->title);

        $messages = $conversation->messages()->get();

        $this->assertCount(2, $messages);
        $this->assertSame('user', $messages[0]->role);
        $this->assertSame('Besok kirim laporan.', $messages[0]->content);
        $this->assertSame('assistant', $messages[1]->role);
        $this->assertSame('Kerjakan laporan lebih dulu.', $messages[1]->content);
        $this->assertSame('Kirim laporan', $messages[1]->plan['tasks'][0]['title']);

        $this->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Besok kirim laporan.')
            ->assertSee('Kerjakan laporan lebih dulu.')
            ->assertSee('Rencana prioritas')
            ->assertSee('Kirim laporan')
            ->assertSee('Kumpulkan data')
            ->assertSee('Deadline paling dekat.')
            ->assertSee('Tambahkan ke list tugas');
    }

    public function test_planning_from_the_task_create_form_returns_to_the_form(): void
    {
        $user = User::factory()->create();

        $this->mock(AiService::class)
            ->shouldReceive('planTasks')
            ->once()
            ->withArgs(fn (User $aiUser, string $description, array $history): bool => $aiUser->is($user)
                && $description === 'Besok kirim laporan.'
                && $history === [])
            ->andReturn($this->planPayload());

        $response = $this->actingAs($user)
            ->post(route('ai.plan'), [
                'ai_description' => 'Besok kirim laporan.',
                'context' => 'task-create',
            ]);

        $response->assertRedirect(route('tasks.create'));
        $response->assertSessionHas('status', 'Rencana tugas berhasil dibuat. Cek dulu sebelum ditambahkan.');

        $conversation = AiConversation::query()
            ->where('user_id', $user->id)
            ->firstOrFail();

        $this->assertCount(2, $conversation->messages()->get());
        $this->assertDatabaseHas('ai_messages', [
            'ai_conversation_id' => $conversation->id,
            'role' => 'user',
            'content' => 'Besok kirim laporan.',
        ]);
    }

    public function test_failed_planning_from_the_task_create_form_returns_to_the_form(): void
    {
        $user = User::factory()->create();

        $this->mock(AiService::class)
            ->shouldReceive('planTasks')
            ->once()
            ->andThrow(AiServiceException::unavailable());

        $response = $this->actingAs($user)
            ->from(route('tasks.create'))
            ->post(route('ai.plan'), [
                'ai_description' => 'Besok kirim laporan.',
                'context' => 'task-create',
            ]);

        $response->assertRedirect(route('tasks.create'));
        $response->assertSessionHas('error', 'Bima lagi sibuk, coba lagi.');
        $response->assertSessionHasInput('ai_description', 'Besok kirim laporan.');
        $this->assertDatabaseCount('ai_conversations', 0);
        $this->assertDatabaseCount('ai_messages', 0);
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
        $response->assertSessionHas('error', 'Bima lagi sibuk, coba lagi.');
        $response->assertSessionHasInput('description', 'Besok kirim laporan.');
        $response->assertSessionMissing('ai_conversation_id');
        $this->assertDatabaseCount('ai_conversations', 0);
        $this->assertDatabaseCount('ai_messages', 0);

        $this->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Besok kirim laporan.');
    }

    public function test_it_keeps_the_existing_conversation_when_replanning_fails(): void
    {
        $user = User::factory()->create();
        $conversation = AiConversation::factory()->for($user)->create([
            'title' => 'Rencana sebelumnya.',
        ]);

        AiMessage::factory()->for($conversation, 'conversation')->create([
            'role' => 'user',
            'content' => 'Rencana sebelumnya.',
        ]);

        AiMessage::factory()
            ->for($conversation, 'conversation')
            ->assistantPlan($this->planPayload('Tugas sebelumnya'))
            ->create();

        $this->mock(AiService::class)
            ->shouldReceive('planTasks')
            ->once()
            ->andThrow(AiServiceException::unavailable());

        $this->actingAs($user)
            ->withSession(['ai_conversation_id' => $conversation->id])
            ->from(route('ai.index'))
            ->post(route('ai.plan'), ['description' => 'Rencana baru.'])
            ->assertRedirect(route('ai.index'))
            ->assertSessionHas('error', 'Bima lagi sibuk, coba lagi.');

        $this->assertDatabaseCount('ai_messages', 2);

        $this->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Rencana sebelumnya.')
            ->assertSee('Kerjakan laporan lebih dulu.')
            ->assertSee('Tugas sebelumnya')
            ->assertSee('Rencana baru.');
    }

    public function test_it_sends_previous_messages_as_context_to_the_ai(): void
    {
        $user = User::factory()->create();
        $conversation = AiConversation::factory()->for($user)->create([
            'title' => 'Rencana sebelumnya.',
        ]);

        AiMessage::factory()->for($conversation, 'conversation')->create([
            'role' => 'user',
            'content' => 'Rencana sebelumnya.',
        ]);

        AiMessage::factory()
            ->for($conversation, 'conversation')
            ->assistantPlan($this->planPayload('Tugas sebelumnya'))
            ->create();

        $this->mock(AiService::class)
            ->shouldReceive('planTasks')
            ->once()
            ->withArgs(fn (User $aiUser, string $description, array $history): bool => $aiUser->is($user)
                && $description === 'Tambahkan tugas baru.'
                && $history === [
                    ['role' => 'user', 'content' => 'Rencana sebelumnya.'],
                    ['role' => 'assistant', 'content' => 'Kerjakan laporan lebih dulu.'],
                ])
            ->andReturn($this->planPayload('Tugas baru'));

        $this->actingAs($user)
            ->withSession(['ai_conversation_id' => $conversation->id])
            ->post(route('ai.plan'), ['description' => 'Tambahkan tugas baru.'])
            ->assertRedirect(route('ai.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseCount('ai_messages', 4);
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

        $this->travel(5)->seconds();

        $this->from(route('ai.index'))
            ->post(route('ai.plan'), ['description' => str_repeat('a', 5001)])
            ->assertRedirect(route('ai.index'))
            ->assertSessionHasErrors('description');

        $this->travelBack();
    }

    public function test_it_adds_the_draft_to_the_task_list_and_keeps_the_conversation(): void
    {
        $user = User::factory()->create();
        $conversation = AiConversation::factory()->for($user)->create([
            'title' => 'Besok kirim laporan.',
        ]);

        AiMessage::factory()->for($conversation, 'conversation')->create([
            'role' => 'user',
            'content' => 'Besok kirim laporan.',
        ]);

        $planMessage = AiMessage::factory()
            ->for($conversation, 'conversation')
            ->assistantPlan($this->planPayload())
            ->create();

        $this->actingAs($user)
            ->withSession(['ai_conversation_id' => $conversation->id])
            ->post(route('ai.tasks.store'))
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas('status', 'Tugas berhasil ditambahkan ke list.');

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

        $this->assertNotNull($planMessage->fresh()?->added_at);
        $this->assertDatabaseCount('ai_messages', 2);

        $this->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Besok kirim laporan.')
            ->assertSee('Kerjakan laporan lebih dulu.')
            ->assertDontSee('Tambahkan ke list tugas');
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

    public function test_it_discards_the_draft_without_deleting_the_conversation(): void
    {
        $user = User::factory()->create();
        $conversation = AiConversation::factory()->for($user)->create([
            'title' => 'Besok kirim laporan.',
        ]);

        AiMessage::factory()->for($conversation, 'conversation')->create([
            'role' => 'user',
            'content' => 'Besok kirim laporan.',
        ]);

        $planMessage = AiMessage::factory()
            ->for($conversation, 'conversation')
            ->assistantPlan($this->planPayload())
            ->create();

        $this->actingAs($user)
            ->withSession(['ai_conversation_id' => $conversation->id])
            ->post(route('ai.clear'))
            ->assertRedirect(route('ai.index'))
            ->assertSessionHas('status', 'Rencana Bima dibersihkan. Riwayat obrolan tetap tersimpan.');

        $this->assertNotNull($planMessage->fresh()?->dismissed_at);
        $this->assertDatabaseCount('ai_messages', 2);

        $this->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Besok kirim laporan.')
            ->assertSee('Kerjakan laporan lebih dulu.')
            ->assertDontSee('Tambahkan ke list tugas');
    }

    public function test_it_loads_a_previous_conversation(): void
    {
        $user = User::factory()->create();
        $oldConversation = AiConversation::factory()->for($user)->create([
            'title' => 'Obrolan lama.',
        ]);

        AiMessage::factory()->for($oldConversation, 'conversation')->create([
            'role' => 'user',
            'content' => 'Isi obrolan lama.',
        ]);

        $newConversation = AiConversation::factory()->for($user)->create([
            'title' => 'Obrolan baru.',
        ]);

        AiMessage::factory()->for($newConversation, 'conversation')->create([
            'role' => 'user',
            'content' => 'Isi obrolan baru.',
        ]);

        $this->actingAs($user)
            ->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Isi obrolan baru.')
            ->assertSee('Obrolan lama.')
            ->assertDontSee('Isi obrolan lama.');

        $this->get(route('ai.conversations.show', $oldConversation))
            ->assertRedirect(route('ai.index'));

        $this->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Isi obrolan lama.')
            ->assertSee('Obrolan baru.');
    }

    public function test_users_cannot_open_another_users_conversation(): void
    {
        $user = User::factory()->create();
        $conversation = AiConversation::factory()->create();

        $this->actingAs($user)
            ->get(route('ai.conversations.show', $conversation))
            ->assertNotFound();
    }

    public function test_it_starts_a_new_conversation_without_losing_history(): void
    {
        $user = User::factory()->create();
        $conversation = AiConversation::factory()->for($user)->create([
            'title' => 'Obrolan lama.',
        ]);

        AiMessage::factory()->for($conversation, 'conversation')->create([
            'role' => 'user',
            'content' => 'Isi obrolan lama.',
        ]);

        $this->actingAs($user)
            ->withSession(['ai_conversation_id' => $conversation->id])
            ->post(route('ai.conversations.store'))
            ->assertRedirect(route('ai.index'));

        $this->assertDatabaseCount('ai_conversations', 2);
        $this->assertDatabaseCount('ai_messages', 1);

        $newConversation = AiConversation::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->firstOrFail();

        $this->assertNotSame($conversation->id, $newConversation->id);
        $this->assertSame($newConversation->id, session('ai_conversation_id'));

        $this->get(route('ai.index'))
            ->assertOk()
            ->assertSee('Ada tugas apa hari ini?')
            ->assertSee('Obrolan lama.')
            ->assertDontSee('Isi obrolan lama.');
    }

    public function test_ai_plan_requests_are_throttled_to_one_every_five_seconds(): void
    {
        $user = User::factory()->create();

        $this->mock(AiService::class)
            ->shouldReceive('planTasks')
            ->twice()
            ->andReturn($this->planPayload());

        $this->actingAs($user);

        $this->from(route('ai.index'))
            ->post(route('ai.plan'), ['description' => 'Deskripsi pertama'])
            ->assertRedirect(route('ai.index'));

        $this->from(route('ai.index'))
            ->post(route('ai.plan'), ['description' => 'Deskripsi kedua'])
            ->assertRedirect(route('ai.index'))
            ->assertSessionHas('error', 'Tunggu 5 detik sebelum mengirim prompt lagi.');

        $this->travel(5)->seconds();

        $this->from(route('ai.index'))
            ->post(route('ai.plan'), ['description' => 'Deskripsi ketiga'])
            ->assertRedirect(route('ai.index'));

        $this->travelBack();
    }

    /**
     * Build a plan payload for AI service mocks.
     *
     * @return array{summary: string, tasks: list<array<string, mixed>>}
     */
    private function planPayload(string $title = 'Kirim laporan'): array
    {
        return [
            'summary' => 'Kerjakan laporan lebih dulu.',
            'tasks' => [
                [
                    'title' => $title,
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
        ];
    }
}
