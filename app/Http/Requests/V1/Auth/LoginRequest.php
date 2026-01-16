<?php

namespace App\Http\Requests\V1\Auth;

use App\Enums\OtpTypeEnum;
use App\Rules\PhoneNumberRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return !auth('sanctum')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fcm_token' => [
                'nullable',
                'string',
            ],
            'device_id' => [
                'nullable',
                'string',
            ],
            'phone_number' => [
                'required',
                'string',
                'phone:SY',
                Rule::exists('otps', 'phone_number')
                    ->where('type', OtpTypeEnum::PHONE_NUMBER_LOGIN->value)
            ],
            'code' => [
                'required',
                'string',
                'digits:4'
            ],
        ];
    }
}
