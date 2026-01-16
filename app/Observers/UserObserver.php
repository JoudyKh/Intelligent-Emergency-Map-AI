<?php

namespace App\Observers;

use App\Models\Phone;
use App\Models\User;
use Illuminate\Support\Facades\Event;
use App\Models\Participant;
class UserObserver
{
    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
            // Get IDs before deletion
        $user->phones()->get()->each(function (Phone $phone) {
                event('eloquent.deleting: ' . Phone::class, $phone);
        });

        Participant::where([
            'sender_id' => $user->id,
            'sender_type' => User::class,
        ])
            ->get()
            ->each(function($p){
                $p->delete();
            });

        $user->phones()->delete();
    }
}
