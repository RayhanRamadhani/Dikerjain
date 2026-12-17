<?php

namespace Tests\Unit;

use App\Models\Subtask;
use App\Models\Task;
use Tests\TestCase;

class QuadrantAccessorTest extends TestCase
{
    public function test_task_quadrant_accessor(): void
    {
        $this->assertSame('Q1', $this->task(true, true)->quadrant);
        $this->assertSame('Q2', $this->task(true, false)->quadrant);
        $this->assertSame('Q3', $this->task(false, true)->quadrant);
        $this->assertSame('Q4', $this->task(false, false)->quadrant);
    }

    public function test_subtask_quadrant_accessor(): void
    {
        $this->assertSame('Q1', $this->subtask(true, true)->quadrant);
        $this->assertSame('Q2', $this->subtask(true, false)->quadrant);
        $this->assertSame('Q3', $this->subtask(false, true)->quadrant);
        $this->assertSame('Q4', $this->subtask(false, false)->quadrant);
    }

    private function task(bool $important, bool $urgent): Task
    {
        return new Task([
            'is_important' => $important,
            'is_urgent' => $urgent,
        ]);
    }

    private function subtask(bool $important, bool $urgent): Subtask
    {
        return new Subtask([
            'is_important' => $important,
            'is_urgent' => $urgent,
        ]);
    }
}
