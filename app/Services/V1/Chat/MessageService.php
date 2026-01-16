<?php

namespace App\Services\V1\Chat;

use App\Enums\RoleEnum;
use App\Events\MessageCreatedEvent;
use App\Jobs\GenerateAiResponseJob;
use App\Jobs\TranscribeVoiceMessageJob;
use App\Models\Message;
use App\Models\Conversation;
use App\Models\User;
use App\DTOs\AiResponseDTO;
use App\Models\Participant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MessageService
{
    public function __construct(
        private ConversationService $conversationService,
        private ParticipantService $participantService
    )
    {
    }

    public function createOrFirstParticipantIfAllowed(Conversation $conversation, User $user): Participant|null
    {
        if($user->hasRole(RoleEnum::COORDINATOR->value)){
            return DB::transaction(function () use ($conversation, $user) {
                return $conversation->participants()->firstOrCreate([
                    'sender_id' => $user->id,
                    'sender_type' => get_class($user),
                ]);
            });
        }

        return null;
    }

    public function createAiMessage(Conversation $conversation, AiResponseDTO $aiResponseDto, Participant $aiParticipant): Message
    {
        // Create AI message
        return DB::transaction(function () use ($conversation, $aiResponseDto, $aiParticipant) {
            $aiMessage = $conversation->messages()->create([
                'text' => $aiResponseDto->message,
                'sender_id' => $aiParticipant->id,
            ]);

            return $aiMessage;
        });
    }

    public function getMessages(Conversation $conversation)
    {
        $messages = Message::with([
            'sender' => function($participant){
                $participant->with([
                    'sender' => function($user){
                        $user->with('media','roles');
                    }
                ]); 
            }, 'state','media'])
            ->where('conversation_id',$conversation->id)
            ->orderByDesc('id')
            ->paginate(30);

        return $messages;
    }

    public function createMessage(array $data, int|string $conversationKey , $user)
    {
        return DB::transaction(function () use ($data, $conversationKey, $user) {

            $conversationModel = $this->conversationService->createOrFirst($conversationKey,$user); 

            $userParticipant = $this->participantService->createOrFirstParticipant($conversationModel,$user);

            // Create AI participant if this is the first message
            if ($conversationModel->messages()->count() === 1) {
                $this->createAiParticipant($conversationModel);
            }

            $message = $conversationModel->messages()->create([
                'text' => $data['text'] ?? null,
                'voice_record_text' => null, // Will be populated by the job
                'sender_id' => $userParticipant->id,
            ]);

            // Add voice record to media collection if present
            if (isset($data['voice_record']) && $data['voice_record']) {
                $message->addMedia($data['voice_record'])
                    ->toMediaCollection('voice_record');
                }
                
                $message->location()->create($data['location']);
                
                $message->loadMissing(['conversation.topic','location','sender.sender','media']);
                
                DB::afterCommit(function () use ($message, $conversationModel,$user,$conversationKey) {
                    Event::dispatch(new MessageCreatedEvent($message));
                    // Dispatch AI response job
                    if($user->id == $conversationModel->topic->initiator_id){
                        GenerateAiResponseJob::dispatch($conversationModel, $message , $conversationKey == Conversation::CREATE_KEY_NEW);
                    }
            });

            return $message;
        });
    }



    /**
     * Create AI participant for the conversation
     */
    private function createAiParticipant(Conversation $conversation): void
    {
            $aiUser = User::whereHas('roles', function ($query) {
                $query->where('name', RoleEnum::AI_AGENT->value);
            })->first();

            if(!$aiUser){
                $aiUser = User::create([
                    'name' => 'AI Assistant',
                ]);

                $aiUser->update(['name' => $aiUser->name . ' ' . $aiUser->id]);

                $aiUser->assignRole(RoleEnum::AI_AGENT->value);
            }
            
            if ($aiUser) {
                $conversation->participants()->firstOrCreate([
                    'sender_id' => $aiUser->id,
                    'sender_type' => get_class($aiUser),
                ]);
            }
    }
}
