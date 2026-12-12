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

        return redirect()
            ->route('tasks.show', $task)
            ->with('status', 'Subtugas diperbarui.');
    }
}
