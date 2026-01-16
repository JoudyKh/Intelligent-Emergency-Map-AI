<?php

namespace App\Http\Requests\V1\Auth;

use App\Enums\GenderEnum;
use App\Enums\OtpTypeEnum;
use App\Models\Country;
use App\Models\Interest;
use App\Models\Nationality;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    // protected $stopOnFirstFailure = true;

    public OtpTypeEnum $otpType;

    public function prepareForValidation(): void
    {
        $this->otpType = OtpTypeEnum::PHONE_NUMBER_UPDATE;
    }

    public function authorize(): bool
    {
        return auth('sanctum')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...$this->otpType->getValidationRules(),
            'code' => [
                'bail',
                'required_with:phone_number',
                'string',
                'digits:4'
            ],
            'name' => [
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
