<?php

namespace App\Http\Resources\V1\Phone;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PhoneResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $parsedPhone = parsePhoneNumber($this->number);
        
        return [
            'id' => $this->id,
            'phone_number' => $this->number,
            'raw_number' => $parsedPhone['raw_number'],
            'code_number' => $parsedPhone['code_number'],
            'type' => $this->type,
            'is_primary' => $this->type === 'auth',
            'verified_at' => $this->verified_at,
        ];
    }
}
