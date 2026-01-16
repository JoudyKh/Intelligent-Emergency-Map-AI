<?php

namespace App\Traits;

use App\Models\Notification;

trait HasDatabaseNotifications
{
    /**
     * Get user notifications.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Notification, $this>
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Get the entity's read notifications.
     *
     * @return \Illuminate\Database\Query\Builder
     */
    public function readNotifications()
    {
        return $this->notifications()->read();
    }

    /**
     * Get the entity's unread notifications.
     *
     * @return \Illuminate\Database\Query\Builder
     */
    public function unreadNotifications()
    {
        return $this->notifications()->unread();
    }
}
