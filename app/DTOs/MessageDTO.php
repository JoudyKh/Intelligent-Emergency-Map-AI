<?php

namespace App\DTOs;

use App\Models\Message;
use App\Models\MessageState;

class MessageDTO
{
    public function __construct(
        public readonly string $text,
        public readonly ?array $state = null,
        public readonly ?string $emergencyType = null,
        public readonly ?string $emergencySubtype = null,
        public readonly ?float $severity = null,
        public readonly ?string $missingInfo = null,
        public readonly ?string $safetyTips = null,
        public readonly ?string $report = null,
        public readonly ?string $status = null,  // Add this
        public readonly ?string $priority = null // Add this
    ) {
    }

    /**
     * Create DTO from AI response
     */
    public static function fromAiResponse(array $response): self
    {
        return new self(
            text: $response['message'] ?? $response['text'] ?? 'No response received',
            state: $response['state'] ?? null,
            emergencyType: $response['state']['emergency_type'] ?? null,
            emergencySubtype: $response['state']['emergency_subtype'] ?? null,
            severity: $response['state']['severity'] ?? null,
            missingInfo: $response['state']['missing_info'] ?? null,
            report: $response['state']['report'] ?? null,
            status: $response['state']['status'] ?? null,     // Add this
            priority: $response['state']['priority'] ?? null
        );
    }

    /**
     * Create DTO from existing message
     */
    public static function fromMessage(Message $message): self
    {
        $state = $message->state;

        return new self(
            text: $message->text,
            state: $state?->json,
            emergencyType: $state?->emergency_type,
            emergencySubtype: $state?->emergency_sub_type,
            severity: $state?->severity,
            missingInfo: $state?->missing_info,
            report: $state?->report,
            status: $state?->status,      // Add this
            priority: $state?->priority
        );
    }

    /**
     * Convert DTO to array for storage
     */
    public function toArray(): array
    {
        return [
            'text' => $this->text,
            'state' => $this->state,
            'emergency_type' => $this->emergencyType,
            'emergency_sub_type' => $this->emergencySubtype,
            'severity' => $this->severity,
            'missing_info' => $this->missingInfo,
            'report' => $this->report,
            'status' => $this->status,     // Add this
            'priority' => $this->priority,
        ];
    }

    /**
     * Check if DTO has state information
     */
    public function hasState(): bool
    {
        return !empty($this->state) ||
            !empty($this->emergencyType) ||
            !empty($this->emergencySubtype) ||
            !empty($this->severity) ||
            !empty($this->missingInfo) ||
            !empty($this->safetyTips) ||
            !empty($this->report) ||
            !empty($this->status) ||     // Add this
            !empty($this->priority);
        ;
    }

    /**
     * Get state summary for logging
     */
    public function getStateSummary(): array
    {
        return [
            'has_state' => $this->hasState(),
            'emergency_type' => $this->emergencyType,
            'emergency_subtype' => $this->emergencySubtype,
            'severity' => $this->severity,
            'has_missing_info' => !empty($this->missingInfo),
            'has_report' => !empty($this->report),
            'status' => $this->status,      // Add this
            'priority' => $this->priority,
        ];
    }
}
