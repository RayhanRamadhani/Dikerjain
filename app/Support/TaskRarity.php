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
     *     label: string,
     *     border: string,
     *     surface: string,
     *     glow: string,
     *     hoverGlow: string,
     *     badge: string,
     *     accent: string
     * }
     */
    public static function for(Task $task): array
    {
        $key = self::resolveKey($task);

        return [
            'key' => $key,
            'label' => ucfirst($key),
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
     * @return array<string, array{
     *     border: string,
     *     surface: string,
     *     glow: string,
     *     hoverGlow: string,
     *     badge: string,
     *     accent: string
     * }>
     */
    private static function styles(): array
    {
        return [
            'common' => [
                'border' => 'border-slate-300/80 dark:border-slate-700/80',
                'surface' => 'from-white to-slate-50/50 dark:from-gray-900 dark:to-slate-900/30',
                'glow' => 'shadow-[0_0_24px_-16px_rgba(100,116,139,0.55)] dark:shadow-[0_0_28px_-14px_rgba(148,163,184,0.28)]',
                'hoverGlow' => 'hover:shadow-[0_0_32px_-14px_rgba(100,116,139,0.45)] dark:hover:shadow-[0_0_36px_-12px_rgba(148,163,184,0.36)]',
                'badge' => 'bg-slate-100 text-slate-600 dark:bg-slate-700/50 dark:text-slate-300',
                'accent' => 'from-slate-400/50 via-slate-300/20 to-transparent dark:from-slate-500/40 dark:via-slate-500/10',
            ],
            'rare' => [
                'border' => 'border-sky-300/90 dark:border-sky-500/50',
                'surface' => 'from-white to-sky-50/60 dark:from-gray-900 dark:to-sky-950/30',
                'glow' => 'shadow-[0_0_28px_-14px_rgba(14,165,233,0.55)] dark:shadow-[0_0_32px_-12px_rgba(56,189,248,0.35)]',
                'hoverGlow' => 'hover:shadow-[0_0_36px_-12px_rgba(14,165,233,0.45)] dark:hover:shadow-[0_0_40px_-10px_rgba(56,189,248,0.45)]',
                'badge' => 'bg-sky-100 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300',
                'accent' => 'from-sky-400/60 via-sky-300/20 to-transparent dark:from-sky-500/50 dark:via-sky-500/10',
            ],
            'epic' => [
                'border' => 'border-violet-300/90 dark:border-violet-500/50',
                'surface' => 'from-white to-violet-50/60 dark:from-gray-900 dark:to-violet-950/30',
                'glow' => 'shadow-[0_0_30px_-14px_rgba(139,92,246,0.55)] dark:shadow-[0_0_34px_-12px_rgba(167,139,250,0.38)]',
                'hoverGlow' => 'hover:shadow-[0_0_38px_-12px_rgba(139,92,246,0.45)] dark:hover:shadow-[0_0_42px_-10px_rgba(167,139,250,0.48)]',
                'badge' => 'bg-violet-100 text-violet-700 dark:bg-violet-500/15 dark:text-violet-300',
                'accent' => 'from-violet-400/60 via-violet-300/20 to-transparent dark:from-violet-500/50 dark:via-violet-500/10',
            ],
            'legendary' => [
                'border' => 'border-amber-300/90 dark:border-amber-400/50',
                'surface' => 'from-white to-amber-50/60 dark:from-gray-900 dark:to-amber-950/25',
                'glow' => 'shadow-[0_0_30px_-14px_rgba(245,158,11,0.55)] dark:shadow-[0_0_34px_-12px_rgba(251,191,36,0.38)]',
                'hoverGlow' => 'hover:shadow-[0_0_38px_-12px_rgba(245,158,11,0.45)] dark:hover:shadow-[0_0_42px_-10px_rgba(251,191,36,0.48)]',
                'badge' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
                'accent' => 'from-amber-400/60 via-amber-300/20 to-transparent dark:from-amber-500/50 dark:via-amber-500/10',
            ],
        ];
    }
}
