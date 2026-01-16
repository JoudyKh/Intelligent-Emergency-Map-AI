<?php

namespace App\Http\Resources\V1\Report;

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
        $array = [
            'id' => $this->id,
            'initiator' => $this->initiator,
            'responder' => $this->responder,
            'status' => $this->status,
            'report' => $this->whenLoaded('report', function () {
                return ReportResource::make($this->report);
            }, null),
        ];
        return $array;
    }
}
