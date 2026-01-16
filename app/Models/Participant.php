<?php

namespace App\Models;

use App\Traits\TimestampsFormatTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Participant extends Model
{
    use HasFactory,TimestampsFormatTrait;

    protected $fillable = [
        'sender_id',
        'sender_type',
        'conversation_id',
    ];

    public function sender(): MorphTo
    {
        return $this->morphTo();
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function messageParticipants(): HasMany
    {
        return $this->hasMany(MessageParticipant::class);
    }
}
