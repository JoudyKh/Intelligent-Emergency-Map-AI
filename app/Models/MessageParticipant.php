<?php

namespace App\Models;

use App\Traits\TimestampsFormatTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageParticipant extends Model
{
    use HasFactory,TimestampsFormatTrait;

    protected $fillable = [
        'message_id',
        'participant_id',
        'read_at',
    ];

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }
}
