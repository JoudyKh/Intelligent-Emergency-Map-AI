<?php

namespace App\Http\Controllers\V1\Notifications;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Notifications\GetAllNotificationsRequest;
use App\Http\Resources\V1\Notification\NotificationResource;
use App\Http\Resources\V1\Notification\NotificationResourceCollection;
use App\Models\Notification;
use App\Services\V1\Notifications\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NotificationController extends Controller
{
    public function __construct(private NotificationService $notificationService){}

    /**
     * Display a listing of user notifications.
     */
    public function index(GetAllNotificationsRequest $request)
    {
        $data = $request->validated();
        $user = auth('sanctum')->user();
        
        $notifications = $this->notificationService->getAllNotifications(
            $user,
            $data['filters'] ?? [],
            $data['per_page'] ?? 13,
            $data['order_by'] ?? 'created_at',
            $data['order_direction'] ?? 'desc'
        );

        return response()->success([
            'notifications' => NotificationResourceCollection::make($notifications),
            'unread_count' => $this->notificationService->getUnreadCount($user)
        ],
            __('messages.notifications.retrieved')
        );
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(Notification $notification): JsonResponse
    {
        $this->notificationService->markAsRead($notification);

        return response()->success(null, __('messages.notifications.marked_read'));
    }

    /**
     * Mark all notification as read.
     */
    public function markAllAsRead(): JsonResponse
    {
        $this->notificationService->markAllAsRead(request()->user());

        return response()->success(null, __('messages.notifications.marked_all_read'));
    }

    /**
     * Delete a notification.
     */
    public function destroy(Notification $notification): JsonResponse
    {
        $this->notificationService->deleteNotification($notification);

        return response()->success(null, __('messages.notifications.deleted'));
    }

    /**
     * Get unread notifications count.
     */
    public function getUnreadCount(): JsonResponse
    {
        $count = $this->notificationService->getUnreadCount(request()->user());

        return response()->success([
            'unread_count' => $count
        ], __('messages.notifications.unread_count_retrieved'));
    }

    /**
     * Get notification statistics.
     */
    public function getStatistics(): JsonResponse
    {
        $statistics = $this->notificationService->getStatistics(request()->user());

        return response()->success([
            'statistics' => $statistics
        ], __('messages.notifications.statistics_retrieved'));
    }
}
