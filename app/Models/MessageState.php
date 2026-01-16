<?php

namespace App\Models;

use App\DTOs\MessageDTO;
use Illuminate\Database\Eloquent\Model;

class MessageState extends Model
{
    protected $fillable = [
        'message_id',
        'json',
        'emergency_type',
        'emergency_sub_type',
        'missing_info',
        'report',
        'severity',
        'status',
        'priority',
        'assigned',
    ];

    protected $casts = [
        'json' => 'array',
        'report' => 'array',
    ];

    public function message()
    {
        return $this->belongsTo(Message::class);
    }

    public function report()
    {
        return $this->hasOneThrough(Report::class, Message::class, 'id', 'id', 'message_id', 'conversation_id')
            ->through('message.conversation');
    }


    /**
     * Create MessageState from DTO
     */
    public static function fromDTO(MessageDTO $dto, int $messageId): self
    {
        return self::create([
            'message_id' => $messageId,
            'json' => $dto->state,
            'emergency_type' => $dto->emergencyType,
            'emergency_sub_type' => $dto->emergencySubtype,
            'missing_info' => $dto->missingInfo,
            'report' => $dto->report,
            'severity' => $dto->severity,
            'status' => $dto->status,      // Ensure this is set
            'priority' => $dto->priority,
        ]);
    }

    /**
     * Update MessageState from DTO
     */
    public function updateFromDTO(MessageDTO $dto): bool
    {
        return $this->update([
            'json' => $dto->state,
            'emergency_type' => $dto->emergencyType,
            'emergency_sub_type' => $dto->emergencySubtype,
            'missing_info' => $dto->missingInfo,
            'report' => $dto->report,
            'severity' => $dto->severity,
        ]);
    }

    /**
     * Convert to DTO
     */
    public function toDTO(): MessageDTO
    {
        return new MessageDTO(
            text: $this->message->text ?? '',
            state: $this->json,
            emergencyType: $this->emergency_type,
            emergencySubtype: $this->emergency_sub_type,
            severity: $this->severity,
            missingInfo: $this->missing_info,
            report: $this->report
        );
    }

    /**
     * Check if state has emergency information
     */
    public function hasEmergency(): bool
    {
        return !empty($this->emergency_type) || !empty($this->emergency_sub_type);
    }

    /**
     * Check if state has missing information
     */
    public function hasMissingInfo(): bool
    {
        return !empty($this->missing_info);
    }

    /**
     * Check if state has report
     */
    public function hasReport(): bool
    {
        return !empty($this->report);
    }
}
