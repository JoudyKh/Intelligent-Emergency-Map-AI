<?php

namespace App\Http\Requests\V1\ParticipationRequest;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\ReportStatusEnum;
use App\Enums\RequestParticipationStatusEnum;
use App\Models\Report;
use App\Models\ParticipationRequest;

class StoreParticipationRequestRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;
    public User $user;

    public function prepareForValidation(): void
    {
        $this->user = auth('sanctum')->user();

        // Check if the user is responder (not coordinator)
        if ($this->user && !$this->user->hasRole('coordinator') && $this->user->hasRole('responder')) {
            $this->merge([
                'responder_id' => $this->user->id,
            ]);
            return; // no need to check further
        }

    }

    public function authorize(): bool
    {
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

        return
            $this->user->hasRole(RoleEnum::COORDINATOR->value)
            ||
            (
                $this->user->id === $this->input('responder_id')
                &&
                $this->user->hasRole(RoleEnum::RESPONDER->value)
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
           'responder_id' => [
            'required',
            'integer',
            function ($attribute, $value, $fail) {
                $user = User::find($value);

                if (!$user) {
                    return $fail("User with id {$value} not found.");
                }

                if (!$user->hasRole(RoleEnum::RESPONDER->value)) {
                    return $fail('User is not a responder.');
                }

                // 🚨 Prevent duplicate participation requests
                $report = $this->route('report'); // bound report model
                if (
                    $report &&
                    ParticipationRequest::where('report_id', $report->id)
                        ->where('responder_id', $value)
                        ->exists()
                ) {
                    return $fail("This responder already has a participation request for this report.");
                }
            },
        ],
            // 'report_id' => [
            //     'required',
            //     'integer',
            //     'exists:reports,id',
            //     function ($attribute, $value, $fail) {
            //         $report = \App\Models\Report::with('latestStatus')->find($value);

            //         if (!$report) {
            //             $fail('Report not found.');
            //             return;
            //         }

            //         if (
            //             $report->latestStatus && in_array($report->latestStatus->status, [
            //                 \App\Enums\ReportStatusEnum::CLOSED->value,
            //                 \App\Enums\ReportStatusEnum::RESOLVED->value,
            //                 \App\Enums\ReportStatusEnum::DELETED->value
            //             ])
            //         ) {
            //             $fail('Cannot create participation request for a closed, resolved, or deleted report.');
            //         }
            //     }
            // ],
            // 'status' => [
            //     'string',
            //     'in:pending,accept,reject,cancelled'
            // ],
        ];
    }
}
