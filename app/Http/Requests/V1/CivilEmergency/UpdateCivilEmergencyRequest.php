<?php

namespace App\Http\Requests\V1\CivilEmergency;

use App\Models\CivilEmergency;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCivilEmergencyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->route('civilEmergency')->user_id === $this->user('sanctum')->id;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'string|max:255',
            'description' => 'string|max:65535',
            'city_id' => 'exists:cities,id',
            'civil_emergency_type_id' => 'exists:civil_emergency_types,id',
            'images' => 'array',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'trash_images' => 'array',
            'trash_images.*' => [
                'required',
                'integer',
                Rule::exists('media','id')
                ->where('model_type' , CivilEmergency::class)
                ->where('model_id' , $this->route('civilEmergency')->id)
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required.',
            'title.max' => 'The title may not be greater than 255 characters.',
            'description.required' => 'The description field is required.',
            'city_id.required' => 'The city field is required.',
            'city_id.exists' => 'The selected city is invalid.',
            'civil_emergency_type_id.required' => 'The emergency type field is required.',
            'civil_emergency_type_id.exists' => 'The selected emergency type is invalid.',
            'priority.integer' => 'The priority must be a number.',
            'priority.min' => 'The priority must be at least 1.',
            'priority.max' => 'The priority may not be greater than 5.',
            'images.array' => 'The images field must be an array.',
            'images.*.required' => 'The images field is required.',
            'images.*.image' => 'The file must be an image.',
            'images.*.mimes' => 'The image must be a file of type: jpeg, png, jpg, webp.',
            'images.*.max' => 'The image may not be greater than 4MB.',
            'trash_images.array' => 'The trash images field must be an array.',
            'trash_images.*.integer' => 'The trash images field must be an integer.',
            'trash_images.*.exists' => 'The selected trash image is invalid.',
            'trash_images.*.image' => 'The file must be an image.',
            'trash_images.*.mimes' => 'The image must be a file of type: jpeg, png, jpg, webp.',
            'trash_images.*.max' => 'The image may not be greater than 4MB.',
        ];
    }
}
