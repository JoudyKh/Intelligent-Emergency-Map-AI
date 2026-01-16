<?php

namespace App\Http\Requests\V1\Notifications;

use Illuminate\Foundation\Http\FormRequest;

class GetAllNotificationsRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;

    public function prepareForValidation(): void
    {
        //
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
            'filters.is_read' => ['boolean'],
            'filters.type' => ['string'],
            'filters.search' => ['string', 'max:255'],
            'filters.date_from' => ['string', 'date_format:Y-m-d', 'before_or_equal:today'],
            'filters.date_to' => ['string', 'date_format:Y-m-d', 'before_or_equal:today'],
            'filters.locale' => ['string', 'in:en,ar'],
            'per_page' => ['integer', 'min:1', 'max:100'],
            'order_by' => ['string', 'in:created_at,read_at'],
            'order_direction' => ['string', 'in:asc,desc'],
        ];
    }

    /**
     * Get custom validation messages
     */
    public function messages(): array
    {
        return [
            'filters.date_from.date_format' => 'The date from field must be in Y-m-d format.',
            'filters.date_to.date_format' => 'The date to field must be in Y-m-d format.',
            'filters.date_from.before_or_equal' => 'The date from field must be today or earlier.',
            'filters.date_to.before_or_equal' => 'The date to field must be today or earlier.',
            'filters.locale.in' => 'The locale must be either en or ar.',
            'per_page.min' => 'The per page field must be at least 1.',
            'per_page.max' => 'The per page field must not be greater than 100.',
            'order_by.in' => 'The order by field must be either created_at or read_at.',
            'order_direction.in' => 'The order direction must be either asc or desc.',
        ];
    }
}
