<?php

namespace App\Services\V1\Report;

use App\Enums\ReportStatusEnum;
use App\Enums\RoleEnum;
use App\Models\Report;
use App\Models\ReportStatus;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReportStatusService
{
    /**
     * Create a new status for a report
     */
    public function createStatus(Report $report, User $user, string $status, ?string $notes = null): ReportStatus
    {
        return DB::transaction(function () use ($report, $user, $status, $notes) {
            $reportStatus = ReportStatus::create([
                'report_id' => $report->id,
                'status' => $status,
                'created_by' => $user->id,
                'notes' => $notes,
            ]);
             if (in_array($status, [ReportStatusEnum::CLOSED->value, ReportStatusEnum::DELETED->value])) {
            $report->participationRequests()->delete();
        }

        return $reportStatus;
        });
    }

    /**
     * Create initial status for a new report (bypasses transition validation)
     */
    public function createInitialStatus(Report $report, User $user, ?string $notes = null): ReportStatus
    {
        return DB::transaction(function () use ($report, $user, $notes) {
            return ReportStatus::create([
                'report_id' => $report->id,
                'status' => ReportStatusEnum::SUBMITTED->value,
                'created_by' => $user->id,
                'notes' => $notes ?? 'Report submitted',
            ]);
        });
    }

    /**
     * Get allowed statuses for a user role
     */
    public function getAllowedStatusesForUser(User $user): array
    {
        $userRole = RoleEnum::from($user->role);
        return ReportStatusEnum::getAllowedStatusesForRole($userRole);
    }

    /**
     * Get allowed status transitions for a user role from current status
     */
    public function getAllowedTransitionsForUser(User $user, Report $report): array
    {
        $userRole = RoleEnum::from($user->role);
        $currentStatus = $report->latestStatus?->status?->value ?? ReportStatusEnum::SUBMITTED->value;

        $allowedTransitions = ReportStatusEnum::getAllowedTransitionsForRole($userRole);

        return $allowedTransitions[$currentStatus] ?? [];
    }
}
