<?php

namespace App\Http\Resources\V1\ResponderType;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\V1\EmergencyType\EmergencyTypeResource;

class ResponderTypeResource extends JsonResource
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
            'name' => $this->name,
            'description' => $this->description,
            'emergency_type' => $this->relationLoaded('emergencyType') 
                ? EmergencyTypeResource::make($this->emergencyType)
                : null,
            'assigned_at' => $this->pivot?->created_at,
        ];
    }
}
