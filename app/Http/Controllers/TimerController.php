<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class TimerController extends Controller
{
    /**
     * Start a stopwatch session for the given task, stopping any existing active timer first.
     */
    public function start(Request $request, Task $task): RedirectResponse
    {
        Gate::authorize('update', $task);

        $user = $request->user();
        $alreadyRunning = false;

        DB::transaction(function () use ($user, $task, &$alreadyRunning): void {
            $now = now();

            $activeLogs = $user->timeLogs()
                ->whereNull('ended_at')
                ->lockForUpdate()
                ->get();

            if ($activeLogs->contains('task_id', $task->id)) {
                $alreadyRunning = true;

                return;
            }

            foreach ($activeLogs as $activeLog) {
                $activeLog->update([
                    'ended_at' => $now,
                    'duration_seconds' => max(0, (int) $activeLog->started_at->diffInSeconds($now)),
                ]);
            }

            $task->timeLogs()->create([
                'user_id' => $user->id,
                'started_at' => $now,
            ]);

            if ($task->status !== 'doing') {
                $task->update([
                    'status' => 'doing',
                    'completed_at' => null,
                ]);
            }
        });

        if ($alreadyRunning) {
            return redirect()
                ->route('tasks.show', $task)
                ->with('status', 'Stopwatch sudah berjalan untuk tugas ini.');
        }

        return redirect()
            ->route('tasks.show', $task)
            ->with('status', 'Stopwatch dimulai. Fokus kerjakan tugas ini!');
    }

    /**
     * Stop the authenticated user's currently active stopwatch session.
     */
    public function stop(Request $request): RedirectResponse
    {
        $user = $request->user();
        $stopped = false;

        DB::transaction(function () use ($user, &$stopped): void {
            $now = now();

            $activeLogs = $user->timeLogs()
                ->whereNull('ended_at')
                ->lockForUpdate()
                ->get();

            foreach ($activeLogs as $activeLog) {
                $activeLog->update([
                    'ended_at' => $now,
                    'duration_seconds' => max(0, (int) $activeLog->started_at->diffInSeconds($now)),
                ]);
                $stopped = true;
            }
        });

        return back()->with(
            'status',
            $stopped
                ? 'Stopwatch dihentikan dan waktu berhasil dicatat.'
                : 'Tidak ada stopwatch yang sedang berjalan.',
        );
    }
}
