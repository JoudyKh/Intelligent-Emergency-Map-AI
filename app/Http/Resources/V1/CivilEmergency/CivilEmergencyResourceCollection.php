<?php

namespace App\Http\Resources\V1\CivilEmergency;

use App\Http\Resources\V1\City\CityResource;
use App\Http\Resources\V1\CivilEmergencyType\CivilEmergencyTypeResource;
use App\Http\Resources\V1\User\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\AbstractPaginator;
use App\Http\Resources\V1\Utils\MediaResource;

class CivilEmergencyResourceCollection extends ResourceCollection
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
            return [
                // Add your resource fields here
                'id' => $item->id,
                'title' => $item->title,
                'civil_emergency_type' => $item->relationLoaded('civilEmergencyType') ? CivilEmergencyTypeResource::make($item->civilEmergencyType) : null,
                'city' => $item->relationLoaded('city') ? CityResource::make($item->city) : null,
                'initiator' => $item->relationLoaded('user') ? UserResource::make($item->user) : null,
                'priority' => $item->priority,
                'images' => $item->relationLoaded('media')
                    ? MediaResource::collection($item->getMedia('images'))
                    : null,
                'created_at' => $item->created_at,
            ];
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
