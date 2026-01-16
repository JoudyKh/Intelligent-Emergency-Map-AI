<?php

namespace App\Http\Resources\V1\Phone;

use App\Enums\PhoneTypeEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\AbstractPaginator;

class PhoneResourceCollection extends ResourceCollection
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
            $parsedPhone = parsePhoneNumber($item->number);
            
            return [
                'id' => $item->id,
                'phone_number' => $item->number,
                'raw_number' => $parsedPhone['raw_number'],
                'code_number' => $parsedPhone['code_number'],
                'country_flag' => getCountryFlagFromPhone($item->number),
                'type' => $item->type,
                'is_primary' => $item->type === PhoneTypeEnum::AUTH->value,
                'verified_at' => $item->verified_at,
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
