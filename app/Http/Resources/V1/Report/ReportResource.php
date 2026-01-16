<?php

namespace App\Http\Resources\V1\Report;

use App\Http\Resources\V1\Report\ReportStatusResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'initiator' => [
                'id' => $this->initiator->id,
                'name' => $this->initiator->name,
            ],
            'latest_status' => $this->when($this->latestStatus, function () {
                return  ReportStatusResource::make($this->latestStatus);
            },null),
            'latest_state' => $this->when($this->latestState, function () {
                return $this->latestState->json;
            }),
            'latest_location' => $this->when($this->latest_location_data, function () {
                return $this->latest_location_data;
            }),
            'distance' => $this->when(isset($this->distance), function () {
                return $this->distance;
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];

        if($this->latest_state_data){
            $latestStateData = is_string($this->latest_state_data)
                ? json_decode($this->latest_state_data, true)
                : $this->latest_state_data;

            if(isset($latestStateData['report']) && is_string($latestStateData['report'])){
                $data['report'] = json_decode($latestStateData['report'], true);
            }
        }

        return $data;
    }
}
