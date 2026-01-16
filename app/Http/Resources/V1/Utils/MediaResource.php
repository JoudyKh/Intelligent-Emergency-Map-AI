<?php

namespace App\Http\Resources\V1\Utils;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Pagination\AbstractPaginator
     */
    public static function collection($data)
    {
        /*
        This simply checks if the given data is and instance of Laravel's paginator classes
         and if it is,
        it just modifies the underlying collection and returns the same paginator instance
        */
        if (is_a($data, \Illuminate\Pagination\AbstractPaginator::class)) {
            $data->setCollection(
                $data->getCollection()->map(function ($listing) {
                    return new static($listing);
                })
            );
            return $data;
        }

        return parent::collection($data);
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            // 'uuid' => $this->uuid,
            // 'collection_name' => $this->collection_name,
            'name' => $this->name,
            //'file_name' => $this->file_name,
            'mime_type' => $this->mime_type,
            //'size' => $this->size,
            //'order_column' => $this->order_column,
            //'created_at' => $this->created_at,
            //'original_url' => $this->original_url,
            //'preview_url' => $this->preview_url,
            'public_path' => $this->original_url,
            'conversions' =>  [
                'thumb' => $this->hasGeneratedConversion('thumb') ? $this->getUrl('thumb') : null,
                'medium' => $this->hasGeneratedConversion('medium') ? $this->getUrl('medium') : null,
            ],
        ];
    }
}
