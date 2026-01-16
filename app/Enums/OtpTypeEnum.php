<?php

namespace App\Enums;

use App\Rules\PhoneNumberRule;
use Illuminate\Validation\Rule;

enum OtpTypeEnum: string
{
    case PHONE_NUMBER_REGISTER = 'phone_number_register';
    case PHONE_NUMBER_LOGIN = 'phone_number_login';
    case PHONE_NUMBER_UPDATE = 'phone_number_update';

    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function getValidationRules(): array
    {
        return match ($this) {
            self::PHONE_NUMBER_REGISTER => [
                'phone_number' => [
                    'required',
                    'string',
                    'phone:SY',
                    Rule::unique('phones', 'number')
                        ->whereNull('deleted_at')
                        ->where('type', PhoneTypeEnum::AUTH->value)
                ]
            ],
            self::PHONE_NUMBER_LOGIN => [
                'phone_number' => [
                    'required',
                    'string',
                    'phone:SY',
                    Rule::exists('phones', 'number')
                        ->whereNull('deleted_at')
                        ->where('type', PhoneTypeEnum::AUTH->value)
                ]
            ],
            self::PHONE_NUMBER_UPDATE => [
                'phone_number' => [
                    'string',
                    'phone:SY',
                    Rule::unique('phones', 'number')
                        ->whereNull('deleted_at')
                        ->where('type', PhoneTypeEnum::AUTH->value)
                ]
            ]
        };
    }
}
