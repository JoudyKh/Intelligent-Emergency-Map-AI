<?php

namespace App\Notifications\Test;

use App\Channels\DatabaseChannel;
use App\Enums\LocaleEnum;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TestDatabaseNotification extends Notification
{
    use Queueable, TestTrait;

    public function __construct(
        // Add your parameters here
    ) {}

    public function via($notifiable): array
    {
        return [DatabaseChannel::class];
    }

    public function toDatabase($notifiable): array
    {
        $data = [
            'data' => [
                // Add additional data here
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
