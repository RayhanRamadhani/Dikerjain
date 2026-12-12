<?php

namespace App\Http\Controllers;

use App\Exceptions\AiServiceException;
use App\Http\Requests\PlanTasksRequest;
use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Models\Task;
use App\Services\AiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AiController extends Controller
{
    /**
     * Display the AI task planning page.
     */
    public function index(Request $request): View
    {
        $conversation = $this->activeConversation($request);
        $messages = $conversation?->messages()->get() ?? collect();
        $latestPlan = $conversation?->messages()->reorder()->whereNotNull('plan')->latest('id')->first();

        $draft = null;

        if ($latestPlan !== null && $latestPlan->added_at === null && $latestPlan->dismissed_at === null) {
            $draft = $this->draftFromPlan($latestPlan->plan);
        }

        $conversations = $request->user()
            ->aiConversations()
            ->withCount('messages')
            ->latest('updated_at')
            ->latest('id')
            ->limit(20)
            ->get()
            ->filter(fn (AiConversation $item): bool => $item->messages_count > 0 || $item->is($conversation))
            ->values();

        return view('ai.index', [
            'conversation' => $conversation,
            'conversations' => $conversations,
            'messages' => $messages,
            'draft' => $draft,
        ]);
    }

    /**
     * Ask the AI to turn a task description into an ordered draft.
     */
    public function plan(PlanTasksRequest $request, AiService $aiService): RedirectResponse
    {
        $description = (string) $request->validated('description');
        $conversation = $this->activeConversation($request);

        $history = $conversation === null
            ? []
            : $conversation->messages()
                ->reorder()
                ->latest('id')
                ->limit(10)
                ->get()
                ->reverse()
                ->map(fn (AiMessage $message): array => [
                    'role' => $message->role,
                    'content' => $message->content,
                ])
                ->values()
                ->all();

        try {
            $plan = $aiService->planTasks($request->user(), $description, $history);
        } catch (AiServiceException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        $conversation = DB::transaction(function () use ($request, $conversation, $description, $plan): AiConversation {
            $conversation ??= $request->user()->aiConversations()->create();

            if (! is_string($conversation->title) || trim($conversation->title) === '') {
                $conversation->title = Str::limit($description, 60);
            }

            $conversation->save();

            $conversation->messages()->create([
                'role' => 'user',
                'content' => $description,
            ]);

            $conversation->messages()->create([
                'role' => 'assistant',
                'content' => $plan['summary'],
                'plan' => [
                    'summary' => $plan['summary'],
                    'tasks' => $plan['tasks'],
                ],
            ]);

            return $conversation;
        });

        $request->session()->put('ai_conversation_id', $conversation->id);

        return redirect()
            ->route('ai.index')
            ->with('status', 'Rencana tugas berhasil dibuat. Cek dulu sebelum ditambahkan.');
    }

    /**
     * Persist the current AI draft to the user's task list.
     */
    public function store(Request $request): RedirectResponse
    {
        $conversation = $this->activeConversation($request);
        $planMessage = $conversation?->messages()->reorder()->whereNotNull('plan')->latest('id')->first();

        if ($planMessage === null || $planMessage->added_at !== null || $planMessage->dismissed_at !== null) {
            return redirect()
                ->route('ai.index')
                ->with('error', 'Belum ada rencana tugas untuk ditambahkan.');
        }

        $draft = $this->draftFromPlan($planMessage->plan);

        if ($draft === null) {
            return redirect()
                ->route('ai.index')
                ->with('error', 'Belum ada rencana tugas untuk ditambahkan.');
        }

        $createdCount = DB::transaction(function () use ($request, $planMessage, $draft): int {
            foreach ($draft['tasks'] as $taskData) {
                $task = $request->user()->tasks()->create([
                    'title' => $taskData['title'],
                    'description' => $taskData['description'],
                    'deadline' => $taskData['deadline'],
                    'is_important' => $taskData['is_important'],
                    'is_urgent' => $taskData['is_urgent'],
                    'status' => 'todo',
                    'completed_at' => null,
                ]);

                $task->subtasks()->createMany(array_map(
                    fn (array $subtask): array => [
                        'title' => $subtask['title'],
                        'is_important' => $subtask['is_important'],
                        'is_urgent' => $subtask['is_urgent'],
                    ],
                    $taskData['subtasks'],
                ));
            }

            $planMessage->forceFill(['added_at' => now()])->save();

            return count($draft['tasks']);
        });

        return redirect()
            ->route('tasks.index')
            ->with('status', $createdCount === 1
                ? 'Tugas berhasil ditambahkan ke list.'
                : "{$createdCount} tugas berhasil ditambahkan ke list.");
    }

    /**
     * Discard the current AI draft without removing the conversation history.
     */
    public function clear(Request $request): RedirectResponse
    {
        $conversation = $this->activeConversation($request);
        $planMessage = $conversation?->messages()->reorder()->whereNotNull('plan')->latest('id')->first();

        if ($planMessage !== null && $planMessage->added_at === null && $planMessage->dismissed_at === null) {
            $planMessage->forceFill(['dismissed_at' => now()])->save();
        }

        $request->session()->forget(['ai_task_draft', 'ai_chat', 'ai_sort_result']);

        return redirect()
            ->route('ai.index')
            ->with('status', 'Rencana AI dibersihkan. Riwayat obrolan tetap tersimpan.');
    }

    /**
     * Start a fresh AI conversation.
     */
    public function newConversation(Request $request): RedirectResponse
    {
        $active = $this->activeConversation($request);

        if ($active !== null && $active->messages()->doesntExist()) {
            $active->delete();
        }

        $conversation = $request->user()->aiConversations()->create();
        $request->session()->put('ai_conversation_id', $conversation->id);

        return redirect()->route('ai.index');
    }

    /**
     * Open a previous AI conversation.
     */
    public function show(Request $request, AiConversation $conversation): RedirectResponse
    {
        abort_unless($conversation->user_id === $request->user()->id, 404);

        $request->session()->put('ai_conversation_id', $conversation->id);

        return redirect()->route('ai.index');
    }

    /**
     * Get the conversation selected for this session, or the latest one.
     */
    private function activeConversation(Request $request): ?AiConversation
    {
        $conversationId = $request->session()->get('ai_conversation_id');

        if (is_numeric($conversationId)) {
            $conversation = $request->user()
                ->aiConversations()
                ->find((int) $conversationId);

            if ($conversation !== null) {
                return $conversation;
            }
        }

        $conversation = $request->user()
            ->aiConversations()
            ->has('messages')
            ->latest('updated_at')
            ->latest('id')
            ->first()
            ?? $request->user()
                ->aiConversations()
                ->latest('updated_at')
                ->latest('id')
                ->first();

        if ($conversation !== null) {
            $request->session()->put('ai_conversation_id', $conversation->id);
        }

        return $conversation;
    }

    /**
     * Normalize a stored AI plan into a displayable draft.
     *
     * @param  array<string, mixed>|null  $plan
     * @return array{
     *     summary: string,
     *     tasks: list<array{
     *         title: string,
     *         description: string|null,
     *         quadrant: string,
     *         is_important: bool,
     *         is_urgent: bool,
     *         deadline: string|null,
     *         reason: string,
     *         subtasks: list<array{
     *             title: string,
     *             quadrant: string,
     *             is_important: bool,
     *             is_urgent: bool
     *         }>
     *     }>
     * }|null
     */
    private function draftFromPlan(mixed $plan): ?array
    {
        if (! is_array($plan) || ! is_array($plan['tasks'] ?? null) || $plan['tasks'] === []) {
            return null;
        }

        $tasks = [];

        foreach (array_slice($plan['tasks'], 0, 10) as $task) {
            if (! is_array($task)) {
                continue;
            }

            $title = is_string($task['title'] ?? null) ? trim($task['title']) : '';

            if ($title === '') {
                continue;
            }

            $quadrant = $this->normalizeQuadrant(
                $task['quadrant'] ?? null,
                $task['is_important'] ?? null,
                $task['is_urgent'] ?? null,
            );

            [$isImportant, $isUrgent] = $this->quadrantBooleans($quadrant);

            $subtasks = [];

            if (is_array($task['subtasks'] ?? null)) {
                foreach (array_slice($task['subtasks'], 0, 10) as $subtask) {
                    if (! is_array($subtask)) {
                        continue;
                    }

                    $subtaskTitle = is_string($subtask['title'] ?? null) ? trim($subtask['title']) : '';

                    if ($subtaskTitle === '') {
                        continue;
                    }

                    $subtaskQuadrant = $this->normalizeQuadrant(
                        $subtask['quadrant'] ?? null,
                        $subtask['is_important'] ?? null,
                        $subtask['is_urgent'] ?? null,
                    );

                    [$subtaskImportant, $subtaskUrgent] = $this->quadrantBooleans($subtaskQuadrant);

                    $subtasks[] = [
                        'title' => mb_substr($subtaskTitle, 0, 255),
                        'quadrant' => $subtaskQuadrant,
                        'is_important' => $subtaskImportant,
                        'is_urgent' => $subtaskUrgent,
                    ];
                }
            }

            $description = is_string($task['description'] ?? null) ? trim($task['description']) : '';
            $reason = is_string($task['reason'] ?? null) ? trim($task['reason']) : '';
            $deadline = null;

            if (is_string($task['deadline'] ?? null) && trim($task['deadline']) !== '') {
                try {
                    $deadline = Carbon::parse($task['deadline'])->toDateTimeString();
                } catch (\Throwable) {
                    $deadline = null;
                }
            }

            $tasks[] = [
                'title' => mb_substr($title, 0, 255),
                'description' => $description === '' ? null : mb_substr($description, 0, 5000),
                'quadrant' => $quadrant,
                'is_important' => $isImportant,
                'is_urgent' => $isUrgent,
                'deadline' => $deadline,
                'reason' => $reason === '' ? 'Tidak ada alasan dari AI.' : mb_substr($reason, 0, 240),
                'subtasks' => $subtasks,
            ];
        }

        if ($tasks === []) {
            return null;
        }

        $summary = is_string($plan['summary'] ?? null) ? trim($plan['summary']) : '';

        return [
            'summary' => $summary === ''
                ? 'Berikut rencana tugas yang bisa kamu tambahkan ke list.'
                : mb_substr($summary, 0, 1000),
            'tasks' => $tasks,
        ];
    }

    /**
     * Normalize an Eisenhower quadrant from a label or a pair of booleans.
     */
    private function normalizeQuadrant(mixed $rawQuadrant, mixed $rawImportant = null, mixed $rawUrgent = null): string
    {
        if (is_string($rawQuadrant) && preg_match('/Q[1-4]/i', $rawQuadrant, $matches) === 1) {
            return strtoupper($matches[0]);
        }

        $isImportant = filter_var($rawImportant, FILTER_VALIDATE_BOOLEAN);
        $isUrgent = filter_var($rawUrgent, FILTER_VALIDATE_BOOLEAN);

        return match (true) {
            $isImportant && $isUrgent => 'Q1',
            $isImportant => 'Q2',
            $isUrgent => 'Q3',
            default => 'Q4',
        };
    }

    /**
     * Convert a quadrant into its importance and urgency booleans.
     *
     * @return array{0: bool, 1: bool}
     */
    private function quadrantBooleans(string $quadrant): array
    {
        return match ($quadrant) {
            'Q1' => [true, true],
            'Q2' => [true, false],
            'Q3' => [false, true],
            default => [false, false],
        };
    }
}
