<?php

namespace App\Services\V1\Chat;

use App\Models\Conversation;
use App\Models\Report;
use App\Models\User;
use App\Services\V1\Report\ReportService;

class ConversationService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private ReportService $reportService)
    {
    }

    public function getConversations(User $user)
    {
        $conversations = Conversation::with(['topic' => function($topic){
            $topic->withLatestState()->with('initiator','latestStatus');
        },'participants.sender','messages'])
        ->whereHas('participants',function($query) use ($user){
            $query->where('sender_id',$user->id)
            ->where('sender_type',User::class);
        })->orderByDesc('created_at');

        return $conversations->paginate(20);
    }
    public function createOrFirst(int|string $conversation , $user)
    {
        if($conversation === Conversation::CREATE_KEY_NEW && $user){
            $newConversation = Conversation::create([
                'topic_id' => $this->reportService->create($user)->id,
                'topic_type' => Report::class,
            ]);

            $newConversation->loadMissing('topic');

            return $newConversation;
        }

        return Conversation::with(['topic'])->where([
            'id' => $conversation,
        ])->first();
    }
}
