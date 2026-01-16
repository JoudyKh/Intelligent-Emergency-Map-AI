<?php

namespace App\Notifications\ReportCreated;

use App\Channels\FCM\Channel as FCMChannel;
use App\Channels\FCM\Message as FCMMessage;
use App\Enums\LocaleEnum;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Report;

class ReportCreatedFirebaseNotification extends Notification implements ShouldQueue
{
    use Queueable, ReportCreatedTrait;

    public function __construct(
        public Report $report
    ) {}

    public function via($notifiable): array
    {
        return [FCMChannel::class];
    }

    public function toFcm($notifiable): array
    {
        return collect($notifiable->routeNotificationFor('fcm', $this))
            ->map(fn ($token) => $this->createMessage($token, $notifiable))
            ->toArray();
    }

    protected function createMessage(array $token, $notifiable): FCMMessage
    {
        $locale = $token['locale'] ?? LocaleEnum::EN->value;

        return FCMMessage::create()
            ->title($this->getTitle($locale))
            ->body($this->getBody($locale))
            ->token($token['token'])
            ->data($this->getFCMData($locale));
    }

    protected function getFCMData(string $locale): array
    {
        return [
            'extra' => json_encode([
                'type' => self::TYPE,
                'locale' => $locale,
                'report' => $this->report->only('id', 'initiator_id'),
            ]),
        ];
    }
}
