<?php

namespace App\Http\Requests\V1\User;

use App\Enums\RoleEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetAllUserRequest extends FormRequest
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
            'filters' => ['array'],
            'filters.role' => ['string',Rule::in([
                RoleEnum::RESPONDER->value,
                RoleEnum::COORDINATOR->value
            ])],
            'location' => ['array'],
            'location.lat' => ['required_with:location.lon,location.radius_in_m', 'numeric', 'between:-90,90'],
            'location.lon' => ['required_with:location.lat,location.radius_in_m', 'numeric', 'between:-180,180'],
            'location.radius_in_m' => ['required_with:location.lat,location.lon', 'integer','min:100','max:100000'],
        ];
    }

    /**
     * Get custom validation messages
     */
    public function messages(): array
    {
        return [
            'location.lat.required_with' => 'Both latitude and longitude are required when providing location and radius in meters.',
            'location.lon.required_with' => 'Both latitude and longitude are required when providing location and radius in meters.',
            'location.lat.between' => 'Latitude must be between -90 and 90.',
            'location.lon.between' => 'Longitude must be between -180 and 180.',
            'location.radius_in_m.required_with' => 'Radius in meters is required when providing latitude and longitude.',
            'location.radius_in_m.integer' => 'Radius in meters must be an integer.',
            'location.radius_in_m.min' => 'Radius in meters must be greater than 100.',
            'location.radius_in_m.max' => 'Radius in meters must be less than 100000.',
        ];
    }
}
