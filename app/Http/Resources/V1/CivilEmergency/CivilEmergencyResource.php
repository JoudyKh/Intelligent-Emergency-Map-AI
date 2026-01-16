<?php

namespace App\Http\Resources\V1\CivilEmergency;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\V1\Utils\MediaResource;

class CivilEmergencyResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'civil_emergency_type' => $this->civilEmergencyType,
            'city' => $this->city,
            'initiator' => $this->user,
            'priority' => $this->priority,
            'images' => $this->relationLoaded('media') && $this->hasMedia('images')
                ? MediaResource::collection($this->getMedia('images'))
                : null,
        ];
        return $array;
    }
}
