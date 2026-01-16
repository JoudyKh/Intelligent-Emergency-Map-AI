<?php

namespace App\Enums;

enum RoleEnum : string
{
    case ADMIN = 'admin';
    case AI_AGENT = 'ai-agent';
    case CITIZEN = 'citizen';
    case RESPONDER = 'responder';
    case COORDINATOR = 'coordinator';

    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function guards(): array
    {
         return match($this) {
            self::ADMIN => [],
            self::AI_AGENT => [],
            self::COORDINATOR => [],
            self::RESPONDER => [],
            self::CITIZEN => [],
        };
    }
}
