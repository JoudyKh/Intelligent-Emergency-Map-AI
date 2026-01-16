<?php

namespace App\Listeners;

use App\Events\MessageCreatedEvent;
use App\Models\Message;
use App\Models\User;
use App\Notifications\MessageCreated\MessageCreatedDatabaseNotification;
use App\Notifications\MessageCreated\MessageCreatedFirebaseNotification;
use App\Enums\RoleEnum;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class MessageCreatedListener implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     */
    public function handle(MessageCreatedEvent $event): void
    {
        $message = $event->message;
        $message->load(['conversation.participants.sender', 'sender.sender']);

        // Log the message creation first
        Log::info('Message created - starting notification process', [
            'message_id' => $message->id,
            'conversation_id' => $message->conversation_id,
            'sender_id' => $message->sender->sender->id ?? null,
            'sender_name' => $message->sender->sender->name ?? null,
            'timestamp' => now()->toISOString(),
        ]);

        // Send notifications to all participants except AI
        $this->sendNotificationsToParticipants($message);
    }

    /**
     * Send notifications to all participants except AI and the authenticated user
     */
    private function sendNotificationsToParticipants(Message $message): void
    {
        $conversation = $message->conversation;
        $messageSender = $message->sender->sender;
        
        // Get all participants except AI
        $participants = $conversation->participants()
            ->with('sender')
            ->whereHas('sender', function ($query) {
                $query->whereHas('roles', function ($roleQuery) {
                    $roleQuery->where('name', '!=', RoleEnum::AI_AGENT->value);
                });
            })
            ->get();

        // Filter out the message sender (authenticated user)
        $participants = $participants->filter(function ($participant) use ($messageSender) {
            return $participant->sender->id !== $messageSender->id;
        });

        Log::info('Participants found for message notifications (excluding sender)', [
            'message_id' => $message->id,
            'conversation_id' => $conversation->id,
            'message_sender_id' => $messageSender->id,
            'message_sender_name' => $messageSender->name,
            'participants_count' => $participants->count(),
            'participants' => $participants->map(function ($participant) {
                return [
                    'id' => $participant->sender->id,
                    'name' => $participant->sender->name,
                    'roles' => $participant->sender->roles->pluck('name')->toArray(),
                ];
            })->toArray(),
        ]);

        // Send notifications to each participant (excluding the sender)
        foreach ($participants as $participant) {
            $this->sendNotificationToParticipant($participant, $message);
        }
    }

    /**
     * Send notification to a single participant
     */
    private function sendNotificationToParticipant($participant, Message $message): void
    {
        try {
            $user = $participant->sender;
            $messageSender = $message->sender->sender;
            $conversation = $message->conversation;

            // Log before sending notification
            Log::info('Sending message notification to participant (excluding sender)', [
                'recipient_user_id' => $user->id,
                'recipient_user_name' => $user->name,
                'message_id' => $message->id,
                'message_sender_id' => $messageSender->id,
                'message_sender_name' => $messageSender->name,
                'conversation_id' => $conversation->id,
                'message_text' => substr($message->text ?? '', 0, 100) . (strlen($message->text ?? '') > 100 ? '...' : ''),
                'timestamp' => now()->toISOString(),
            ]);

            // Send Firebase notification first
            $user->notify(new MessageCreatedFirebaseNotification($message));

            // Send database notification
            $user->notify(new MessageCreatedDatabaseNotification($message));

            // Log successful notification
            Log::info('Message notification sent successfully to recipient', [
                'recipient_user_id' => $user->id,
                'recipient_user_name' => $user->name,
                'message_id' => $message->id,
                'message_sender_id' => $messageSender->id,
                'notification_type' => 'firebase_and_database',
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send message notification to participant', [
                'recipient_user_id' => $user->id ?? null,
                'recipient_user_name' => $user->name ?? null,
                'message_id' => $message->id,
                'message_sender_id' => $messageSender->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
}
