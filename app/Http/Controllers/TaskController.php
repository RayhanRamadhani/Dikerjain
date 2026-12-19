<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Services\AiConversationService;
use App\Support\TaskRarity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Display the user's tasks.
     */
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $status = in_array($status, Task::STATUSES, true) ? $status : null;

        $quadrant = $request->string('quadrant')->toString();
        $quadrant = in_array($quadrant, Task::QUADRANTS, true) ? $quadrant : null;

        $tasks = $request->user()
            ->tasks()
            ->when($status !== null, fn ($query) => $query->where('status', $status))
            ->when($quadrant !== null, fn ($query) => $query->inQuadrant($quadrant))
            ->withCount([
                'subtasks',
                'subtasks as completed_subtasks_count' => fn ($query) => $query->where('is_done', true),
            ])
            ->orderByQuadrant()
            ->orderByRaw('deadline IS NULL')
            ->orderBy('deadline')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString()
            ->through(fn (Task $task): array => [
                'task' => $task,
                'rarity' => TaskRarity::for($task),
            ]);

        return view('tasks.index', [
            'tasks' => $tasks,
            'statusFilter' => $status,
            'quadrantFilter' => $quadrant,
            'hasFilters' => $status !== null || $quadrant !== null,
        ]);
    }

    /**
     * Display the task details.
     */
    public function show(Task $task): View
    {
        Gate::authorize('view', $task);

        $task->load('subtasks');

        return view('tasks.show', [
            'task' => $task,
            'rarity' => TaskRarity::for($task),
        ]);
    }

    /**
     * Show the form for creating a new task.
     */
    public function create(Request $request, AiConversationService $aiConversations): View
    {
        $conversation = $aiConversations->activeConversation(
            $request->user(),
            $request->session()->get('ai_conversation_id'),
        );

        return view('tasks.create', [
            'aiPlan' => $conversation === null ? null : $aiConversations->activePlan($conversation),
            'aiMessages' => $conversation === null
                ? collect()
                : $conversation->messages()
                    ->reorder()
                    ->latest('id')
                    ->limit(4)
                    ->get()
                    ->reverse(),
        ]);
    }

    /**
     * Store a newly created task and its subtasks.
     */
    public function store(StoreTaskRequest $request, AiConversationService $aiConversations): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated): void {
            $task = $request->user()->tasks()->create($this->taskAttributes($validated));

            $this->syncSubtasks($task, $validated['subtasks'] ?? []);
        });

        if ($request->boolean('from_ai_plan')) {
            $this->consumeActiveAiPlan($request, $aiConversations);
        }

        return redirect()
            ->route('tasks.index')
            ->with('status', 'Tugas berhasil dibuat.');
    }

    /**
     * Mark the active AI plan as added so it no longer auto-fills the create form.
     */
    private function consumeActiveAiPlan(Request $request, AiConversationService $aiConversations): void
    {
        $conversation = $aiConversations->activeConversation(
            $request->user(),
            $request->session()->get('ai_conversation_id'),
        );

        $planMessage = $conversation === null ? null : $aiConversations->latestPlanMessage($conversation);

        if ($planMessage !== null && $planMessage->added_at === null && $planMessage->dismissed_at === null) {
            $planMessage->forceFill(['added_at' => now()])->save();
        }
    }

    /**
     * Show the form for editing the task.
     */
    public function edit(Task $task): View
    {
        Gate::authorize('update', $task);

        $task->load('subtasks');

        return view('tasks.edit', [
            'task' => $task,
        ]);
    }

    /**
     * Update the task and synchronize its subtasks.
     */
    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        Gate::authorize('update', $task);

        $validated = $request->validated();

        DB::transaction(function () use ($task, $validated): void {
            $task->update($this->taskAttributes($validated));

            $this->syncSubtasks($task, $validated['subtasks'] ?? []);
        });

        return redirect()
            ->route('tasks.index')
            ->with('status', 'Tugas berhasil diperbarui.');
    }

    /**
     * Mark the task as finished.
     */
    public function complete(Task $task): RedirectResponse
    {
        Gate::authorize('update', $task);

        if ($task->status !== 'done') {
            $now = now();

            $task->timeLogs()
                ->whereNull('ended_at')
                ->get()
                ->each(function ($activeLog) use ($now): void {
                    $activeLog->update([
                        'ended_at' => $now,
                        'duration_seconds' => max(0, (int) $activeLog->started_at->diffInSeconds($now)),
                    ]);
                });

            $task->update([
                'status' => 'done',
                'completed_at' => $now,
            ]);
        }

        return back()->with('status', 'Tugas ditandai selesai.');
    }

    /**
     * Reopen a finished task.
     */
    public function reopen(Task $task): RedirectResponse
    {
        Gate::authorize('update', $task);

        $task->update([
            'status' => 'todo',
            'completed_at' => null,
        ]);

        return back()->with('status', 'Tugas dibuka lagi.');
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task): RedirectResponse
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('status', 'Tugas berhasil dihapus.');
    }

    /**
     * Get the task attributes that may be persisted from the form.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function taskAttributes(array $validated): array
    {
        return Arr::only($validated, [
            'title',
            'description',
            'start_date',
            'deadline',
            'is_important',
            'is_urgent',
        ]);
    }

    /**
     * Create, update, and delete subtasks to match the submitted list.
     *
     * @param  array<int, array<string, mixed>>  $subtasks
     */
    private function syncSubtasks(Task $task, array $subtasks): void
    {
        $existingSubtasks = $task->subtasks()->get()->keyBy('id');
        $keptSubtaskIDs = [];

        foreach ($subtasks as $subtaskData) {
            $subtaskID = $subtaskData['id'] ?? null;
            $attributes = [
                'title' => $subtaskData['title'],
                'is_important' => $subtaskData['is_important'],
                'is_urgent' => $subtaskData['is_urgent'],
            ];

            if ($subtaskID !== null && $existingSubtasks->has($subtaskID)) {
                $existingSubtasks->get($subtaskID)->update($attributes);
                $keptSubtaskIDs[] = $subtaskID;

                continue;
            }

            $subtask = $task->subtasks()->create($attributes);
            $keptSubtaskIDs[] = $subtask->id;
        }

        $subtasksToDelete = $task->subtasks();

        if ($keptSubtaskIDs !== []) {
            $subtasksToDelete->whereKeyNot($keptSubtaskIDs);
        }

        $subtasksToDelete->delete();
    }
}
