<?php

namespace App\Notifications\MessageCreated;

use App\Channels\FCM\Channel as FCMChannel;
use App\Channels\FCM\Message as FCMMessage;
use App\Enums\LocaleEnum;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Message;

class MessageCreatedFirebaseNotification extends Notification implements ShouldQueue
{
    use Queueable, MessageCreatedTrait;

    public function __construct(
        public Message $message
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
        $messageSender = $this->message->sender->sender;

        return FCMMessage::create()
            ->title($this->getTitle($locale, ['sender_name' => $messageSender->name]))
            ->body($this->getBody($locale, [
                'sender_name' => $messageSender->name,
                'message_text' => substr($this->message->text ?? '', 0, 100)
            ]))
            ->token($token['token'])
            ->data($this->getFCMData($locale));
    }

    protected function getFCMData(string $locale): array
    {
        $messageSender = $this->message->sender->sender;
        $conversation = $this->message->conversation;

        return [
            'extra' => json_encode([
                'type' => self::TYPE,
                'locale' => $locale,
                'message' => $this->message->only('id', 'text', 'conversation_id'),
                'sender' => $messageSender->only('id', 'name'),
                'conversation' => $conversation->only('id'),
            ]),
        ];
    }
}
