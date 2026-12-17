<?php

namespace Database\Factories;

use App\Models\AiConversation;
use App\Models\AiMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AiMessage>
 */
class AiMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ai_conversation_id' => AiConversation::factory(),
            'role' => 'user',
            'content' => fake()->sentence(),
            'plan' => null,
            'added_at' => null,
            'dismissed_at' => null,
        ];
    }

    /**
     * Indicate that the message was written by the assistant with a plan.
     *
     * @param  array<string, mixed>  $plan
     */
    public function assistantPlan(array $plan): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => 'assistant',
            'content' => $plan['summary'] ?? fake()->sentence(),
            'plan' => $plan,
        ]);
    }
}
