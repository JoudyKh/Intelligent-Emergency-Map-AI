<?php

namespace App\Channels\FCM;

use App\Traits\InitializesFirebase;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Notifications\Events\NotificationFailed;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\MulticastSendReport;
use Kreait\Firebase\Messaging\SendReport;

/**
 * Firebase Cloud Messaging (FCM) Notification Channel
 *
 * Handles sending push notifications through Firebase Cloud Messaging service.
 * Supports sending to both topics and specific devices with locale-based translations.
 */
class Channel
{
    use InitializesFirebase;

    /**
     * The Firebase Cloud Messaging service instance.
     */
    protected Messaging $messaging;

    /**
     * Create a new FCM channel instance.
     *
     * @param  Dispatcher  $events  Event dispatcher for handling notification failures
     */
    public function __construct(protected Dispatcher $events)
    {
        $this->messaging = $this->initializeFirebaseMessaging();
    }

    /**
     * Send the given notification via FCM.
     *
     * Retrieves FCM messages from the notification's toFcm method and sends them
     * through Firebase Cloud Messaging service.
     *
     * @param  mixed  $notifiable  Entity receiving the notification
     * @param  Notification  $notification  Notification instance to be sent
     *
     * @throws \InvalidArgumentException When FCM messages cannot be generated
     */
    public function send(mixed $notifiable, Notification $notification): void
    {
        if (!app()->isProduction()) {
            Log::info('FCM Channel: Starting to send notification', [
                'notification_class' => get_class($notification),
                'notifiable_id' => $notifiable->id ?? 'unknown',
                'notifiable_type' => get_class($notifiable)
            ]);
        }

        // Get FCM messages from the notification's toFcm method
        $messages = $notification->toFcm($notifiable);
        $messages = is_array($messages) ? $messages : [$messages];

        if (!app()->isProduction()) {
            Log::info('FCM Channel: Messages prepared', [
                'message_count' => count($messages),
                'messages' => $messages
            ]);
        }

        $report = $this->messaging->sendAll($messages);

        if (!app()->isProduction()) {
            Log::info('FCM Channel: Firebase response received', [
                'success_count' => $report->successes()->count(),
                'failure_count' => $report->failures()->count(), 
                'total_count' => count($report->getItems()),
                'has_failures' => $report->hasFailures(),
                'successes' => $report->successes()->map(fn (SendReport $success) => [
                    'message_id' => $success->message(),
                    'target' => $success->target()?->value() ?? 'Unknown'
                ])
            ]);
        }

        // Process send reports for failures
        $this->checkReportForFailures($notifiable, $notification, $report);
    }

    /**
     * Process send reports and handle any failures.
     *
     * @param  mixed  $notifiable  Entity that received the notification
     * @param  Notification  $notification  The notification that was sent
     * @param  MulticastSendReport  $report  Send report from FCM
     * @return MulticastSendReport The processed report
     */
    protected function checkReportForFailures(mixed $notifiable, Notification $notification, MulticastSendReport $report): MulticastSendReport
    {
        Collection::make($report->getItems())
            ->filter(fn (SendReport $report) => $report->isFailure())
            ->each(fn (SendReport $report) => $this->dispatchFailedNotification($notifiable, $notification, $report));

        return $report;
    }

    /**
     * Dispatch a notification failed event.
     *
     * @param  mixed  $notifiable  Entity that received the notification
     * @param  Notification  $notification  The notification that failed
     * @param  SendReport  $report  The failure report
     */
    protected function dispatchFailedNotification(mixed $notifiable, Notification $notification, SendReport $report): void
    {
        $this->events->dispatch(new NotificationFailed($notifiable, $notification, self::class, [
            'report' => $report,
        ]));
    }
}
