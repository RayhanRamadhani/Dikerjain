<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(['todo', 'todo', 'doing', 'done']);

        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->optional()->paragraph(),
            'deadline' => fake()->boolean(70)
                ? fake()->dateTimeBetween('-5 days', '+21 days')
                : null,
            'is_important' => fake()->boolean(),
            'is_urgent' => fake()->boolean(),
            'status' => $status,
            'completed_at' => $status === 'done' ? fake()->dateTimeBetween('-7 days', 'now') : null,
        ];
    }

    /**
     * Indicate that the task is not finished yet.
     */
    public function todo(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'todo',
            'completed_at' => null,
        ]);
    }

    /**
     * Indicate that the task is finished.
     */
    public function done(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'done',
            'completed_at' => now(),
        ]);
    }
}
