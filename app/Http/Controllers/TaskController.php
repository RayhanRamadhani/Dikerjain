<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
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
        $tasks = $request->user()
            ->tasks()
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
            ->through(fn (Task $task): array => [
                'task' => $task,
                'rarity' => TaskRarity::for($task),
            ]);

        return view('tasks.index', [
            'tasks' => $tasks,
        ]);
    }

    /**
     * Show the form for creating a new task.
     */
    public function create(): View
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created task and its subtasks.
     */
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated): void {
            $task = $request->user()->tasks()->create($this->taskAttributes($validated));

            $this->syncSubtasks($task, $validated['subtasks'] ?? []);
        });

        return redirect()
            ->route('tasks.index')
            ->with('status', 'Tugas berhasil dibuat.');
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
