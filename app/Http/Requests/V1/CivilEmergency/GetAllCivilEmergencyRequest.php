<?php

namespace App\Http\Requests\V1\CivilEmergency;

use Illuminate\Foundation\Http\FormRequest;

class GetAllCivilEmergencyRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;

    public function prepareForValidation():void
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
            'filters' => 'sometimes|array',
            'filters.city_id' => 'sometimes|exists:cities,id',
            'filters.civil_emergency_type_id' => 'sometimes|exists:civil_emergency_types,id',
            'auth' => 'sometimes|boolean',
        ];
    }
}
