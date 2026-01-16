<?php

namespace App\Http\Controllers\V1\Report;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\ParticipationRequest\DeleteParticipationRequestRequest;
use App\Http\Requests\V1\ParticipationRequest\GetAllParticipationRequestRequest;
use App\Http\Requests\V1\ParticipationRequest\StoreParticipationRequestRequest;
use App\Http\Requests\V1\ParticipationRequest\UpdateParticipationRequestRequest;
use Illuminate\Http\Request;
use App\Services\V1\Report\ParticipationRequestService;
use App\Http\Requests\V1\Report\ParticipationRequest\SendParticipationRequest;
use App\Http\Resources\ParticipationRequest\ParticipationRequestResource;
use App\Http\Resources\ParticipationRequest\ParticipationRequestResourceCollection;
use App\Models\ParticipationRequest;
use App\Models\Report;
use Illuminate\Http\JsonResponse;

class ParticipationRequestController extends Controller
{
    public function __construct(private ParticipationRequestService $participationRequestService)
    {
    }

    public function index(GetAllParticipationRequestRequest $request)
    {
        $participationRequests = $this->participationRequestService->getAll($request->validated(), auth('sanctum')->user() ?? null);

        return response()->success([
            'participation_requests' => ParticipationRequestResourceCollection::make($participationRequests),
        ]);
    }

    public function store(StoreParticipationRequestRequest $request, Report $report)
    {
        $participationRequest = $this->participationRequestService->store($request->validated(), $request->user('sanctum'), $report);

        return response()->success([
            'participation_request' => ParticipationRequestResource::make($participationRequest->load(['report', 'initiator', 'responder'])),
        ]);
    }

    public function update(ParticipationRequest $participationRequest, UpdateParticipationRequestRequest $request)
    {
        $participationRequest = $this->participationRequestService->update($participationRequest, $request->validated());
        if (!$participationRequest) {
            return response()->success([
                'message' => 'Participation request deleted successfully',
            ]);
        }
        return response()->success([
            'participation_request' => ParticipationRequestResource::make($participationRequest->load(['report', 'initiator', 'responder'])),
        ]);
    }

    // public function destroy(ParticipationRequest $participationRequest , DeleteParticipationRequestRequest $request)
    // {
    //     $participationRequest = $this->participationRequestService->destroy($participationRequest);

    //     return response()->success();
    // }

    //         public function UpdateOrCreate(SendParticipationRequest $request, Report $report): JsonResponse
// {
//        return response()->json([
//             'message' => 'request processed successfully',
//             'data' => $this->participationRequestService->UpdatetOrCreate($request, $report),
//         ], 200);

    // }
//     public function getRequests($report = null): JsonResponse
// {
//     return response()->json([
//             'message' => 'success',
//             'data' => $this->participationRequestService->getRequests($report),
//         ], 200);

    // }
}
