<?php

use App\Http\Controllers\V1\Auth\AccountController;
use App\Enums\RoleEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\V1\Auth\OtpController;
use App\Http\Controllers\V1\Chat\ConversationController;
use App\Http\Controllers\V1\Chat\MessageController;
use App\Http\Controllers\V1\User\ProfileController;
use App\Http\Controllers\V1\User\UserController;
use App\Http\Controllers\V1\Ai;
use App\Http\Controllers\V1\Report\ReportController;
use App\Http\Controllers\V1\City\CityController;
use App\Http\Controllers\V1\CivilEmergency\CivilEmergencyController;
use App\Http\Controllers\V1\CivilEmergencyType\CivilEmergencyTypeController;
use App\Http\Controllers\V1\Report\ParticipationRequestController;
use App\Http\Controllers\V1\Notifications\NotificationController;
use App\Http\Controllers\V1\Notifications\FirebaseController;
use App\Http\Controllers\V1\Report\ReportStatusController;
use App\Models\Report;
use App\Models\Message;
use App\Models\Conversation;
use App\Models\Participant;

Route::prefix('auth')->group(function () {

    Route::middleware('guest')->group(function () {
        Route::post('send-otp', [OtpController::class, 'sendOtp'])
            ->middleware('otp.rate.limit:send');

        Route::post('check-otp', [OtpController::class, 'checkOtp'])
            ->middleware('otp.rate.limit:verify');

        Route::post('login', [AccountController::class, 'login'])
            ->middleware('throttle:10,1'); // 10 attempts per 1 minute

        Route::post('register', [AccountController::class, 'register'])
            ->middleware('throttle:10,1'); // 10 attempts per 1 minute
    });
});

Route::prefix('reports')->group(function(){
    Route::get('/',[ReportController::class,'index']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('{report}/status', [ReportStatusController::class, 'store']);
    });
});

Route::prefix('civil-emergencies')->group(function(){
    Route::get('/',[CivilEmergencyController::class,'index']);
    Route::get('/{civilEmergency}',[CivilEmergencyController::class,'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/',[CivilEmergencyController::class,'store']);
        Route::put('/{civilEmergency}',[CivilEmergencyController::class,'update']);
        Route::delete('/{civilEmergency}',[CivilEmergencyController::class,'destroy']);
    });
});

Route::prefix('civil-emergency-types')->group(function(){
    Route::get('/',[CivilEmergencyTypeController::class,'index']);
});

Route::prefix('cities')->group(function(){
    Route::get('/',[CityController::class,'index']);
});


Route::prefix('users')->group(function(){
    Route::get('/',[UserController::class,'index'])
        ->middleware('roles:'.RoleEnum::COORDINATOR->value);

    Route::put('location',[UserController::class,'updateLocation'])
        ->middleware('auth:sanctum');
});

// Notification routes
Route::prefix('notifications')->group(function(){
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::get('unread-count', [NotificationController::class, 'getUnreadCount']);
        Route::get('statistics', [NotificationController::class, 'getStatistics']);
        Route::patch('{notification}/read', [NotificationController::class, 'markAsRead']);
        Route::patch('mark-all-read', [NotificationController::class, 'markAllAsRead']);
        Route::delete('{notification}', [NotificationController::class, 'destroy']);
    });
});

// Firebase routes
Route::prefix('firebase')->group(function(){
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('token', [FirebaseController::class, 'updateFCMToken']);
        Route::delete('token', [FirebaseController::class, 'deleteFCMToken']);
        Route::get('tokens', [FirebaseController::class, 'getFCMTokens']);
    });
});

// Test notification endpoint
Route::get('test-notification', function () {
    $user = \App\Models\User::find(2);

    if (!$user) {
        return response()->json(['error' => 'User with ID 2 not found'], 404);
    }

    try {
        // Send test notifications
        // $user->notify(new \App\Notifications\TestNotification\TestNotificationDatabaseNotification('Test Database Notification'));
        $user->notify(new \App\Notifications\TestNotification\TestNotificationFirebaseNotification('Test Firebase Notification'));

        return response()->json([
            'success' => true,
            'message' => 'Test notifications sent to user ID 2',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'fcm_tokens_count' => $user->FCMTokens()->count(),
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Failed to send test notifications: ' . $e->getMessage()], 500);
    }
});

//@AUTHENTICATED ROUTES

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'getProfile']);
    });

    Route::prefix('chats')->group(function () {
        Route::get('/', [ConversationController::class, 'index']);

        Route::prefix('{conversationIdOrNew}/messages')->group(function () {
            Route::post('/',[MessageController::class,'store']);
        });

        Route::prefix('{conversation}/messages')->group(function () {
            Route::get('/', [MessageController::class, 'index']);
        });

    });

    Route::prefix('request-participation')->group(function () {
        Route::post('/{report}', [ParticipationRequestController::class, 'store']);
        Route::get('/', [ParticipationRequestController::class, 'index']);
        Route::post('/reports/{participationRequest}', [ParticipationRequestController::class,'update']);
    });

    // Route::apiResource('request-participations',ParticipationRequestController::class);
});

Route::delete('/delete/reports', function () {
    Report::query()->delete();
    Message::query()->delete();
    Conversation::query()->delete();
    Participant::query()->delete();
    return response()->json([
        'message' => 'All reports deleted successfully',
    ]);
});

Route::prefix('ai')->group(function () {
    Route::prefix('mocks')->group(function () {
        Route::post('/', [Ai\MockController::class, 'askMessage'])->name('ai.mocks');
    });

    // Test endpoint for speech-to-text service
    Route::post('test-speech-to-text', function (Illuminate\Http\Request $request) {
        try {
            // Validate the request
            $request->validate([
                'audio_file' => 'required|file|mimes:mp3,wav,ogg,m4a,webm|max:10240', // 10MB max
                'language' => 'nullable|string|max:10' // Optional language parameter
            ]);

            // Get the audio file
            $audioFile = $request->file('audio_file');

            // Store the file temporarily
            $tempPath = $audioFile->storePublicly('temp/speech-test', 'public');
            // Import the service
            $speechToTextService = new \App\Services\V1\Chat\SpeechToTextService();

            // Synchronous processing
            $language = $request->input('language');

            if ($language) {
                $result = $speechToTextService->transcribeAudioWithLanguage($tempPath, $language);
            } else {
                $text = $speechToTextService->transcribeAudio($tempPath,'public');
                $result = ['text' => $text, 'language' => null];
            }

            // Clean up temp file
            \Illuminate\Support\Facades\Storage::disk('public')->delete($tempPath);

            if ($result && isset($result['text']) && $result['text']) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'transcription' => $result['text'],
                        'language' => $result['language'],
                        'processing_type' => 'synchronous',
                        'file_info' => [
                            'original_name' => $audioFile->getClientOriginalName(),
                            'size' => $audioFile->getSize(),
                            'mime_type' => $audioFile->getMimeType()
                        ]
                    ]
                ]);
            } else {
                return response()->json([
                    'response' => $result,
                    'success' => false,
                    'message' => 'Failed to transcribe audio file',
                    'processing_type' => 'synchronous'
                ], 400);
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    })->name('ai.test-speech-to-text');
});
