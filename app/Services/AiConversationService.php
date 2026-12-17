<?php

namespace App\Services;

use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Models\User;

class AiConversationService
{
    /**
     * Get the conversation selected for this session, or the latest relevant one.
     */
    public function activeConversation(User $user, int|string|null $sessionConversationId): ?AiConversation
    {
        if (is_numeric($sessionConversationId)) {
            $conversation = $user->aiConversations()->find((int) $sessionConversationId);

            if ($conversation !== null) {
                return $conversation;
            }
        }

        return $user->aiConversations()
            ->has('messages')
            ->latest('updated_at')
            ->latest('id')
            ->first()
            ?? $user->aiConversations()
                ->latest('updated_at')
                ->latest('id')
                ->first();
    }

    /**
     * Get the most recent assistant message that contains a plan.
     */
    public function latestPlanMessage(AiConversation $conversation): ?AiMessage
    {
        return $conversation->messages()
            ->reorder()
            ->whereNotNull('plan')
            ->latest('id')
            ->first();
    }

    /**
     * Get the current plan if it has not been added or dismissed.
     *
     * @return array{summary: string, tasks: list<array<string, mixed>>}|null
     */
    public function activePlan(AiConversation $conversation): ?array
    {
        $message = $this->latestPlanMessage($conversation);

        if ($message === null || $message->added_at !== null || $message->dismissed_at !== null) {
            return null;
        }

        $plan = $message->plan;

        if (! is_array($plan) || ! is_array($plan['tasks'] ?? null)) {
            return null;
        }

        $tasks = array_values(array_filter($plan['tasks'], 'is_array'));

        if ($tasks === []) {
            return null;
        }

        $plan['tasks'] = $tasks;

        return $plan;
    }
}
