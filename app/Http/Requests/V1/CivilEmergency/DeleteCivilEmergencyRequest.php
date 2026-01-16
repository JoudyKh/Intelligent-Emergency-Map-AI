<?php

namespace App\Http\Requests\V1\CivilEmergency;

use Illuminate\Foundation\Http\FormRequest;

class DeleteCivilEmergencyRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;

    public function prepareForValidation():void
    {

    }

    public function authorize(): bool
    {
        return $this->route('civilEmergency')->user_id === $this->user('sanctum')->id;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }
}
