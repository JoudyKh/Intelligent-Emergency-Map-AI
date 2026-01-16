<?php

namespace App\Enums;

enum GuardEnum : string
{
    case API = 'api';
    case SANCTUM = 'sanctum';
    case WEB = 'web';
    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }
}
