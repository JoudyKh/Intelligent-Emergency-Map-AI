<?php

namespace App\Http\Requests\V1\Report\ParticipationRequest;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Report;
use App\Enums\ReportStatusEnum;
use App\Enums\RequestParticipationStatusEnum;
use App\Models\User;
use Illuminate\Validation\Rule;
use App\Models\ParticipationRequest;
class SendParticipationRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;

    public function prepareForValidation(): void
    {
        $user = $this->user(); // authenticated user
        // $report = $this->route('report');

        // Check if the user is responder (not coordinator)
        if ($user && !$user->hasRole('coordinator') && $user->hasRole('responder')) {
            $this->merge([
                'responder_id' => $user->id,
            ]);
            return; // no need to check further
        }

        // If a participation request already exists for this report, reuse its responder_id
        // if ($report) {
        //     $existingRequest = \App\Models\ParticipationRequest::where('report_id', $report->id)->first();
        //     if ($existingRequest) {
        //         $this->merge([
        //             'responder_id' => $existingRequest->responder_id,
        //         ]);
        //     }
        // }
    }


    public function authorize(): bool
    {
        // Get the authenticated user
        $user = $this->user();

        // Retrieve the report based on the route parameter
        $report = Report::where('id', $this->route('report')->id)->first();

        // Check if the report exists or if its latest status is closed, deleted, or resolved
        if (
            !$report || in_array($report->latestStatus?->status?->value, [
                ReportStatusEnum::CLOSED->value,
                ReportStatusEnum::DELETED->value,
                ReportStatusEnum::RESOLVED->value
            ])
        ) {
            return false;
        }

        // Check if the user has the required role
        if ($user && $user->roles->pluck('name')->intersect(['coordinator', 'responder'])->isNotEmpty()) {
            return true;
        }
        return false; // Deny access if not authorized
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->user(); // Get the authenticated user
        $report = Report::where('id', $this->route('report')->id)->first();

        return [
            'responder_id' => [
                'required',
                'integer',
                //Rule::requiredIf($user && $user->hasRole('coordinator')), // Make required if the user is a coordinator
                'exists:users,id', // Ensure the user exists in the users table
                function ($attribute, $value, $fail) {
                    $user = User::find($value);
                    if ($user && !$user->hasRole('responder')) {
                        $fail('The selected responder must have a responder role.');
                        return;
                    }
                },
            ],
            'status' => [
                'string',
                Rule::in(RequestParticipationStatusEnum::all()),
                function ($attribute, $value, $fail) use ($user,$report) {

                    // $participationRequest = ParticipationRequest::where('report_id', $report->id)->first();

                    // // Coordinators can always cancel
                    // if ($user && $user->hasRole('coordinator')) {
                    //     if (
                    //         $participationRequest &&
                    //         $participationRequest->initiator_id !== $participationRequest->responder_id
                    //         && $value != RequestParticipationStatusEnum::CANCELLED->value
                    //     ) {
                    //         return $fail("As coordinator, you can only set status to 'cancelled'.");
                    //     }
                    //     return; // ✅ skip further validation
                    // }

                    // For non-coordinators, check if they are part of the request
                    $participationRequest = ParticipationRequest::where('report_id', $report->id)
                        ->where(function ($q) use ($user) {
                        $q->where('initiator_id', $user->id)
                            ->orWhere('responder_id', $user->id);
                    })->first();

                    if (!$participationRequest) {
                        return $fail("You are not part of this participation request.");
                    }

                    $initiatorId = $participationRequest->initiator_id;
                    $responderId = $participationRequest->responder_id;

                    // Case 1: initiator == responder
                    if ($initiatorId === $responderId && $initiatorId === $user->id) {
                        if ($value !== RequestParticipationStatusEnum::CANCELLED->value) {
                            return $fail("Since you are both initiator and responder, you can only set status to 'cancelled'.");
                        }
                    }
                    // Case 2: initiator only
                    elseif ($initiatorId === $user->id) {
                        if ($value !== RequestParticipationStatusEnum::CANCELLED->value) {
                            return $fail("As initiator, you can only set status to 'cancelled'.");
                        }
                    }
                    // Case 3: responder only
                    elseif ($responderId === $user->id) {
                        if (
                            !in_array($value, [
                                RequestParticipationStatusEnum::ACCEPT->value,
                                RequestParticipationStatusEnum::REJECT->value,
                                RequestParticipationStatusEnum::CANCELLED->value,
                            ])
                        ) {
                            return $fail("As responder, you can only set status to 'accept', 'reject' or 'cancelled'.");
                        }
                    }
                },
            ],
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'responder_id.required_if' => 'the responder id is required when coordinator want to send request',
            'status.in' => 'The selected status is not allowed for your role.',
        ];
    }
}
