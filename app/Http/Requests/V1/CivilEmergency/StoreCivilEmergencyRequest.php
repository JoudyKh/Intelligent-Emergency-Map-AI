<?php

namespace App\Http\Requests\V1\CivilEmergency;

use Illuminate\Foundation\Http\FormRequest;

class StoreCivilEmergencyRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;

    public function prepareForValidation(): void
    {

    }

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
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:65535',
            'city_id' => 'required|exists:cities,id',
            'civil_emergency_type_id' => 'required|exists:civil_emergency_types,id',
            'images' => 'array',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
        ];
    }
}
