<?php

namespace App\Enums;

enum LocaleEnum: string
{
    case EN = 'en';
    case AR = 'ar';

    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }
}
