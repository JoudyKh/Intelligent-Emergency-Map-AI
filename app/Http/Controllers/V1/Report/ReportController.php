<?php

namespace App\Http\Controllers\V1\Report;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Report\GetAllReportRequest;
use App\Http\Resources\V1\Report\ReportResourceCollection;
use App\Http\Resources\V1\Report\MapReportResourceCollection;
use App\Services\V1\Report\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(private ReportService $reportService){}
    
    public function index(GetAllReportRequest $request)
    {
        $reports = $this->reportService->getAll($request->validated());

        // Check if map_list parameter is true
        if ($request->boolean('map_list')) {
            return response()->success([
                'reports' => MapReportResourceCollection::make($reports),
            ]);
        }

        return response()->success([
            'reports' => ReportResourceCollection::make($reports),
        ]);
    }
}
