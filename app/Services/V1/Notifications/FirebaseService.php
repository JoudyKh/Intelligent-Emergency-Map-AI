<?php

namespace App\Services\V1\Notifications;

use App\Models\FCMToken;
use App\Models\User;
use App\Traits\InitializesFirebase;
use Illuminate\Support\Facades\Log;

class FirebaseService
{
    use InitializesFirebase;

    /**
     * Update or create FCM token for a user
     *
     * @param  User  $user  The user to update the token for
     * @param  array  $data  Token data including token, device_name, device_type, locale, ip_address
     * @return array{success: bool, status: string, fcm_token?: FCMToken, message?: string}
     */
    public function updateFCMToken(User $user, array $data): array
    {
        try {
            // Update or create the FCM token
            $fcmToken = FCMToken::updateOrCreate(
                [
                    'device_id' => $data['device_id'],
                ],
                [
                    'user_id' => $user->id,
                    'token' => $data['token'],
                    'platform' => $data['platform'],
                    'locale' => $data['locale'] ?? 'en',
                    'ip_address' => $data['ip_address'],
                ]
            );

            $topic = $data['locale'] === 'ar' ? 'All-ar' : 'All-en';

            // Sync topics for the token
            $this->syncTopics($data['token'], [$topic]);

            if (!app()->isProduction()) {
                Log::info('FCM token updated', [
                    'user_id' => $user->id,
                    'token_id' => $fcmToken->id,
                ]);
            }

            return [
                'success' => true,
                'status' => 'token_updated',
                'fcm_token' => $fcmToken,
            ];
        } catch (\Exception $e) {
            Log::error('Failed to update FCM token', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 'token_update_failed',
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Delete an FCM token for a user
     *
     * @param  User  $user  The user to delete the token for
     * @param  string  $token  The token to delete
     * @return array{success: bool, status: string, message?: string}
     */
    public function deleteFCMToken(User $user, string $token): array
    {
        try {
            // Delete the token
            $deleted = $user->fcmTokens()->where('token', $token)->delete();

            if ($deleted) {
                if (!app()->isProduction()) {
                    Log::info('FCM token deleted', [
                        'user_id' => $user->id,
                    ]);
                }

                return [
                    'success' => true,
                    'status' => 'token_deleted',
                ];
            }

            return [
                'success' => false,
                'status' => 'token_not_found',
            ];
        } catch (\Exception $e) {
            Log::error('Failed to delete FCM token', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 'token_delete_failed',
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Sync topic subscriptions for a token based on locale
     */
    private function syncTopics(string $token, array $topicsToSubscribe): void
    {
        // List of all available language topics
        $allTopics = ['All-ar', 'All-en'];

        // Unsubscribe from all language topics first
        FirebaseService::unsubscribeFromTopics($token, $allTopics);

        // Subscribe to the specified topics
        FirebaseService::subscribeToTopics($token, $topicsToSubscribe);

    }

    /**
     * Get FCM tokens for a user
     *
     * @param  User  $user  The user to get tokens for
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getFCMTokens(User $user)
    {
        $tokens = $user->fcmTokens()->get();

        return $tokens;
    }

    /**
     * Subscribe a token to multiple topics
     */
    public function subscribeToTopics(string $token, array $topics): bool
    {
        try {
            $messaging = $this->initializeFirebaseMessaging();
            $result = $messaging->subscribeToTopics($topics, [$token]);

            // Check each topic subscription result
            foreach ($result as $topic => $subscriptionResult) {
                if (! isset($subscriptionResult[$token]) || $subscriptionResult[$token] !== 'OK') {
                    Log::error('Failed to subscribe token to topic', [
                        'token' => $token,
                        'topic' => $topic,
                        'status' => $subscriptionResult[$token] ?? 'Unknown Error',
                    ]);

                    return false;
                }
            }

            if (!app()->isProduction()) {
                Log::info('Successfully subscribed token to topics', [
                    'token' => $token,
                    'topics' => $topics,
                    'result' => $result,
                ]);
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to subscribe token to topics', [
                'token' => $token,
                'topics' => $topics,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return false;
        }
    }

    /**
     * Unsubscribe a token from multiple topics
     */
    public function unsubscribeFromTopics(string $token, array $topics = ['All-ar', 'All-en']): bool
    {
        try {
            $messaging = $this->initializeFirebaseMessaging();
            $result = $messaging->unsubscribeFromTopics($topics, [$token]);

            // Check each topic unsubscription result
            foreach ($result as $topic => $unsubscriptionResult) {
                if (! isset($unsubscriptionResult[$token]) || $unsubscriptionResult[$token] !== 'OK') {
                    Log::error('Failed to unsubscribe token from topic', [
                        'token' => $token,
                        'topic' => $topic,
                        'status' => $unsubscriptionResult[$token] ?? 'Unknown Error',
                    ]);

                    return false;
                }
            }

            if (!app()->isProduction()) {
                Log::info('Successfully unsubscribed token from topics', [
                    'token' => $token,
                    'topics' => $topics,
                    'result' => $result,
                ]);
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to unsubscribe token from topics', [
                'token' => $token,
                'topics' => $topics,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return false;
        }
    }
}
