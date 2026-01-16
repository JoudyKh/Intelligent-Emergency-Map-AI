<?php

namespace App\Http\Resources\V1\Chat;

use App\Http\Resources\V1\Report\ReportResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResoruce extends JsonResource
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
            'topic' => $this->whenLoaded('topic',function(){
                return  ReportResource::make($this->topic);
            },null),
            'participants' => $this->whenLoaded('participants',function(){
                return  ParticipantResourceCollection::make($this->participants);
            },null),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
