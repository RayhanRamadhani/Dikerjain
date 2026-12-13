<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\FuzzyMamdani;
use App\Services\TaskLoad;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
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
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();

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

        $ganttTasks = $user->tasks()
            ->where('status', '!=', 'done')
            ->whereNotNull('deadline')
            ->orderByQuadrant()
            ->orderBy('deadline')
            ->orderBy('id')
            ->get();

        $gantt = [
            'week' => $this->buildGanttRange($ganttTasks, $weekStart, $weekEnd, $now, 'week'),
            'month' => $this->buildGanttRange($ganttTasks, $monthStart, $monthEnd, $now, 'month'),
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
                workload: $workload,
            );

            $conditionSummary = [
                'energy' => (int) $latestCondition->energy,
                'stress' => (int) $latestCondition->stress,
                'score' => $evaluated['score'],
                'label' => $evaluated['label'],
                'recommended_minutes' => $evaluated['recommended_minutes'],
                'advice' => FuzzyMamdani::contextualAdvice(
                    score: $evaluated['score'],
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
            'gantt' => $gantt,
            'workload' => $workload,
            'conditionSummary' => $conditionSummary,
            'activeTimer' => $activeTimer,
        ]);
    }

    /**
     * Build Gantt chart columns and bar coordinates for a given date range.
     *
     * @param  Collection<int, Task>  $tasks
     * @return array{
     *     range_label: string,
     *     columns: list<array{label: string, sub: string, is_today: bool, show_label: bool}>,
     *     today_pct: float|null,
     *     rows: list<array{
     *         id: int,
     *         title: string,
     *         quadrant: string,
     *         url: string,
     *         bar_class: string,
     *         left_pct: float,
     *         width_pct: float,
     *         date_range: string,
     *         is_overdue: bool,
     *         is_clipped_left: bool,
     *         is_clipped_right: bool
     *     }>
     * }
     */
    private function buildGanttRange(
        Collection $tasks,
        CarbonInterface $rangeStart,
        CarbonInterface $rangeEnd,
        CarbonInterface $now,
        string $mode,
    ): array {
        $start = $rangeStart->copy()->startOfDay();
        $end = $rangeEnd->copy()->endOfDay();
        $totalDays = (int) $start->diffInDays($end) + 1;
        $totalSeconds = max(1, (int) $start->diffInSeconds($end));

        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $columns = [];

        for ($i = 0; $i < $totalDays; $i++) {
            $day = $start->copy()->addDays($i);
            $dayNumber = (int) $day->format('j');
            $isLastDay = $i === $totalDays - 1;

            if ($mode === 'week') {
                $columns[] = [
                    'label' => $dayNames[(int) $day->format('w')],
                    'sub' => $day->format('d'),
                    'is_today' => $day->isToday(),
                    'show_label' => true,
                ];
            } else {
                $showLabel = $dayNumber === 1 || $dayNumber % 5 === 0 || $isLastDay || $day->isToday();
                $columns[] = [
                    'label' => (string) $dayNumber,
                    'sub' => '',
                    'is_today' => $day->isToday(),
                    'show_label' => $showLabel,
                ];
            }
        }

        $todayPct = null;
        if ($now->betweenIncluded($start, $end)) {
            $todayPct = round(((int) $start->diffInSeconds($now) / $totalSeconds) * 100, 2);
        }

        $barColors = [
            'Q1' => 'bg-rose-500 hover:bg-rose-600 dark:bg-rose-500/90 dark:hover:bg-rose-400',
            'Q2' => 'bg-indigo-500 hover:bg-indigo-600 dark:bg-indigo-500/90 dark:hover:bg-indigo-400',
            'Q3' => 'bg-amber-500 hover:bg-amber-600 dark:bg-amber-500/90 dark:hover:bg-amber-400',
            'Q4' => 'bg-slate-400 hover:bg-slate-500 dark:bg-slate-500 dark:hover:bg-slate-400',
        ];

        $rows = [];

        foreach ($tasks as $task) {
            $rawStart = ($task->start_date ?? $task->deadline)->copy()->startOfDay();
            $rawEnd = $task->deadline->copy()->endOfDay();

            if ($rawEnd->lt($rawStart)) {
                $rawEnd = $rawStart->copy()->endOfDay();
            }

            if ($rawEnd->lt($start) || $rawStart->gt($end)) {
                continue;
            }

            $clippedStart = $rawStart->lt($start) ? $start->copy() : $rawStart;
            $clippedEnd = $rawEnd->gt($end) ? $end->copy() : $rawEnd;

            $leftPct = round(((int) $start->diffInSeconds($clippedStart) / $totalSeconds) * 100, 2);
            $rawWidthPct = round(((int) $clippedStart->diffInSeconds($clippedEnd) / $totalSeconds) * 100, 2);
            $minWidth = $mode === 'week' ? 8.0 : 3.2;
            $widthPct = max($minWidth, $rawWidthPct);

            if ($leftPct + $widthPct > 100.0) {
                $leftPct = max(0.0, 100.0 - $widthPct);
            }

            $dateRange = $task->start_date !== null
                ? $task->start_date->format('d M').' – '.$task->deadline->format('d M')
                : 'Deadline '.$task->deadline->format('d M');

            $rows[] = [
                'id' => $task->id,
                'title' => $task->title,
                'quadrant' => $task->quadrant,
                'url' => route('tasks.show', $task),
                'bar_class' => $barColors[$task->quadrant] ?? $barColors['Q4'],
                'left_pct' => $leftPct,
                'width_pct' => $widthPct,
                'date_range' => $dateRange,
                'is_overdue' => $task->deadline->lt($now),
                'is_clipped_left' => $rawStart->lt($start),
                'is_clipped_right' => $rawEnd->gt($end),
            ];
        }

        $rangeLabel = $mode === 'week'
            ? $start->format('d M').' – '.$end->format('d M Y')
            : $start->translatedFormat('F Y');

        return [
            'range_label' => $rangeLabel,
            'columns' => $columns,
            'today_pct' => $todayPct,
            'rows' => $rows,
        ];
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
