<?php

namespace App\Http\Requests\V1\Auth;

use App\Enums\GenderEnum;
use App\Enums\OtpTypeEnum;
use App\Models\Country;
use App\Models\Interest;
use App\Models\Nationality;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Rules\PhoneNumberRule;
class RegisterRequest extends FormRequest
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
                ->where('type', OtpTypeEnum::PHONE_NUMBER_REGISTER->value)
            ],
            'code' => [
                'required',
                'string',
                'digits:4'
            ],
            'name' => [
                'required',
                'string',
                'max:50',
                'regex:/^[\p{L}\s]+$/u' // Only letters and spaces, supports Arabic and English
            ],
            'profile_image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,jpeg,svg,webp',
                'max:4096'
            ],
        ];
    }
}
