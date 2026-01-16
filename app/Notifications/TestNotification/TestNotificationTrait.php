<?php

namespace App\Notifications\TestNotification;

use App\Channels\FCM\Channel as FCMChannel;
use App\Enums\QueueNameEnum;
use Illuminate\Notifications\Channels\DatabaseChannel;

trait TestNotificationTrait
{
    public const TYPE = 'test_notification';

    public function viaQueue(): array
    {
        return [
            FCMChannel::class => QueueNameEnum::DEFAULT->value,
            DatabaseChannel::class => QueueNameEnum::DEFAULT->value,
        ];
    }

    protected function getTitle(string $locale, array $replace = []): string
    {
        return __('notification_messages.' . self::TYPE . '.title', $replace, $locale);
    }

    protected function getBody(string $locale, array $replace = []): string
    {
        return __('notification_messages.' . self::TYPE . '.body', $replace, $locale);
    }
}
