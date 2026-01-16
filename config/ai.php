<?php

return [
    /*
    |--------------------------------------------------------------------------
    | AI Service Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration options for the AI service integration
    | including message limits, endpoints, and other AI-related settings.
    |
    */

    // Message history limits
    'messages' => [
        'total_limit' => env('AI_MESSAGES_TOTAL_LIMIT', 10),
        'state_limit' => env('AI_MESSAGES_STATE_LIMIT', 4),
    ],

    // AI endpoint configuration
    'answer_endpoint' => env('AI_ANSWER_ENDPOINT',  env('APP_URL', 'http://127.0.0.1:8000') . '/api/v1/ai/mocks'),
    
    // API key for AI service
    'api_key' => env('OPENAI_API_KEY'),
    
    // Request timeout in seconds
    'timeout' => env('AI_TIMEOUT', 60000),
    
    // Retry attempts for failed requests
    'retry_attempts' => env('AI_RETRY_ATTEMPTS', 3),
    
    // Cache duration for AI responses in seconds
    'cache_duration' => env('AI_CACHE_DURATION', 0),
    
    // Speech-to-text configuration
    'speech_to_text' => [
        'url' => env('OPENAI_SPEECH_TO_TEXT_URL', 'https://api.openai.com/v1/audio/transcriptions'),
        'model' => env('OPENAI_SPEECH_TO_TEXT_MODEL', 'whisper-1'),
    ],
];
