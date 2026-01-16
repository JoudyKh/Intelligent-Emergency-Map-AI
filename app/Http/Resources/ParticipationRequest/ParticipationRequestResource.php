<?php

namespace App\Http\Resources\ParticipationRequest;

use App\Http\Resources\V1\User\UserResource;
use App\Http\Resources\V1\Report\ReportResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParticipationRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'initiator_id' => $this->initiator_id,
            'responder_id' => $this->responder_id,
            'report_id' => $this->report_id,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'initiator' => $this->whenLoaded('initiator', function() {
                return UserResource::make($this->initiator);
            }),
            'responder' => $this->whenLoaded('responder', function() {
                return UserResource::make($this->responder);
            }),
            'report' => $this->whenLoaded('report', function() {
                return ReportResource::make($this->report);
            }),
        ];
    }
}
