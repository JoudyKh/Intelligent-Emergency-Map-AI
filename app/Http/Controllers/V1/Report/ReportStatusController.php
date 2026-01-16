<?php

namespace App\Http\Controllers\V1\Report;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Report\StoreReportStatusRequest;
use App\Http\Resources\V1\Report\ReportStatusResource;
use App\Models\Report;
use App\Services\V1\Report\ReportStatusService;
use Illuminate\Http\JsonResponse;

class ReportStatusController extends Controller
{
    /**
     * Store a new status for a report
     */
    public function store(StoreReportStatusRequest $request, Report $report, ReportStatusService $statusService): JsonResponse
    {
        $status = $statusService->createStatus(
            $report,
            $request->user(),
            $request->validated('status'),
            $request->validated('notes')
        );

        return response()->json([
            'message' => 'Status updated successfully',
            'data' => new ReportStatusResource($status),
        ], 201);
    }
}
