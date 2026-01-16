<?php

namespace App\Enums;

enum RequestParticipationStatusEnum : string
{
    case PENDING = 'pending';
    case ACCEPT = 'accept';
    case REJECT = 'reject';
    case CANCELLED = 'cancelled';

    

    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }
}
