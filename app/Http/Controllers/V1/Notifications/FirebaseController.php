<?php

namespace App\Http\Controllers\V1\Notifications;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Notifications\FCMTokenDeleteRequest;
use App\Http\Requests\V1\Notifications\FCMTokenRequest;
use App\Services\V1\Notifications\FirebaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class FirebaseController extends Controller
{
    public function __construct(
        private FirebaseService $firebaseService
    ) {
    }

    /**
     * Update or create FCM token for client
     */
    public function updateFCMToken(FCMTokenRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $data['ip_address'] = $request->ip();
        $data['locale'] = $request->getPreferredLanguage(config('app.available_locales'));
        $data['platform'] = $request->detectPlatform();

        $result = $this->firebaseService->updateFCMToken($user, $data);

        if (!app()->isProduction()) {
            Log::info("updateFCMToken", [$result]);
        }
        if (! $result['success']) {
            return response()->error(
                message: __('messages.tokens.token_update_failed')
            );
        }

        return response()->success(
            message: __('messages.tokens.token_updated')
        );
    }

    /**
     * Delete an FCM token
     */
    public function deleteFCMToken(FCMTokenDeleteRequest $request): JsonResponse
    {
        $user = $request->user();
        $result = $this->firebaseService->deleteFCMToken($user, $request->token);

        if (! $result['success']) {
            $message = match ($result['status']) {
                'token_not_found' => __('messages.tokens.token_not_found'),
                default => __('messages.tokens.token_delete_failed'),
            };

            return response()->error(message: $message);
        }

        return response()->success(
            message: __('messages.tokens.token_deleted')
        );
    }

    /**
     * Get user's FCM tokens
     */
    public function getFCMTokens(): JsonResponse
    {
        $user = request()->user();
        $result = $this->firebaseService->getFCMTokens($user);

        return response()->success(
            message: __('messages.tokens.retrieved'),
            data: $result
        );
    }
}
