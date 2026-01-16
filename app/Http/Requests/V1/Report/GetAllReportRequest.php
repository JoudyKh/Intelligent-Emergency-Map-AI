<?php

namespace App\Http\Requests\V1\Report;

use App\Enums\ReportStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetAllReportRequest extends FormRequest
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
            'map_list' => ['boolean'],
            'get' => ['boolean'],
            'location' => ['array'],
            'location.lat' => ['required_with:location.lon,location.radius_in_m', 'numeric', 'between:-90,90'],
            'location.lon' => ['required_with:location.lat,location.radius_in_m', 'numeric', 'between:-180,180'],
            'location.radius_in_m' => ['integer','min:100','max:100000'],
            'filters.date_from' => ['string','date_format:Y-m-d','before_or_equal:today'],
            'filters.date_to' => ['string','date_format:Y-m-d','before_or_equal:today'],
            'filters.statuses' => ['array'],
            'filters.statuses.*' => ['string',Rule::in([
                ReportStatusEnum::SUBMITTED->value,
                ReportStatusEnum::WAITING_FOR_RESPONSE->value,
                ReportStatusEnum::IN_RESOLVE->value,
                ReportStatusEnum::RESOLVED->value,
                ReportStatusEnum::CLOSED->value,
                ReportStatusEnum::DELETED->value,
            ])],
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
            'location.radius_in_m.required_with' => 'Radius in meters is required when providing location and longitude.',
            'location.radius_in_m.integer' => 'Radius in meters must be an integer.',
            'location.radius_in_m.min' => 'Radius in meters must be greater than 100.',
            'location.radius_in_m.max' => 'Radius in meters must be less than 100000.',
            'filters.date_from.before_or_equal' => 'Date from must be before or equal to today.',
            'filters.date_to.before_or_equal' => 'Date to must be before or equal to today.',
            'filters.statuses.in' => 'Status is not allowed.',
            'filters.statuses.*.in' => 'Status is not allowed.',
        ];
    }
}
