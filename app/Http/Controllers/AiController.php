<?php

namespace App\Http\Controllers;

use App\Exceptions\AiServiceException;
use App\Http\Requests\PlanTasksRequest;
use App\Models\Task;
use App\Services\AiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AiController extends Controller
{
    /**
     * Display the AI task planning page.
     */
    public function index(Request $request): View
    {
        return view('ai.index', [
            'draft' => $this->draft($request),
        ]);
    }

    /**
     * Ask the AI to turn a task description into an ordered draft.
     */
    public function plan(PlanTasksRequest $request, AiService $aiService): RedirectResponse
    {
        $request->session()->forget('ai_task_draft');

        $description = (string) $request->validated('description');

        try {
            $plan = $aiService->planTasks($request->user(), $description);
        } catch (AiServiceException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        $request->session()->put('ai_task_draft', [
            'source' => $description,
            'summary' => $plan['summary'],
            'tasks' => $plan['tasks'],
        ]);

        return redirect()
            ->route('ai.index')
            ->with('status', 'Rencana tugas berhasil dibuat. Cek dulu sebelum ditambahkan.');
    }

    /**
     * Persist the current AI draft to the user's task list.
     */
    public function store(Request $request): RedirectResponse
    {
        $draft = $this->draft($request);

        if ($draft === null) {
            return redirect()
                ->route('ai.index')
                ->with('error', 'Belum ada rencana tugas untuk ditambahkan.');
        }

        $createdCount = DB::transaction(function () use ($request, $draft): int {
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

            $request->session()->forget('ai_task_draft');

            return count($draft['tasks']);
        });

        return redirect()
            ->route('tasks.index')
            ->with('status', $createdCount === 1
                ? 'Tugas berhasil ditambahkan ke list.'
                : "{$createdCount} tugas berhasil ditambahkan ke list.");
    }

    /**
     * Clear the current AI draft.
     */
    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget(['ai_task_draft', 'ai_chat', 'ai_sort_result']);

        return redirect()
            ->route('ai.index')
            ->with('status', 'Rencana AI dibersihkan.');
    }

    /**
     * Get a validated AI draft from the session.
     *
     * @return array{
     *     source: string,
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
    private function draft(Request $request): ?array
    {
        $draft = $request->session()->get('ai_task_draft');

        if (! is_array($draft) || ! is_array($draft['tasks'] ?? null) || $draft['tasks'] === []) {
            return null;
        }

        $tasks = [];

        foreach (array_slice($draft['tasks'], 0, 10) as $task) {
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

        $source = is_string($draft['source'] ?? null) ? mb_substr($draft['source'], 0, 5000) : '';
        $summary = is_string($draft['summary'] ?? null) ? trim($draft['summary']) : '';

        return [
            'source' => $source,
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
