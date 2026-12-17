<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConditionRequest;
use App\Services\FuzzyMamdani;
use App\Services\TaskLoad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConditionController extends Controller
{
    /**
     * Display the condition check form, latest result, and recent history.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $workload = TaskLoad::forUser($user);

        $history = $user->conditionLogs()
            ->latest('created_at')
            ->latest('id')
            ->limit(5)
            ->get();

        $latestLog = $history->first();

        $activeQuadrants = $user->tasks()
            ->where('status', '!=', 'done')
            ->select(['is_important', 'is_urgent'])
            ->get()
            ->pluck('quadrant')
            ->unique()
            ->values()
            ->all();

        $latestAdvice = null;
        $recommendedMinutes = null;

        if ($latestLog !== null) {
            $evaluated = FuzzyMamdani::evaluate(
                energy: (float) $latestLog->energy,
                stress: (float) $latestLog->stress,
                workload: $workload,
            );

            $recommendedMinutes = $evaluated['recommended_minutes'];
            $latestLog->score = $evaluated['score'];
            $latestLog->label = $evaluated['label'];
            $latestLog->workload = $workload;

            $latestAdvice = FuzzyMamdani::contextualAdvice(
                score: $evaluated['score'],
                availableQuadrants: $activeQuadrants,
                recommendedMinutes: $recommendedMinutes,
            );
        }

        return view('condition.index', [
            'workload' => $workload,
            'latestLog' => $latestLog,
            'latestAdvice' => $latestAdvice,
            'recommendedMinutes' => $recommendedMinutes,
            'history' => $history,
        ]);
    }

    /**
     * Evaluate the user's current condition via Fuzzy Mamdani and store the log.
     */
    public function store(StoreConditionRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $workload = TaskLoad::forUser($user);
        $result = FuzzyMamdani::evaluate(
            energy: (float) $validated['energy'],
            stress: (float) $validated['stress'],
            workload: $workload,
        );

        $user->conditionLogs()->create([
            'energy' => $validated['energy'],
            'stress' => $validated['stress'],
            'workload' => $workload,
            'score' => $result['score'],
            'label' => $result['label'],
        ]);

        $targetRoute = $request->input('redirect_to') === 'dashboard'
            ? 'dashboard'
            : 'condition.index';

        return redirect()
            ->route($targetRoute)
            ->with('status', 'Kondisi kamu berhasil dihitung dan disimpan.')
            ->with('condition_result', $result);
    }
}
