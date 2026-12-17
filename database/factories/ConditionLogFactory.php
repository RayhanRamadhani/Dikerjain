<?php

namespace Database\Factories;

use App\Models\ConditionLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ConditionLog>
 */
class ConditionLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $score = fake()->randomFloat(2, 0, 100);

        return [
            'user_id' => User::factory(),
            'energy' => fake()->numberBetween(1, 10),
            'stress' => fake()->numberBetween(1, 10),
            'workload' => fake()->randomFloat(1, 0, 10),
            'score' => $score,
            'label' => match (true) {
                $score < 40 => 'Perlu istirahat',
                $score < 70 => 'Lumayan',
                default => 'Siap tancap gas',
            },
        ];
    }
}
