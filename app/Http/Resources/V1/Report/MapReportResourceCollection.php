<?php

namespace App\Http\Resources\V1\Report;

use App\Http\Resources\V1\Chat\MiniConversationResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\AbstractPaginator;

class MapReportResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        // Transform the collection items with minimal data for map
        $data = $this->collection->map(function ($item) {
            // Decode latest state data if it exists
            $latestStateData = null;
            if (isset($item->latest_state_data)) {
                $latestStateData = is_string($item->latest_state_data)
                    ? json_decode($item->latest_state_data, true)
                    : $item->latest_state_data;
            }

            // Decode latest location data if it exists
            $latestLocationData = null;
            if (isset($item->latest_location_data)) {
                $latestLocationData = is_string($item->latest_location_data)
                    ? json_decode($item->latest_location_data, true)
                    : $item->latest_location_data;
            }

            $responseData = [
                'id' => $item->id,
                'initiator_id' => $item->initiator_id,
                'created_at' => $item->created_at,
                'conversation' => ($item->relationLoaded('conversation') ? MiniConversationResource::make($item->conversation) : null),

                // Location data
                'location' => null,
                // State data from latest state
                'state' => null,
                'latest_status' => ReportStatusResource::make($item->latestStatus),
                'participation_requests' => ParticipationRequestResource::collection($item->participationRequests()->get())

            ];

            if ($latestLocationData) {
                $responseData['location'] = [
                    'lat' => $latestLocationData['lat'] ?? null,
                    'lon' => $latestLocationData['lon'] ?? null,
                    'address' => $latestLocationData['address'] ?? null,
                ];
            }

            if ($latestStateData) {
                $responseData['state'] = [
                    'report' => isset($latestStateData['report']) && is_string($latestStateData['report']) ? json_decode($latestStateData['report'], true) : ($latestStateData['report'] ?? null),
                    'severity' => $latestStateData['severity'] ?? null,
                    'emergency_type' => $latestStateData['emergency_type'] ?? null,
                    'emergency_sub_type' => $latestStateData['emergency_sub_type'] ?? null,
                    'status' => $latestStateData['status'] ?? null,
                    'priority' => $latestStateData['priority'] ?? null,
                    'assigned' => $latestStateData['assigned'] ?? null,
                ];
            }

            // Handle distance if it exists
            if (isset($item->distance)) {
                $distance = (float) $item->distance;
                // Show in kilometers
                $responseData['distance'] = round($distance, 2) . ' km';
            } else {
                $responseData['distance'] = null;
            }

            return $responseData;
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
