<?php

namespace App\DTOs;

use App\Models\Message;

class HistoryMessageDto
{
    public function __construct(
        public readonly ?string $text,
        public readonly ?string $voiceRecordText,
        public readonly ?array $state
    ) {}

    /**
     * Create DTO from existing message
     */
    public static function fromMessage(Message $message): self
    {
        return new self(
            text: $message->text ?? null,
            voiceRecordText: $message->voice_record_text ?? null,
            state: $message->state?->json ?? null
        );
    }

    /**
     * Convert DTO to array
     */
    public function toArray(): array
    {
        return [
            'text' => $this->text,
            'voice_record_text' => $this->voiceRecordText,
            'state' => $this->state
        ];
    }
}
