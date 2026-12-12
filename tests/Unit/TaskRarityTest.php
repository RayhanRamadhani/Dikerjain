<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Support\TaskRarity;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class TaskRarityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-12-12 12:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_completed_tasks_are_always_common(): void
    {
        $task = $this->task(
            important: true,
            urgent: true,
            deadline: now()->addDay()->toDateTimeString(),
            status: 'done',
        );

        $this->assertSame('common', TaskRarity::for($task)['key']);
    }

    public function test_task_rarity_follows_priority_and_deadline(): void
    {
        $this->assertSame('common', TaskRarity::for($this->task(false, false, null))['key']);
        $this->assertSame('common', TaskRarity::for($this->task(false, false, now()->addDays(10)->toDateTimeString()))['key']);
        $this->assertSame('rare', TaskRarity::for($this->task(false, false, now()->addDays(5)->toDateTimeString()))['key']);
        $this->assertSame('rare', TaskRarity::for($this->task(true, false, null))['key']);
        $this->assertSame('epic', TaskRarity::for($this->task(true, false, now()->addDays(2)->toDateTimeString()))['key']);
        $this->assertSame('epic', TaskRarity::for($this->task(true, true, null))['key']);
        $this->assertSame('legendary', TaskRarity::for($this->task(true, true, now()->addDays(2)->toDateTimeString()))['key']);
        $this->assertSame('legendary', TaskRarity::for($this->task(true, true, now()->subDay()->toDateTimeString()))['key']);
    }

    public function test_rarity_palette_avoids_red_and_rose_colors(): void
    {
        $tiers = [
            TaskRarity::for($this->task(false, false, null)),
            TaskRarity::for($this->task(true, false, null)),
            TaskRarity::for($this->task(true, true, null)),
            TaskRarity::for($this->task(true, true, now()->addDays(2)->toDateTimeString())),
        ];

        foreach ($tiers as $rarity) {
            $classes = implode(' ', Arr::except($rarity, ['key']));

            $this->assertStringNotContainsString('red-', $classes);
            $this->assertStringNotContainsString('rose-', $classes);
        }
    }

    public function test_only_epic_and_legendary_tasks_have_a_glow(): void
    {
        $common = TaskRarity::for($this->task(false, false, null));
        $rare = TaskRarity::for($this->task(true, false, null));
        $epic = TaskRarity::for($this->task(true, true, null));
        $legendary = TaskRarity::for($this->task(true, true, now()->addDay()->toDateTimeString()));

        $this->assertSame('', $common['glow']);
        $this->assertSame('', $rare['glow']);
        $this->assertNotSame('', $epic['glow']);
        $this->assertNotSame('', $legendary['glow']);
    }

    private function task(bool $important, bool $urgent, ?string $deadline, string $status = 'todo'): Task
    {
        return new Task([
            'is_important' => $important,
            'is_urgent' => $urgent,
            'deadline' => $deadline,
            'status' => $status,
        ]);
    }
}
