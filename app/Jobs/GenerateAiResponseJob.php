<?php

namespace App\Jobs;

use App\DTOs\MessageDTO;
use App\Events\ReportCreatedEvent;
use App\Enums\ReportStatusEnum;
use App\Models\Conversation;
use App\Models\Report;
use App\Models\Message;
use App\Services\V1\Ai\AiService;
use App\Services\V1\Chat\MessageService;
use App\Services\V1\Report\ReportStatusService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class GenerateAiResponseJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 120; // 2 minutes timeout
    public $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private Conversation $conversation,
        private Message $userMessage,
        private bool $isNewConversation
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(AiService $aiService, MessageService $messageService): void
    {
        try {
            Log::info('Starting AI response generation', [
                'conversation_id' => $this->conversation->id,
                'message_id' => $this->userMessage->id
            ]);

            // Generate AI response
            Log::info('Generating AI response', [
                'conversation_id' => $this->conversation->id,
                'message_id' => $this->userMessage->id
            ]);
            if($this->userMessage->hasMedia('voice_record')){
                TranscribeVoiceMessageJob::dispatchSync($this->userMessage);
            }

            $aiResponseDto = $aiService->generateResponse($this->conversation, $this->userMessage);

            Log::info('AI response generated', [
                'conversation_id' => $this->conversation->id,
                'message_id' => $this->userMessage->id,
            ]);

            if(!$aiResponseDto)return;

            DB::transaction(function() use ($aiResponseDto, $aiService, $messageService) {
                // Create message state from DTO if state info exists
                if ($aiResponseDto && $aiResponseDto->state) {
                    $messageState = $this->userMessage->state()->create([
                        'json' => $aiResponseDto->jsonResponse(),
                        'emergency_type' => $aiResponseDto->emergencyType,
                        'emergency_sub_type' => $aiResponseDto->emergencySubtype,
                        'missing_info' => $aiResponseDto->missingInfo,
                        'report' => $aiResponseDto->report,
                        'severity' => $aiResponseDto->severity
                    ]);
                }

                // Get AI user
                
                if($aiResponseDto->message){
                    $aiParticipant = $aiService->getOrCreateAiParticipant($this->conversation);
        
                    $aiMessage = $messageService->createAiMessage($this->conversation,$aiResponseDto,$aiParticipant);

                    Log::info('AI response generated successfully', [
                        'conversation_id' => $this->conversation->id,
                        'ai_message_id' => $aiMessage->id
                    ]);
                }elseif($this->conversation->topic_type == Report::class){

                    $this->conversation->loadMissing('topic.latestStatus');

                    if($this->conversation->topic->latestStatus->status == ReportStatusEnum::SUBMITTED){
                        $reportStatusService = app(ReportStatusService::class);
                        $reportStatusService->createStatus($this->conversation->topic, $this->userMessage->createdBy, ReportStatusEnum::WAITING_FOR_RESPONSE->value);
                    }
                }

                if($this->isNewConversation){
                    ReportCreatedEvent::dispatch($this->conversation->topic);
                }
            });

        } catch (\Exception $e) {
            Log::error('Failed to generate AI response', [
                'conversation_id' => $this->conversation->id,
                'message_id' => $this->userMessage->id,
                'error' => $e->getMessage()
            ]);

            throw $e;
        }
    }
}
