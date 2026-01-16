<?php

namespace App\Http\Requests\V1\ParticipationRequest;

use App\Enums\RoleEnum;
use App\Enums\RequestParticipationStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetAllParticipationRequestRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;

    public function prepareForValidation():void
    {
        // No preparation needed for this request
    }

    public function authorize(): bool
    {
        $user = auth('sanctum')->user();
        
        if (!$user) {
            return false;
        }

        // Only coordinators and responders can view participation requests
        return $user->hasRole(RoleEnum::COORDINATOR->value) || 
               $user->hasRole(RoleEnum::RESPONDER->value);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'filters' => 'array',
            'filters.status' => ['string', Rule::in(RequestParticipationStatusEnum::all())],
            'filters.report_id' => 'integer|exists:reports,id',
            'filters.responder_id' => 'integer|exists:users,id',
            'filters.initiator_id' => 'integer|exists:users,id',
            'filters.date_from' => 'date',
            'filters.date_to' => 'date|after_or_equal:filters.date_from',
            'per_page' => 'integer|min:1|max:100',
            'page' => 'integer|min:1',
        ];
    }
}
