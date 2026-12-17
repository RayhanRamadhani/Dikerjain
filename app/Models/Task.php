<?php

namespace App\Models;

use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'title', 'description', 'start_date', 'deadline', 'is_important', 'is_urgent', 'status', 'completed_at'])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    /**
     * The statuses a task can have.
     *
     * @var list<string>
     */
    public const STATUSES = ['todo', 'doing', 'done'];

    /**
     * The Eisenhower quadrants a task can belong to.
     *
     * @var list<string>
     */
    public const QUADRANTS = ['Q1', 'Q2', 'Q3', 'Q4'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'deadline' => 'datetime',
            'is_important' => 'boolean',
            'is_urgent' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Get the task's Eisenhower quadrant.
     */
    protected function quadrant(): Attribute
    {
        return Attribute::get(fn (): string => match (true) {
            $this->is_important && $this->is_urgent => 'Q1',
            $this->is_important => 'Q2',
            $this->is_urgent => 'Q3',
            default => 'Q4',
        });
    }

    /**
     * Order tasks by their Eisenhower quadrant.
     */
    public function scopeOrderByQuadrant(Builder $query): Builder
    {
        return $query->orderByRaw(
            'CASE
                WHEN is_important = 1 AND is_urgent = 1 THEN 1
                WHEN is_important = 1 THEN 2
                WHEN is_urgent = 1 THEN 3
                ELSE 4
            END',
        );
    }

    /**
     * Filter tasks by their Eisenhower quadrant.
     */
    public function scopeInQuadrant(Builder $query, string $quadrant): Builder
    {
        return match ($quadrant) {
            'Q1' => $query->where('is_important', true)->where('is_urgent', true),
            'Q2' => $query->where('is_important', true)->where('is_urgent', false),
            'Q3' => $query->where('is_important', false)->where('is_urgent', true),
            'Q4' => $query->where('is_important', false)->where('is_urgent', false),
        };
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Subtask, $this>
     */
    public function subtasks(): HasMany
    {
        return $this->hasMany(Subtask::class)->orderByQuadrant();
    }

    /**
     * @return HasMany<TimeLog, $this>
     */
    public function timeLogs(): HasMany
    {
        return $this->hasMany(TimeLog::class);
    }

    /**
     * Return total completed stopwatch duration in seconds for this task.
     */
    public function totalSeconds(): int
    {
        return (int) $this->timeLogs()->sum('duration_seconds');
    }
}
