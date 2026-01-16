<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class DatabaseChannel extends \Illuminate\Notifications\Channels\DatabaseChannel
{
    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Database\Eloquent\Model
     */
    public function send($notifiable, Notification $notification)
    {
        $payload = $this->buildPayload($notifiable, $notification);
        Log::debug('Database notification payload', $payload);
        return $notifiable->routeNotificationFor('database', $notification)->create($payload);
    }

    /**
     * Build an array payload for the DatabaseNotification Model.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    protected function buildPayload($notifiable, Notification $notification): array
    {
        $payload = [
            'type' => method_exists($notification, 'databaseType')
                ? $notification->databaseType($notifiable)
                : get_class($notification),
            'user_id' => $notifiable->id,
            'read_at' => method_exists($notification, 'initialDatabaseReadAtValue')
                ? $notification->initialDatabaseReadAtValue($notifiable)
                : null,
            'created_at' => now(),
        ];

        $data = $this->getData($notifiable, $notification);
        $data = $this->processTranslations($data);
        
        // Ensure data is properly encoded
        if (isset($data['data'])) {
            $data['data'] = json_encode($data['data'], JSON_FORCE_OBJECT);
        }

        return array_merge($data, $payload);
    }

    /**
     * Process translations and convert to JSON structure
     */
    protected function processTranslations(array $data): array
    {
        $titleTranslations = [];
        $descriptionTranslations = [];
        $additionalData = [];

        foreach ($data as $key => $value) {
            if (is_array($value) && isset($value['title']) && isset($value['body'])) {
                // This is a locale entry (e.g., 'en', 'ar')
                $locale = $key;
                $titleTranslations[$locale] = $value['title'];
                $descriptionTranslations[$locale] = $value['body'];
            } elseif ($key === 'data') {
                // Keep additional data separate
                $additionalData['data'] = $value;
            } else {
                // Other fields
                $additionalData[$key] = $value;
            }
        }

        return array_merge($additionalData, [
            'title' => $titleTranslations,
            'description' => $descriptionTranslations,
        ]);
    }

    /**
     * Get the data for the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     *
     * @throws \RuntimeException
     */
    protected function getData($notifiable, Notification $notification)
    {
        if (method_exists($notification, 'toDatabase')) {
            return is_array($data = $notification->toDatabase($notifiable))
                ? $data
                : $data->data;
        }

        if (method_exists($notification, 'toArray')) {
            return $notification->toArray($notifiable);
        }

        throw new RuntimeException('Notification is missing toDatabase / toArray method.');
    }
}
