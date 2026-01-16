<?php

namespace App\Http\Requests\V1\Auth;

use App\Enums\OtpTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Rules\PhoneNumberRule;
class CheckOtpRequest extends FormRequest
{
    public OtpTypeEnum|null $otpType = null;

    public function prepareForValidation(): void
    {
        $this->otpType = OtpTypeEnum::tryFrom($this->input('type'));
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'type' => ['required', 'string', Rule::in(OtpTypeEnum::all())],
            'code' => ['required', 'string', 'digits:4']
        ];

        if (!$this->type || $this->type instanceof OtpTypeEnum) {
            return $rules;
        }


        return [
            ...$rules,
            ...[
                'phone_number' => [
                    'required',
                    'string',
                    'phone:SY',
                    Rule::exists('otps', 'phone_number')
                        ->whereNull('deleted_at')
                ]
            ]
        ];
    }
}
