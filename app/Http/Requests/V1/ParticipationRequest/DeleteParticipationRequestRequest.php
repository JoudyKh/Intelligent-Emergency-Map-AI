<?php

namespace App\Http\Requests\V1\ParticipationRequest;

use App\Enums\RoleEnum;
use App\Models\ParticipationRequest;
use Illuminate\Foundation\Http\FormRequest;

class DeleteParticipationRequestRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;
    public ParticipationRequest $participationRequest;

    public function authorize(): bool
    {
        $user = auth('sanctum')->user();
        
        if (!$user) {
            return false;
        }

        $participationRequest = $this->route('participationRequest');
        
        if (!$participationRequest) {
            return false;
        }

        // Only can delete if I am a coordinator or my id is the responder id
        return $user->hasRole(RoleEnum::COORDINATOR->value) || 
               $user->id === $participationRequest->responder_id;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // No additional validation rules needed for deletion
        ];
    }
}
