<?php

namespace App\Models;

use Database\Factories\SubtaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['task_id', 'title', 'is_important', 'is_urgent', 'is_done'])]
class Subtask extends Model
{
    /** @use HasFactory<SubtaskFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_important' => 'boolean',
            'is_urgent' => 'boolean',
            'is_done' => 'boolean',
        ];
    }

    /**
     * Get the subtask's Eisenhower quadrant.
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
     * Order subtasks by their Eisenhower quadrant.
     */
    public function scopeOrderByQuadrant(Builder $query): Builder
    {
        return $query
            ->orderByRaw(
                'CASE
                    WHEN is_important = 1 AND is_urgent = 1 THEN 1
                    WHEN is_important = 1 THEN 2
                    WHEN is_urgent = 1 THEN 3
                    ELSE 4
                END',
            )
            ->orderBy('id');
    }

    /**
     * @return BelongsTo<Task, $this>
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}
