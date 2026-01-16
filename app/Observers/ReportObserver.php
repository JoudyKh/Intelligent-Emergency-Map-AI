<?php

namespace App\Observers;

use App\Models\Report;
use App\Models\User;
use App\Services\V1\Report\ReportStatusService;

class ReportObserver
{
    /**
     * Handle the Report "created" event.
     */
    public function created(Report $report): void
    {
        // Get the user who initiated the report
        $user = User::find($report->initiator_id);
        
        if ($user) {
            // Use the ReportStatusService to create initial status
            $statusService = app(ReportStatusService::class);
            $statusService->createInitialStatus(
                $report,
                $user,
                'Report submitted'
            );
        }
    }

    /**
     * Handle the Report "updated" event.
     */
    public function updated(Report $report): void
    {
        //
    }

    /**
     * Handle the Report "deleted" event.
     */
    public function deleted(Report $report): void
    {
        //
    }

    /**
     * Handle the Report "restored" event.
     */
    public function restored(Report $report): void
    {
        //
    }

    /**
     * Handle the Report "force deleted" event.
     */
    public function forceDeleted(Report $report): void
    {
        //
    }
}
