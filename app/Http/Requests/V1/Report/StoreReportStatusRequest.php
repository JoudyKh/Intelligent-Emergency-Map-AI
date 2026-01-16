<?php

namespace App\Http\Requests\V1\Report;

use App\Enums\ReportStatusEnum;
use App\Enums\RoleEnum;
use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class StoreReportStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        $report = Report::where('id', $this->route('report')->id)->first();
        if (!$report) {
            return false;
        }

        $newStatus = $this->input('status');
        $currentStatus = $report->latestStatus?->status?->value ?? ReportStatusEnum::SUBMITTED->value;


        return $user->roles->some(function ($role) use ($currentStatus, $newStatus) {
            // Convert the string role from the database to a RoleEnum instance.
            // The `try...catch` block handles potential ValueErrors for invalid role strings.
            try {
                $userRoleEnum = RoleEnum::from($role->name);
            } catch (\ValueError $e) {
                // Log the error or handle it as a security concern.
                return false;
            }

            // Check if this specific role allows the status transition.
            return ReportStatusEnum::isTransitionAllowed($userRoleEnum, $currentStatus, $newStatus);
        });


    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $user = $this->user();
        $userRoles = $user->roles;
        $allowedStatuses = [];
        foreach ($userRoles as $userRole) {
            $userRoleEnum = RoleEnum::from($userRole->name);
            $allowedStatuses = ReportStatusEnum::getAllowedStatusesForRole($userRoleEnum);

        }
        $statusValues = array_map(fn($status) => $status->value, $allowedStatuses);



        return [
            'status' => [
                'required',
                'string',
                Rule::in($statusValues),
            ],
            'notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'status.in' => 'The selected status is not allowed for your role.',
        ];
    }
}
