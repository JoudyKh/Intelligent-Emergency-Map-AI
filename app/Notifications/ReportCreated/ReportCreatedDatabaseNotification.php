<?php

namespace App\Notifications\ReportCreated;

use App\Channels\DatabaseChannel;
use App\Enums\LocaleEnum;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Report;

class ReportCreatedDatabaseNotification extends Notification
{
    use Queueable, ReportCreatedTrait;

    public function __construct(
        public Report $report
    ) {}    

    public function via($notifiable): array
    {
        return [DatabaseChannel::class];
    }

    public function toDatabase($notifiable): array
    {
        $data = [
            'data' => [
                'report' => $this->report->only('id', 'initiator_id'),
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
