<?php

namespace App\DTOs;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;

class AiRequestDto
{
    public function __construct(
        public readonly Conversation $conversation,
        public readonly User $user,
        public readonly array $historyMessages,
        public readonly Message $currentMessage
    ) {}

    /**
     * Create DTO from conversation and message
     */
    public static function fromConversationAndMessage(Conversation $conversation, Message $currentMessage): self
    {
        $user = $conversation->participants()
            ->whereHasMorph('sender', [User::class])
            ->first()
            ->sender;

        // Get last 10 messages with state limited to last 4
        $totalLimit = config('ai.messages.total_limit', 10);
        
        $historyMessages = $conversation->messages()
            ->with(['state' => function($query) {
                $query->limit(4);
            }])
            ->where('id', '!=', $currentMessage->id)
            ->orderByDesc('created_at')
            ->limit($totalLimit)
            ->get()
            ->reverse()
            ->map(fn($message) => HistoryMessageDto::fromMessage($message))
            ->toArray();

        return new self(
            conversation: $conversation,
            user: $user,
            historyMessages: $historyMessages,
            currentMessage: $currentMessage
        );
    }

    /**
     * Get the latest state from conversation as separate query
     */
    private function getLatestState(): ?array
    {
        $latestState = \App\Models\MessageState::whereHas('message', function($query) {
            $query->where('conversation_id', $this->conversation->id);
        })
        ->orderByDesc('created_at')
        ->first();

        return $latestState?->json;
    }

    /**
     * Get payload for AI request
     */
    public function payload(): array
    {
        return [
            'conversation_id' => $this->conversation->id,
            'user_info' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
            ],
            'topic' => [
                'type' => $this->conversation->topic_type,
                'id' => $this->conversation->topic_id,
            ],
            'history' => array_map(fn($msg) => $msg->toArray(), $this->historyMessages),
            'current_message' => [
                'text' => $this->currentMessage->text,
                'voice_record_text' => $this->currentMessage->voice_record_text,
                'location' => $this->currentMessage->location?->only(['lat', 'lon', 'address','created_at']),
                'timestamp' => $this->currentMessage->created_at,
            ],
            'last_state' => $this->getLatestState(),
        ];
    }
}
