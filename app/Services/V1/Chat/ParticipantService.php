<?php

namespace App\Services\V1\Chat;

use App\Models\Conversation;
use App\Models\User;

class ParticipantService
{
    public function createOrFirstParticipant(Conversation $conversation, User $sender)
    {
        return $conversation->participants()->firstOrCreate([
            'sender_id' => $sender->id,
            'sender_type' => get_class($sender),
        ]);
    }
     public function deleteParticipant(Conversation $conversation, User $sender)
    {
        return $conversation->participants()
            ->where('sender_id', $sender->id)
            ->where('sender_type', get_class($sender))
            ->delete();
    }
}
