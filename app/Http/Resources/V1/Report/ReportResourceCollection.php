<?php

namespace App\Http\Resources\V1\Report;

use App\Http\Resources\V1\Chat\MiniConversationResource;
use App\Http\Resources\V1\Report\ReportStatusResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\V1\Report\ParticipationRequestResource;
use App\Http\Resources\V1\User\UserResource;

class ReportResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        // Transform the collection items
        $data = $this->collection->map(function ($item) {
            $reportData = [
                'id' => $item->id,
                'initiator_id' => $item->initiator_id,
                'initiator' => $item->whenLoaded('initiator', function() use ($item) {
                    return UserResource::make($item->initiator);
                }, null),
                'latest_status' => $item->whenLoaded('latestStatus', function() use ($item) {
                    if (!$item->latestStatus) return null;

                    return (new ReportStatusResource($item->latestStatus))->resolve();
                }, null),
                'conversation' => ($item->relationLoaded('conversation') ? MiniConversationResource::make($item->conversation):null),
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
                'participation_requests' => ParticipationRequestResource::collection($item->participationRequests()->get())
            ];

            // Handle latest_state_data if it exists
            if (isset($item->latest_state_data)) {
                $reportData['latest_state_data'] = is_string($item->latest_state_data)
                    ? json_decode($item->latest_state_data, true)
                    : $item->latest_state_data;

                if(isset($reportData['latest_state_data']['json'])){
                    $reportData['latest_state_data']['json'] = json_decode($reportData['latest_state_data']['json'], true);
                }

                if(isset($reportData['latest_state_data']['report']) && is_string($reportData['latest_state_data']['report'])){
                    $reportData['latest_state_data']['report'] = json_decode($reportData['latest_state_data']['report'], true);
                }
            }

            // Handle latest_location_data if it exists
            if (isset($item->latest_location_data)) {
                $reportData['latest_location_data'] = is_string($item->latest_location_data)
                    ? json_decode($item->latest_location_data, true)
                    : $item->latest_location_data;
            }

            // Handle distance if it exists
            if (isset($item->distance)) {
                $distance = (float) $item->distance;
                if ($distance < 1) {
                    // Convert to meters if less than 1 km
                    $reportData['distance'] = round($distance * 1000) . ' m';
                } else {
                    // Show in kilometers
                    $reportData['distance'] = round($distance, 2) . ' km';
                }
            } else {
                $reportData['distance'] = null;
            }

            return $reportData;
        });

        // Check if the resource is paginated
        if ($this->resource instanceof AbstractPaginator) {
            return [
                'data' => $data,
                'links' => [
                    'first' => $this->url(1),
                    'last' => $this->url($this->lastPage()),
                    'prev' => $this->previousPageUrl(),
                    'next' => $this->nextPageUrl(),
                ],
                'meta' => [
                    'current_page' => $this->currentPage(),
                    'from' => $this->firstItem(),
                    'last_page' => $this->lastPage(),
                    'path' => $this->path(),
                    'per_page' => $this->perPage(),
                    'to' => $this->lastItem(),
                    'total' => $this->total(),
                ]
            ];
        }

        // Return simple array for non-paginated collections
        return $data->all();
    }
}
