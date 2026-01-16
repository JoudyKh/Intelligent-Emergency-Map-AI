<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\App;

class NotificationService
{
    /**
     * Create a notification with translations
     */
    public function createNotification(
        User $user,
        string $type,
        array $titleTranslations,
        array $descriptionTranslations,
        array $data = []
    ): Notification {
        return Notification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $titleTranslations,
            'description' => $descriptionTranslations,
            'data' => $data,
        ]);
    }

    /**
     * Get notifications for user with current locale
     */
    public function getUserNotifications(User $user, array $filters = []): \Illuminate\Database\Eloquent\Collection
    {
        return $user->notifications()
            ->filter($filters)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get unread notifications count for user
     */
    public function getUnreadCount(User $user): int
    {
        return $user->unreadNotifications()->count();
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Notification $notification): void
    {
        $notification->markAsRead();
    }

    /**
     * Mark all notifications as read for user
     */
    public function markAllAsRead(User $user): void
    {
        $user->unreadNotifications()->update(['read_at' => now()]);
    }

    /**
     * Get notification with specific locale
     */
    public function getNotificationWithLocale(Notification $notification, string $locale): array
    {
        return [
            'id' => $notification->id,
            'type' => $notification->type,
            'title' => $notification->getTitleForLocale($locale),
            'description' => $notification->getDescriptionForLocale($locale),
            'data' => $notification->data,
            'read_at' => $notification->read_at,
            'created_at' => $notification->created_at,
            'available_locales' => $notification->getAvailableLocales(),
        ];
    }

    /**
     * Get notifications for user with current locale
     */
    public function getUserNotificationsWithLocale(User $user, string $locale, array $filters = []): array
    {
        $notifications = $this->getUserNotifications($user, $filters);
        
        return $notifications->map(function ($notification) use ($locale) {
            return $this->getNotificationWithLocale($notification, $locale);
        })->toArray();
    }

    /**
     * Delete old notifications
     */
    public function deleteOldNotifications(int $daysOld = 30): int
    {
        return Notification::where('created_at', '<', now()->subDays($daysOld))->delete();
    }

    /**
     * Get notification statistics
     */
    public function getStatistics(User $user): array
    {
        return [
            'total' => $user->notifications()->count(),
            'unread' => $user->unreadNotifications()->count(),
            'read' => $user->readNotifications()->count(),
            'today' => $user->notifications()->whereDate('created_at', today())->count(),
            'this_week' => $user->notifications()->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
        ];
    }
}
