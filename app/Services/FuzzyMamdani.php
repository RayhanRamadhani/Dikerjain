<?php

namespace App\Services;

class FuzzyMamdani
{
    /**
     * Evaluate work readiness using Mamdani fuzzy inference (3 inputs, 27 rules).
     *
     * @return array{score: float, label: string, advice: string, recommended_minutes: int}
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
        [$label, $advice, $recommendedMinutes] = self::interpretScore($score);

        return [
            'score' => $score,
            'label' => $label,
            'advice' => $advice,
            'recommended_minutes' => $recommendedMinutes,
        ];
    }

    /**
     * Build advice tailored to the quadrants of the user's actual active tasks.
     *
     * @param  list<string>  $availableQuadrants
     */
    public static function contextualAdvice(float $score, array $availableQuadrants, int $recommendedMinutes): string
    {
        $available = array_values(array_unique($availableQuadrants));

        if ($available === []) {
            return 'Saat ini tidak ada tugas aktif. Manfaatkan waktu untuk istirahat atau merencanakan tugas berikutnya.';
        }

        $pickFirst = static function (array $preferred) use ($available): ?string {
            foreach ($preferred as $quadrant) {
                if (in_array($quadrant, $available, true)) {
                    return $quadrant;
                }
            }

            return $available[0];
        };

        if ($score < 40.0) {
            $picked = $pickFirst(['Q4', 'Q3', 'Q2', 'Q1']);

            return match ($picked) {
                'Q4' => "Kerjakan tugas ringan Q4 maksimal {$recommendedMinutes} menit, atau istirahat dulu.",
                'Q3' => "Tidak ada tugas Q4. Kerjakan tugas Q3 yang paling ringan maksimal {$recommendedMinutes} menit, atau istirahat dulu.",
                default => "Tugas aktifmu ada di {$picked}. Cicil bagian paling ringan saja maksimal {$recommendedMinutes} menit, atau istirahat dulu.",
            };
        }

        if ($score < 70.0) {
            $picked = $pickFirst(['Q2', 'Q3', 'Q4', 'Q1']);

            return match ($picked) {
                'Q2', 'Q3' => "Kerjakan tugas {$picked} dalam sesi fokus sekitar {$recommendedMinutes} menit, lalu jeda sebentar.",
                'Q4' => "Tidak ada tugas Q2/Q3 saat ini. Bereskan tugas Q4 selama sekitar {$recommendedMinutes} menit.",
                default => "Semua tugas aktif ada di Q1. Cicil bertahap selama sekitar {$recommendedMinutes} menit agar tidak kewalahan.",
            };
        }

        $picked = $pickFirst(['Q1', 'Q2', 'Q3', 'Q4']);

        return match ($picked) {
            'Q1' => $score >= 85.0
                ? "Kondisi prima! Kamu bisa fokus deep work tugas Q1 selama {$recommendedMinutes} menit."
                : "Gas tugas Q1 selama sekitar {$recommendedMinutes} menit penuh sebelum jeda singkat.",
            'Q2' => "Tidak ada tugas Q1 saat ini. Manfaatkan kondisi prima ini untuk fokus tugas Q2 selama sekitar {$recommendedMinutes} menit.",
            'Q3' => "Tidak ada tugas Q1/Q2 saat ini. Selesaikan cepat tugas Q3 selama sekitar {$recommendedMinutes} menit.",
            default => "Semua tugas aktif ada di Q4. Bereskan dengan santai selama sekitar {$recommendedMinutes} menit.",
        };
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
     * Map a readiness score (0-100) to its label, advice, and recommended session duration in minutes.
     *
     * @return array{0: string, 1: string, 2: int}
     */
    private static function interpretScore(float $score): array
    {
        if ($score < 25.0) {
            return ['Perlu istirahat', 'Kerjakan tugas sangat ringan / Q4 maksimal 15 menit, atau istirahat dulu.', 15];
        }

        if ($score < 40.0) {
            return ['Perlu istirahat', 'Kerjakan tugas ringan / Q4 sekitar 25 menit, lalu rehat sejenak.', 25];
        }

        if ($score < 55.0) {
            return ['Lumayan', 'Kerjakan tugas Q2/Q3 dalam sesi pendek sekitar 30 menit.', 30];
        }

        if ($score < 70.0) {
            return ['Lumayan', 'Kerjakan tugas Q2/Q3 dengan fokus sekitar 45 menit, lalu istirahat 5–10 menit.', 45];
        }

        if ($score < 85.0) {
            return ['Siap tancap gas', 'Gas tugas Q1 selama sekitar 60 menit penuh sebelum jeda singkat.', 60];
        }

        return ['Siap tancap gas', 'Kondisi prima! Kamu bisa fokus deep work tugas Q1 selama 90 menit.', 90];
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
