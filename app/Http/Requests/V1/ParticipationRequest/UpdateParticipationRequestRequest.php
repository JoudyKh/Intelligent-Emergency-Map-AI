<?php

namespace App\Http\Requests\V1\ParticipationRequest;

use App\Enums\ReportStatusEnum;
use App\Enums\RequestParticipationStatusEnum;
use App\Enums\RoleEnum;
use App\Models\ParticipationRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateParticipationRequestRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;
    public ParticipationRequest $participationRequest;

    public function prepareForValidation(): void
    {
        $this->participationRequest = $this->route('participationRequest');
        $this->user = auth('sanctum')->user();
    }

    public function authorize(): bool
    {

        if (!$this->user) {
            return false;
        }

        // Check if the report is still active
        if (
            $this->participationRequest->report->latestStatus &&
            in_array($this->participationRequest->report->latestStatus->status->value, [
                ReportStatusEnum::CLOSED->value,
                ReportStatusEnum::DELETED->value,
                ReportStatusEnum::RESOLVED->value
            ])
        ) {
            return false;
        }

        // If initiator_id same as responder_id then the responder requested himself
        // Only coordinator can change status in this case
        // if ($this->participationRequest->initiator_id === $this->participationRequest->responder_id) {
        //     return $user->hasRole(RoleEnum::COORDINATOR->value);
        // }

        // Otherwise, can update if I am coordinator or my id === responder_id
        return $this->user->hasRole(RoleEnum::COORDINATOR->value) ||
            (
                $this->user->hasRole(RoleEnum::RESPONDER->value) &&
                $this->user->id === $this->participationRequest->responder_id

            );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([
                    RequestParticipationStatusEnum::ACCEPT->value,
                    RequestParticipationStatusEnum::REJECT->value,
                    RequestParticipationStatusEnum::CANCELLED->value,
                ]),
                function ($attribute, $value, $fail) {
                    // Can only update if current status is pending
                    if ($this->participationRequest->status !== RequestParticipationStatusEnum::PENDING->value) {
                        $fail('Can only update participation requests with pending status.');
                        return;
                    }
                    if (
                        $this->user->hasRole('coordinator')
                        && $this->participationRequest->initiator_id !== $this->participationRequest->responder_id
                        && $value != RequestParticipationStatusEnum::CANCELLED->value
                    ) {
                        $fail("As coordinator, you can only set status to 'cancelled'.");
                        return;
                    }
                    $initiatorId = $this->participationRequest->initiator_id;
                    $responderId = $this->participationRequest->responder_id;
                    if (
                        $initiatorId === $responderId && $initiatorId === $this->user->id
                        && $value != RequestParticipationStatusEnum::CANCELLED->value
                    ) {
                        $fail("You can only set status to 'cancelled'.");
                        return;
                    }
                    elseif (
                            !in_array($value, [
                                RequestParticipationStatusEnum::ACCEPT->value,
                                RequestParticipationStatusEnum::REJECT->value,
                                RequestParticipationStatusEnum::CANCELLED->value,
                            ])
                        ) {
                            return $fail("You can only set status to 'accept', 'reject' or 'cancelled'.");
                        }
                }
            ],
        ];
    }
}
