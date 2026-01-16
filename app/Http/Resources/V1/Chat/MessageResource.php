<?php

namespace App\Http\Resources\V1\Chat;

use App\Http\Resources\V1\Chat\ParticipantResource;
use App\Http\Resources\V1\Location\LocationResource;
use App\Http\Resources\V1\Chat\ConversationResoruce;
use App\Http\Resources\V1\Utils\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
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
            'text' => $this->text,
            'voice_record_text' => $this->voice_record_text,
            'voice_record' => ($this->relationLoaded('media') && $this->hasMedia('voice_record')) ? 
            MediaResource::make($this->getFirstMedia('voice_record')) : null,
            'sender' => $this->whenLoaded('sender',function(){
                return  ParticipantResource::make($this->sender);
            },null),
            'conversation' => $this->whenLoaded('conversation',function(){
                return  ConversationResoruce::make($this->conversation);
            },null),
            'location' => $this->whenLoaded('location',function(){
                return LocationResource::make($this->location);
            },null),
            'state' => $this->whenLoaded('state', function() {
                return [
                    'has_state' => $this->hasState(),
                    'emergency_type' => $this->state?->emergency_type,
                    'emergency_sub_type' => $this->state?->emergency_sub_type,
                    'severity' => $this->state?->severity,
                    'missing_info' => $this->state?->missing_info,
                    'report' => $this->state?->report,
                    'json' => $this->state?->json,
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
