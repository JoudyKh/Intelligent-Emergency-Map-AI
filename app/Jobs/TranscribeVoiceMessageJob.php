<?php

namespace App\Jobs;

use App\Models\Message;
use App\Services\V1\Chat\SpeechToTextService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TranscribeVoiceMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 300; // 5 minutes

    /**
     * Create a new job instance.
     */
    public function __construct(
        private Message &$message
    ) {}

    /**
     * Execute the job.
     */
    public function handle(SpeechToTextService $speechToTextService): void
    {
        try {
            // Get the voice record media
            $media = $this->message->getFirstMedia('voice_record');
            
            if (!$media) {
                Log::warning('No voice record found for message', ['message_id' => $this->message->id]);
                return;
            }

            // Get the file path
            $filePath = $media->getPathRelativeToRoot();
            $disk = 'public';
            

            if (!Storage::disk($disk)->exists($filePath)) {
                Log::warning('Voice record file not found', [
                    'message_id' => $this->message->id,
                    'file_path' => $filePath
                ]);
                return;
            }else{
                Log::debug('Voice record found for message', [
                    'message_id' => $this->message->id,
                    'file_path' => $filePath
                ]);
            }

            // Transcribe the audio
            $transcription = $speechToTextService->transcribeAudio($filePath);
            
            Log::debug('Transcription', [
                'transcription' => $transcription
            ]);

            if ($transcription) {
                // Update the message with the transcription
                $this->message->updateQuietly([
                    'voice_record_text' => $transcription
                ]);
                
                Log::info('Voice message transcribed successfully', [
                    'message_id' => $this->message->id,
                    'transcription' => $transcription
                ]);
            } else {
                Log::error('Failed to transcribe voice message', ['message_id' => $this->message->id]);
            }
            
        } catch (\Exception $e) {
            Log::error('Error in TranscribeVoiceMessageJob', [
                'message_id' => $this->message->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw $e;
        }
    }
}
