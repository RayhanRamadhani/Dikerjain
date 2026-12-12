<?php

namespace App\Support;

use App\Models\Task;

class TaskRarity
{
    /**
     * Resolve the game-style rarity for a task based on priority and deadline.
     *
     * @return array{
     *     key: string,
     *     border: string,
     *     surface: string,
     *     glow: string,
     *     hoverGlow: string
     * }
     */
    public static function for(Task $task): array
    {
        $key = self::resolveKey($task);

        return [
            'key' => $key,
            ...self::styles()[$key],
        ];
    }

    /**
     * Determine which rarity tier applies to the task.
     */
    private static function resolveKey(Task $task): string
    {
        if ($task->status === 'done') {
            return 'common';
        }

        $quadrant = self::quadrant($task);
        $deadline = $task->deadline;
        $isDueWithinThreeDays = $deadline !== null && $deadline->lte(now()->addDays(3));
        $isDueWithinSevenDays = $deadline !== null && $deadline->lte(now()->addDays(7));

        return match (true) {
            $quadrant === 'Q1' && $isDueWithinThreeDays => 'legendary',
            $quadrant === 'Q1' || (in_array($quadrant, ['Q2', 'Q3'], true) && $isDueWithinThreeDays) => 'epic',
            in_array($quadrant, ['Q2', 'Q3'], true) || $isDueWithinSevenDays => 'rare',
            default => 'common',
        };
    }

    /**
     * Resolve the task's Eisenhower quadrant.
     */
    private static function quadrant(Task $task): string
    {
        return match (true) {
            $task->is_important && $task->is_urgent => 'Q1',
            $task->is_important => 'Q2',
            $task->is_urgent => 'Q3',
            default => 'Q4',
        };
    }

    /**
     * Get the visual classes for every rarity tier.
     *
     * Only epic and legendary tasks receive a glow.
     *
     * @return array<string, array{
     *     border: string,
     *     surface: string,
     *     glow: string,
     *     hoverGlow: string
     * }>
     */
    private static function styles(): array
    {
        return [
            'common' => [
                'border' => 'border-slate-300/80 dark:border-slate-700/80',
                'surface' => 'from-white to-slate-50/50 dark:from-gray-900 dark:to-slate-900/30',
                'glow' => '',
                'hoverGlow' => '',
            ],
            'rare' => [
                'border' => 'border-sky-300/90 dark:border-sky-500/50',
                'surface' => 'from-white to-sky-50/60 dark:from-gray-900 dark:to-sky-950/30',
                'glow' => '',
                'hoverGlow' => '',
            ],
            'epic' => [
                'border' => 'border-violet-300/90 dark:border-violet-500/50',
                'surface' => 'from-white to-violet-50/60 dark:from-gray-900 dark:to-violet-950/30',
                'glow' => 'shadow-[0_0_30px_-14px_rgba(139,92,246,0.55)] dark:shadow-[0_0_34px_-12px_rgba(167,139,250,0.38)]',
                'hoverGlow' => 'hover:shadow-[0_0_38px_-12px_rgba(139,92,246,0.45)] dark:hover:shadow-[0_0_42px_-10px_rgba(167,139,250,0.48)]',
            ],
            'legendary' => [
                'border' => 'border-amber-300/90 dark:border-amber-400/50',
                'surface' => 'from-white to-amber-50/60 dark:from-gray-900 dark:to-amber-950/25',
                'glow' => 'shadow-[0_0_30px_-14px_rgba(245,158,11,0.55)] dark:shadow-[0_0_34px_-12px_rgba(251,191,36,0.38)]',
                'hoverGlow' => 'hover:shadow-[0_0_38px_-12px_rgba(245,158,11,0.45)] dark:hover:shadow-[0_0_42px_-10px_rgba(251,191,36,0.48)]',
            ],
        ];
    }
}
