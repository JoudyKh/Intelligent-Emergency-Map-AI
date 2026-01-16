<?php

namespace App\Http\Resources\V1\Report;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportStatusResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'status_display' => $this->status->getDisplayName(),
            'status_color' => $this->status->getColor(),
            'notes' => $this->notes,
            'created_by' => $this->when($this->relationLoaded('createdBy'), function() {
                return [
                    'id' => $this->createdBy->id,
                    'name' => $this->createdBy->name,
                ];
            }),
            'created_at' => $this->created_at,
        ];
    }
}
