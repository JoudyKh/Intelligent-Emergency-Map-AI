<?php

namespace App\Enums;

enum PhoneTypeEnum: string
{
    case AUTH = 'auth';
    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }
}
