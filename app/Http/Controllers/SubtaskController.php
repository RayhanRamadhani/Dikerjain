<?php

namespace App\Http\Controllers;

use App\Models\Subtask;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class SubtaskController extends Controller
{
    /**
     * Toggle a subtask's completion state.
     */
    public function toggle(Task $task, Subtask $subtask): RedirectResponse
    {
        Gate::authorize('update', $task);

        $subtask->update([
            'is_done' => ! $subtask->is_done,
        ]);

        $totalSubtasks = $task->subtasks()->count();
        $allSubtasksDone = $totalSubtasks > 0 && $task->subtasks()->where('is_done', false)->doesntExist();
        $statusMessage = 'Subtugas diperbarui.';

        if ($allSubtasksDone && $task->status !== 'done') {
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

            $statusMessage = 'Semua subtugas selesai! Tugas otomatis ditandai selesai.';
        } elseif (! $allSubtasksDone && $task->status === 'done') {
            $hasTimeLogs = $task->timeLogs()->exists();

            $task->update([
                'status' => $hasTimeLogs ? 'doing' : 'todo',
                'completed_at' => null,
            ]);

            $statusMessage = 'Subtugas dibuka kembali. Status tugas diperbarui.';
        }

        return redirect()
            ->route('tasks.show', $task)
            ->with('status', $statusMessage);
    }
}
