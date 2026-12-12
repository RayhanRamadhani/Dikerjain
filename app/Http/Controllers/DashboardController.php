<?php

namespace App\Http\Controllers;

use App\Services\FuzzyMamdani;
use App\Services\TaskLoad;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the authenticated user's dashboard overview.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $now = now();
        $weekStart = $now->copy()->startOfWeek();
        $weekEnd = $now->copy()->endOfWeek();

        $totalTasks = $user->tasks()->count();
        $completedTasks = $user->tasks()->where('status', 'done')->count();
        $activeTasksCount = $totalTasks - $completedTasks;
        $overdueTasksCount = $user->tasks()
            ->where('status', '!=', 'done')
            ->whereNotNull('deadline')
            ->where('deadline', '<', $now)
            ->count();

        $weeklySeconds = (int) $user->timeLogs()
            ->where('started_at', '>=', $weekStart)
            ->sum('duration_seconds');

        $topTasks = $user->tasks()
            ->where('status', '!=', 'done')
            ->withCount([
                'subtasks',
                'subtasks as completed_subtasks_count' => fn ($query) => $query->where('is_done', true),
            ])
            ->orderByQuadrant()
            ->orderByRaw('deadline IS NULL')
            ->orderBy('deadline')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $activeWithDeadline = $user->tasks()
            ->where('status', '!=', 'done')
            ->whereNotNull('deadline')
            ->where('deadline', '<=', $weekEnd)
            ->orderBy('deadline')
            ->orderByQuadrant()
            ->get();

        $timeline = [
            'overdue' => [
                'label' => 'Terlambat',
                'tasks' => $activeWithDeadline->filter(fn ($task) => $task->deadline->lt($now))->values(),
            ],
            'today' => [
                'label' => 'Hari ini',
                'tasks' => $activeWithDeadline->filter(fn ($task) => $task->deadline->gte($now) && $task->deadline->isToday())->values(),
            ],
            'tomorrow' => [
                'label' => 'Besok',
                'tasks' => $activeWithDeadline->filter(fn ($task) => $task->deadline->isTomorrow())->values(),
            ],
            'this_week' => [
                'label' => 'Minggu ini',
                'tasks' => $activeWithDeadline->filter(fn ($task) => ! $task->deadline->isToday() && ! $task->deadline->isTomorrow() && $task->deadline->gt($now))->values(),
            ],
        ];

        $workload = TaskLoad::forUser($user);

        $activeQuadrants = $user->tasks()
            ->where('status', '!=', 'done')
            ->select(['is_important', 'is_urgent'])
            ->get()
            ->pluck('quadrant')
            ->unique()
            ->values()
            ->all();

        $latestCondition = $user->conditionLogs()
            ->latest('created_at')
            ->latest('id')
            ->first();

        $conditionSummary = null;
        if ($latestCondition !== null) {
            $evaluated = FuzzyMamdani::evaluate(
                energy: (float) $latestCondition->energy,
                stress: (float) $latestCondition->stress,
                workload: (float) $latestCondition->workload,
            );

            $conditionSummary = [
                'score' => (float) $latestCondition->score,
                'label' => $latestCondition->label,
                'recommended_minutes' => $evaluated['recommended_minutes'],
                'advice' => FuzzyMamdani::contextualAdvice(
                    score: (float) $latestCondition->score,
                    availableQuadrants: $activeQuadrants,
                    recommendedMinutes: $evaluated['recommended_minutes'],
                ),
                'checked_at' => $latestCondition->created_at,
            ];
        }

        $activeTimer = $user->timeLogs()
            ->with('task:id,title')
            ->whereNull('ended_at')
            ->latest('started_at')
            ->first();

        return view('dashboard', [
            'stats' => [
                'total' => $totalTasks,
                'completed' => $completedTasks,
                'active' => $activeTasksCount,
                'overdue' => $overdueTasksCount,
                'weekly_work_formatted' => $this->formatDuration($weeklySeconds),
            ],
            'topTasks' => $topTasks,
            'timeline' => $timeline,
            'workload' => $workload,
            'conditionSummary' => $conditionSummary,
            'activeTimer' => $activeTimer,
        ]);
    }

    private function formatDuration(int $seconds): string
    {
        if ($seconds <= 0) {
            return '0m';
        }

        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);

        if ($hours > 0 && $minutes > 0) {
            return "{$hours}j {$minutes}m";
        }

        if ($hours > 0) {
            return "{$hours}j";
        }

        if ($minutes > 0) {
            return "{$minutes}m";
        }

        return "{$seconds}d";
    }
}
