<?php

namespace App\Enums;

enum QueueNameEnum : string
{
    case DEFAULT = 'default';

    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }
}
