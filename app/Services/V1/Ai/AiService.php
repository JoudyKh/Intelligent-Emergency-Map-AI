<?php

namespace App\Services\V1\Ai;

use App\DTOs\AiRequestDto;
use App\DTOs\AiResponseDto;
use App\DTOs\MessageDTO;
use App\Enums\RoleEnum;
use App\Http\Middleware\AiEndpointCacheMiddleware;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiService
{
    public function __construct(
        private string|null $aiEndpoint = null,
        private string|null $aiApiKey = null
    ) {
        $this->aiEndpoint = AiEndpointCacheMiddleware::getAiEndpoint();
        $this->aiApiKey = config('ai.api_key');
    }

    public function generateResponse(Conversation $conversation, Message $userMessage): AiResponseDto|null
    {
        try {
            // Create AI request DTO
            Log::info('Creating AI request DTO', ['conversation_id' => $conversation->id]);
            $aiRequestDto = AiRequestDto::fromConversationAndMessage($conversation, $userMessage);
            
            // Prepare payload for AI
            Log::info('Preparing AI payload', ['conversation_id' => $conversation->id]);
            $payload = $aiRequestDto->payload();
            Log::debug('payload', $payload);   
            
            // Send to AI endpoint
            Log::info('Sending request to AI endpoint');
            $response = $this->sendToAi($payload);
            Log::debug('response', [$response]);

            return $response;
        } catch (\Exception $e) {
            Log::error('AI service error: ' . $e->getMessage());
            return null;
        }
    }

    private function sendToAi(array $payload): AiResponseDto|null
    {
        // First check cache for endpoint URL, then fall back to config
        $this->aiEndpoint = AiEndpointCacheMiddleware::getAiEndpoint();

        Log::info('Sending request to AI endpoint', [
            'endpoint' => $this->aiEndpoint,
            'conversation_id' => $payload['conversation_id']
        ]);

        $response = Http::timeout(config('ai.timeout'))
        ->retry(times: config('ai.retry_attempts'),sleepMilliseconds:1000)
        ->withHeaders([
            'Content-Type' => 'application/json',
        ])
        ->post($this->aiEndpoint, ['body' => $payload]);
        
        if ($response->successful()) {
            $aiResponse = $response->json();

            Log::debug('aiResponse', [$aiResponse]);

            if ($aiResponse) {
                Log::info('AI response received successfully', [
                    'endpoint' => $this->aiEndpoint,
                    'conversation_id' => $payload['conversation_id'],
                    'response' => $aiResponse
                ]);
                
                $aiResponseDtoData = $aiResponse['data']['data'] ?? $aiResponse['data'] ?? $aiResponse;

                Log::debug('aiResponseDtoData', [$aiResponseDtoData]);
                $dto = new AiResponseDto($aiResponseDtoData);
                Log::debug('dto', [$dto->jsonResponse()]);

                return $dto;
            }
            
            // If response doesn't contain 'response' field, use fallback
            Log::warning('AI response missing response field, using fallback', [
                'endpoint' => $this->aiEndpoint,
                'conversation_id' => $payload['conversation_id'],
                'response' => $aiResponse
            ]);
            return null;
        }

        Log::warning('AI endpoint failed, falling back to mock', [
            'endpoint' => $this->aiEndpoint,
            'status' => $response->status(),
            'response' => $response->body()
        ]);

        return null;
    }

    public function getOrCreateAiParticipant(Conversation $conversation)
    {
        // First check if there's already an AI participant in the conversation
        $aiParticipant = $conversation->participants()
            ->whereHasMorph('sender', [User::class], function($query) {
                $query->whereHas('roles', function($q) {
                    $q->where('name', RoleEnum::AI_AGENT->value);
                });
            })->first();

        if ($aiParticipant) {
            return $aiParticipant;
        }

        // Check if any AI user exists
        $aiUser = User::whereHas('roles', function($query) {
            $query->where('name', RoleEnum::AI_AGENT->value);
        })->first();

        // If no AI user exists, create one
        if (!$aiUser) {
            $aiUser = User::create([
                'name' => 'AI Assistant',
            ]);

            $aiUser->update(['name' => $aiUser->name . ' ' . $aiUser->id]);

            $aiUser->assignRole(RoleEnum::AI_AGENT->value);
        }

        // Create and return participant
        return $conversation->participants()->firstOrCreate([
            'sender_id' => $aiUser->id,
            'sender_type' => get_class($aiUser),
        ]);
    }
}
