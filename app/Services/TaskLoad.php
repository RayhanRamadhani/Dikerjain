<?php

namespace App\Services;

use App\Models\User;

class TaskLoad
{
    private const array QUADRANT_WEIGHTS = [
        'Q1' => 3.0,
        'Q2' => 2.0,
        'Q3' => 1.5,
        'Q4' => 0.5,
    ];

    /**
     * Calculate the active task workload score (0-10) for the given user.
     */
    public static function forUser(User $user): float
    {
        $cutoff = now()->addDays(2);

        $tasks = $user->tasks()
            ->where('status', '!=', 'done')
            ->select(['id', 'is_important', 'is_urgent', 'deadline'])
            ->get();

        $total = 0.0;

        foreach ($tasks as $task) {
            $total += self::QUADRANT_WEIGHTS[$task->quadrant];

            if ($task->deadline !== null && $task->deadline->lte($cutoff)) {
                $total += 1.0;
            }
        }

        return min(10.0, round($total, 1));
    }
}
