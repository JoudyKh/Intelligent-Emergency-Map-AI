<?php

namespace App\Http\Resources\V1\Chat;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\V1\Report\ReportResource;
use App\Http\Resources\V1\Chat\ParticipantResourceCollection;
use Illuminate\Pagination\AbstractPaginator;

class ConversationResoruceCollection extends ResourceCollection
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
        $data = $this->collection->map(function($conversation) {
            return [
                'id' => $conversation->id,
                'topic' => $conversation->whenLoaded('topic',function() use ($conversation){
                    return  ReportResource::make($conversation->topic);
                },null),
                'participants' => $conversation->whenLoaded('participants',function() use ($conversation){
                    return  ParticipantResourceCollection::make($conversation->participants);
                },null),
                'created_at' => $conversation->created_at,
                'updated_at' => $conversation->updated_at,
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
