<?php

namespace Tests\Unit;

use App\Services\FuzzyMamdani;
use PHPUnit\Framework\TestCase;

class FuzzyMamdaniTest extends TestCase
{
    public function test_returns_high_readiness_when_energy_is_high_and_stress_and_workload_are_low(): void
    {
        $result = FuzzyMamdani::evaluate(energy: 9, stress: 1, workload: 1);

        $this->assertArrayHasKey('score', $result);
        $this->assertArrayHasKey('label', $result);
        $this->assertArrayHasKey('advice', $result);
        $this->assertArrayHasKey('recommended_minutes', $result);
        $this->assertGreaterThanOrEqual(70.0, $result['score']);
        $this->assertLessThanOrEqual(100.0, $result['score']);
        $this->assertSame('Siap tancap gas', $result['label']);
        $this->assertGreaterThanOrEqual(60, $result['recommended_minutes']);
    }

    public function test_returns_low_readiness_when_energy_is_low_and_stress_and_workload_are_high(): void
    {
        $result = FuzzyMamdani::evaluate(energy: 1, stress: 9, workload: 9);

        $this->assertGreaterThanOrEqual(0.0, $result['score']);
        $this->assertLessThan(40.0, $result['score']);
        $this->assertSame('Perlu istirahat', $result['label']);
        $this->assertLessThanOrEqual(25, $result['recommended_minutes']);
    }

    public function test_returns_medium_readiness_for_balanced_inputs(): void
    {
        $result = FuzzyMamdani::evaluate(energy: 5, stress: 5, workload: 5);

        $this->assertGreaterThanOrEqual(40.0, $result['score']);
        $this->assertLessThan(70.0, $result['score']);
        $this->assertSame('Lumayan', $result['label']);
        $this->assertContains($result['recommended_minutes'], [30, 45]);
    }

    public function test_clamps_out_of_range_inputs(): void
    {
        $low = FuzzyMamdani::evaluate(energy: -5, stress: 20, workload: 99);
        $high = FuzzyMamdani::evaluate(energy: 25, stress: -10, workload: -3);

        $this->assertSame('Perlu istirahat', $low['label']);
        $this->assertSame('Siap tancap gas', $high['label']);
    }

    public function test_contextual_advice_matches_available_quadrants(): void
    {
        $highOnlyQ2 = FuzzyMamdani::contextualAdvice(82.0, ['Q2'], 60);
        $this->assertStringContainsString('Q2', $highOnlyQ2);
        $this->assertStringContainsString('60 menit', $highOnlyQ2);

        $lowOnlyQ1 = FuzzyMamdani::contextualAdvice(30.0, ['Q1'], 25);
        $this->assertStringContainsString('Q1', $lowOnlyQ1);
        $this->assertStringContainsString('25 menit', $lowOnlyQ1);

        $empty = FuzzyMamdani::contextualAdvice(85.0, [], 90);
        $this->assertStringContainsString('tidak ada tugas aktif', $empty);
    }
}
