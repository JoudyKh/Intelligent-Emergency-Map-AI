<?php

namespace App\Http\Resources\V1\User;

use App\Http\Resources\V1\Phone\PhoneResource;
use App\Http\Resources\V1\Utils\MediaResource;
use App\Http\Resources\V1\Role\RoleResourceCollection;
use App\Http\Resources\V1\Location\LocationResource;
use App\Http\Resources\V1\ResponderType\ResponderTypeResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\AbstractPaginator;
use App\Http\Resources\V1\Report\ParticipationRequestResource;

class UserResourceCollection extends ResourceCollection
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
            $userData = [
                'responder_type' => $item->relationLoaded('responderType')
                    ? ResponderTypeResource::make($item->responderType)
                    : null,
                'id' => $item->id,
                'name' => $item->name,
                'auth_phone' => $item->relationLoaded('authPhone')
                    ? PhoneResource::make($item->authPhone)
                    : null,
                'profile_image' => $item->relationLoaded('media') && $item->hasMedia('profile_image')
                    ? MediaResource::make($item->getFirstMedia('profile_image'))
                    : null,
                'roles' => $item->relationLoaded('roles')
                    ? RoleResourceCollection::make($item->roles)
                    : null,
                'location' => $item->relationLoaded('location')
                    ? LocationResource::make($item->location)
                    : null,
                'participation_requests' => participationRequestResource::collection($item->participationRequests()->with('report')->get())
            ];

            // Add distance if calculated (from location filtering)
            if (isset($item->distance)) {
                $userData['distance'] = round($item->distance, 2); // Round to 2 decimal places
            }

            return $userData;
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
