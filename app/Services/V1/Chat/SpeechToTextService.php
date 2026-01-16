<?php

namespace App\Services\V1\Chat;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SpeechToTextService
{
    /**
     * Convert audio file to text using OpenAI Whisper API
     */
    public function transcribeAudio(string $relativePath,string $disk = 'public'): ?string
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('ai.api_key'),
            ])->attach(
                'file', 
                fopen(Storage::disk($disk)->path($relativePath), 'r'), 
                basename($relativePath)
            )->post(config('ai.speech_to_text.url'), [
                'model' => config('ai.speech_to_text.model'),
                'language' => 'ar', // Force Arabic output
            ]);

            Log::debug('Speech-to-text response', [
                'response' => $response->body(),
                'relative_path' => $relativePath
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['text'] ?? null;
            }

            Log::error('OpenAI Whisper API failed', [
                'status' => $response->status(),
                'response' => $response->body(),
                'file_path' => $relativePath
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('Speech-to-text conversion failed', [
                'error' => $e->getMessage(),
                'file_path' => $relativePath
            ]);

            return null;
        }
    }

    /**
     * Convert audio file to text using OpenAI Whisper API with language detection
     */
    public function transcribeAudioWithLanguage(string $filePath, ?string $language = null): ?array
    {
        try {
            $params = [
                'model' => config('ai.speech_to_text.model'),
            ];

            if ($language) {
                $params['language'] = $language;
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('ai.api_key'),
            ])->attach(
                'file', 
                fopen(Storage::disk('local')->path($filePath), 'r'), 
                basename($filePath)
            )->post(config('ai.speech_to_text.url'), $params);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'text' => $data['text'] ?? null,
                    'language' => $data['language'] ?? null,
                ];
            }

            Log::error('OpenAI Whisper API failed', [
                'status' => $response->status(),
                'response' => $response->body(),
                'file_path' => $filePath
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('Speech-to-text conversion failed', [
                'error' => $e->getMessage(),
                'file_path' => $filePath
            ]);

            return null;
        }
    }
}
