<?php

namespace App\Traits;

use Illuminate\Notifications\RoutesNotifications;

trait CustomNotifiableTrait
{
    use HasDatabaseNotifications, RoutesNotifications;
}
