<?php

namespace App\Services\V1\Report;
use App\Http\Requests\V1\Report\ParticipationRequest\SendParticipationRequest;
use App\Models\Report;
use Illuminate\Support\Facades\DB;
use App\Models\ParticipationRequest;
use App\Enums\RequestParticipationStatusEnum;
use App\Http\Resources\V1\Report\ReportResource;
use App\Services\V1\Chat\ParticipantService;
use App\Http\Resources\V1\Report\ParticipationRequestResource;
use App\Services\V1\Report\ReportStatusService;
use App\Enums\ReportStatusEnum;
use App\Models\User;

class ParticipationRequestService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private ParticipantService $participantService, private ReportStatusService $reportStatusService)
    {
        //
    }

    public function UpdatetOrCreate(sendParticipationRequest $request, Report $report)
    {
        $user = auth()->user();
        $data = $request->validated();
        return DB::transaction(function () use ($report, $data, $user) {
            // Check if responder already has a participation request for this report
            $existingRequest = ParticipationRequest::where('report_id', $report->id)
                ->where('responder_id', $data['responder_id'] ?? $user->id)
                ->first();

            if ($existingRequest) {
                // Update existing request instead of creating a new one
                $existingRequest->update([
                    'status' => $data['status'] ?? $existingRequest->status,
                ]);
                $participationRequest = $existingRequest;
            } else {
                // Create new one
                $participationRequest = ParticipationRequest::create([
                    'initiator_id' => $user->id,
                    'responder_id' => $data['responder_id'] ?? $user->id,
                    'report_id' => $report->id,
                    'status' => $data['status'] ?? RequestParticipationStatusEnum::PENDING->value,
                ]);
            }

            // Business logic after create/update
            if ($participationRequest->status == RequestParticipationStatusEnum::ACCEPT->value) {
                $this->participantService->createOrFirstParticipant(
                    $report->conversation,
                    $participationRequest->responder
                );
                // ✅ Also update report status to "in_resolve"
                $this->reportStatusService->createStatus(
                    $report,
                    $user,  // auth user is the one making this action
                    ReportStatusEnum::IN_RESOLVE->value,
                    'Auto-updated when participation was accepted'
                );
            }

            if (
                in_array($participationRequest->status, [
                    RequestParticipationStatusEnum::REJECT->value,
                    RequestParticipationStatusEnum::CANCELLED->value,
                ])
            ) {
                $this->participantService->deleteParticipant($report->conversation, $participationRequest->responder);
                $participationRequest->delete();
                return true;
            }
            $participationRequest->load(['report', 'initiator', 'responder']);

            return ParticipationRequestResource::make($participationRequest);
        });
    }

    // public function getRequests($report = null)
    // {
    //     $user = auth()->user();

    //     // Start base query
    //     $requests = ParticipationRequest::query()->with('report');

    //     // Apply report filter if provided
    //     if ($report) {
    //         $requests->where('report_id', $report->id ?? $report);
    //     }

    //     // Coordinator → can see all requests
    //     if ($user && $user->hasRole('coordinator')) {
    //         $requests = $requests->get();
    //     }
    //     // Responder → can only see their own requests
    //     elseif ($user && $user->hasRole('responder')) {
    //         $requests = $requests->where('responder_id', $user->id)->get();
    //     }
    //     // Default → return empty
    //     else {
    //         $requests = collect();
    //     }

    //     return ParticipationRequestResource::collection($requests);
    // }

    /**
     * Get all participation requests with filters
     */
    public function getAll($options, User $user)
    {
        $query = ParticipationRequest::with(['initiator', 'responder', 'report'])
            ->filters($options['filters'] ?? []);

        // Apply role-based filtering
        if ($user) {
            if ($user->hasRole('coordinator')) {
                // Coordinators can see all requests
                $query = $query;
            } elseif ($user->hasRole('responder')) {
                // Responders can only see their own requests
                $query = $query->where('responder_id', $user->id);
            } else {
                // Other roles see nothing
                return collect();
            }
        } else {
            return collect();
        }

        // Return all results without pagination by default
        return $query->get();
    }

    /**
     * Store a new participation request
     */
    public function store($data, User $user, Report $report)
    {
        return DB::transaction(function() use ($data, $user,$report) {
            $data['initiator_id'] = $user->id;
            $data['responder_id'] ?? $user->id;
            $data['report_id'] = $report->id;
            $data['status'] = RequestParticipationStatusEnum::PENDING->value;
            return ParticipationRequest::create($data);
        });
    }

    /**
     * Update an existing participation request
     */
    public function update(ParticipationRequest $participationRequest, array $data)
    {
        $user = auth()->user();
        return DB::transaction(function() use ($participationRequest, $data,$user) {
            $participationRequest->update($data);


               if ($participationRequest->status == RequestParticipationStatusEnum::ACCEPT->value) {
                $this->participantService->createOrFirstParticipant(
                    $participationRequest->report->conversation,
                    $participationRequest->responder
                );
                // ✅ Also update report status to "in_resolve"
                $this->reportStatusService->createStatus(
                    $participationRequest->report,
                    $user,  // auth user is the one making this action
                    ReportStatusEnum::IN_RESOLVE->value,
                    'Auto-updated when participation was accepted'
                );
            }

            if (
                in_array($participationRequest->status, [
                    RequestParticipationStatusEnum::REJECT->value,
                    RequestParticipationStatusEnum::CANCELLED->value,
                ])
            ) {
                $this->participantService->deleteParticipant($participationRequest->report->conversation, $participationRequest->responder);
                $participationRequest->delete();
                return null;
            }
            return $participationRequest->fresh();
        });
    }

    // /**
    //  * Delete a participation request
    //  */
    // public function destroy(ParticipationRequest $participationRequest)
    // {
    //     return DB::transaction(function() use ($participationRequest) {
    //         return $participationRequest->delete();
    //     });
    // }

}
