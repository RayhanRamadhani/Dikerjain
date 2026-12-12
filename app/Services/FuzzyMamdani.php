<?php

namespace App\Services;

class FuzzyMamdani
{
    /**
     * Evaluate work readiness using Mamdani fuzzy inference (3 inputs, 27 rules).
     *
     * @return array{score: float, label: string, advice: string}
     */
    public static function evaluate(float $energy, float $stress, float $workload): array
    {
        $energy = self::clamp($energy, 0.0, 10.0);
        $stress = self::clamp($stress, 0.0, 10.0);
        $workload = self::clamp($workload, 0.0, 10.0);

        $energySet = self::fuzzifyInput($energy);
        $stressSet = self::fuzzifyInput($stress);
        $workloadSet = self::fuzzifyInput($workload);

        $aggregated = [
            'low' => 0.0,
            'medium' => 0.0,
            'high' => 0.0,
        ];

        foreach (self::rules() as $workloadLevel => $energyTable) {
            foreach ($energyTable as $energyLevel => $stressTable) {
                foreach ($stressTable as $stressLevel => $outputLevel) {
                    $strength = min(
                        $workloadSet[$workloadLevel],
                        $energySet[$energyLevel],
                        $stressSet[$stressLevel],
                    );

                    if ($strength > $aggregated[$outputLevel]) {
                        $aggregated[$outputLevel] = $strength;
                    }
                }
            }
        }

        $score = round(self::defuzzifyCentroid($aggregated), 2);
        [$label, $advice] = self::interpretScore($score);

        return [
            'score' => $score,
            'label' => $label,
            'advice' => $advice,
        ];
    }

    /**
     * Fuzzify a 0-10 input value into low, medium, and high memberships.
     *
     * @return array{low: float, medium: float, high: float}
     */
    private static function fuzzifyInput(float $value): array
    {
        return [
            'low' => self::trapezoid($value, 0.0, 0.0, 2.0, 5.0),
            'medium' => self::triangle($value, 2.0, 5.0, 8.0),
            'high' => self::trapezoid($value, 5.0, 8.0, 10.0, 10.0),
        ];
    }

    /**
     * Return the 27-rule Mamdani rule base keyed by [workload][energy][stress].
     *
     * @return array<string, array<string, array<string, string>>>
     */
    private static function rules(): array
    {
        return [
            'low' => [
                'low' => ['low' => 'medium', 'medium' => 'medium', 'high' => 'low'],
                'medium' => ['low' => 'high', 'medium' => 'high', 'high' => 'medium'],
                'high' => ['low' => 'high', 'medium' => 'high', 'high' => 'high'],
            ],
            'medium' => [
                'low' => ['low' => 'medium', 'medium' => 'low', 'high' => 'low'],
                'medium' => ['low' => 'high', 'medium' => 'medium', 'high' => 'low'],
                'high' => ['low' => 'high', 'medium' => 'high', 'high' => 'medium'],
            ],
            'high' => [
                'low' => ['low' => 'low', 'medium' => 'low', 'high' => 'low'],
                'medium' => ['low' => 'medium', 'medium' => 'low', 'high' => 'low'],
                'high' => ['low' => 'high', 'medium' => 'medium', 'high' => 'low'],
            ],
        ];
    }

    /**
     * Defuzzify aggregated output memberships using centroid sampling (0-100, step 1).
     *
     * @param  array{low: float, medium: float, high: float}  $aggregated
     */
    private static function defuzzifyCentroid(array $aggregated): float
    {
        $numerator = 0.0;
        $denominator = 0.0;

        for ($z = 0; $z <= 100; $z++) {
            $point = (float) $z;

            $membership = max(
                min($aggregated['low'], self::trapezoid($point, 0.0, 0.0, 20.0, 45.0)),
                min($aggregated['medium'], self::triangle($point, 25.0, 50.0, 75.0)),
                min($aggregated['high'], self::trapezoid($point, 55.0, 80.0, 100.0, 100.0)),
            );

            $numerator += $point * $membership;
            $denominator += $membership;
        }

        if ($denominator <= 0.0) {
            return 0.0;
        }

        return $numerator / $denominator;
    }

    /**
     * Map a readiness score (0-100) to its human-readable label and advice.
     *
     * @return array{0: string, 1: string}
     */
    private static function interpretScore(float $score): array
    {
        if ($score < 40.0) {
            return ['Perlu istirahat', 'Kerjakan tugas ringan / Q4 saja, atau rehat dulu'];
        }

        if ($score < 70.0) {
            return ['Lumayan', 'Kerjakan tugas Q2/Q3, sesi pendek'];
        }

        return ['Siap tancap gas', 'Gas tugas Q1 yang berat'];
    }

    private static function triangle(float $x, float $a, float $b, float $c): float
    {
        if ($x <= $a || $x >= $c) {
            return 0.0;
        }

        if ($x <= $b) {
            return ($x - $a) / ($b - $a);
        }

        return ($c - $x) / ($c - $b);
    }

    private static function trapezoid(float $x, float $a, float $b, float $c, float $d): float
    {
        if ($x < $a || $x > $d) {
            return 0.0;
        }

        if ($x >= $b && $x <= $c) {
            return 1.0;
        }

        if ($x < $b) {
            return $b === $a ? 1.0 : ($x - $a) / ($b - $a);
        }

        return $d === $c ? 1.0 : ($d - $x) / ($d - $c);
    }

    private static function clamp(float $value, float $min, float $max): float
    {
        return max($min, min($max, $value));
    }
}
