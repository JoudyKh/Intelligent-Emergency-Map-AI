<?php

namespace App\Notifications\TestNotification;

use App\Channels\DatabaseChannel;
use App\Enums\LocaleEnum;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TestNotificationDatabaseNotification extends Notification
{
    use Queueable, TestNotificationTrait;

    public function __construct(
        public string $testMessage = 'Test notification'
    ) {}    

    public function via($notifiable): array
    {
        return [DatabaseChannel::class];
    }

    public function toDatabase($notifiable): array
    {
        $data = [
            'data' => [
                'test_message' => $this->testMessage,
            ],
        ];

        // Dynamically add locales
        foreach (LocaleEnum::all() as $locale) {
            $data[$locale] = [
                'title' => $this->getTitle($locale),
                'body' => $this->getBody($locale),
            ];
        }

        return $data;
    }

    public function databaseType($notifiable): string
    {
        return self::TYPE;
    }
}
