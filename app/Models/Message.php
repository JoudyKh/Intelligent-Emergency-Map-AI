<?php

namespace App\Models;

use App\DTOs\MessageDTO;
use App\Traits\TimestampsFormatTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Message extends Model implements HasMedia
{
    use HasFactory, TimestampsFormatTrait, InteractsWithMedia;

    protected $fillable = [
        'text',
        'voice_record_text',
        'sender_id',
        'conversation_id',
    ];

    public function state():HasOne
    {
        return $this->hasOne(MessageState::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(Participant::class, 'sender_id');
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function messageParticipants(): HasMany
    {
        return $this->hasMany(MessageParticipant::class);
    }

    public function location(): MorphOne
    {
        return $this->morphOne(Location::class, 'model');
    }

    /**
     * Create MessageState from DTO
     */
    public function createStateFromDTO(MessageDTO $dto): MessageState
    {
        return MessageState::fromDTO($dto, $this->id);
    }

    /**
     * Update MessageState from DTO
     */
    public function updateStateFromDTO(MessageDTO $dto): bool
    {
        if ($this->state) {
            return $this->state->updateFromDTO($dto);
        }
        
        return false;
    }

    /**
     * Get or create MessageState from DTO
     */
    public function getOrCreateStateFromDTO(MessageDTO $dto): MessageState
    {
        if ($this->state) {
            $this->state->updateFromDTO($dto);
            return $this->state;
        }

        return $this->createStateFromDTO($dto);
    }

    /**
     * Register media collections
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('voice_record')->singleFile();
    }

    /**
     * Convert message to DTO
     */
    public function toDTO(): MessageDTO
    {
        return MessageDTO::fromMessage($this);
    }

    /**
     * Check if message has state
     */
    public function hasState(): bool
    {
        return $this->state !== null;
    }

    /**
     * Check if message has emergency information
     */
    public function hasEmergency(): bool
    {
        return $this->state?->hasEmergency() ?? false;
    }

    /**
     * Check if message has missing information
     */
    public function hasMissingInfo(): bool
    {
        return $this->state?->hasMissingInfo() ?? false;
    }

    /**
     * Check if message has report
     */
    public function hasReport(): bool
    {
        return $this->state?->hasReport() ?? false;
    }
}
