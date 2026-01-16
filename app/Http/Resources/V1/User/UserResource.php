<?php

namespace App\Http\Resources\V1\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\V1\Phone\PhoneResource;
use App\Http\Resources\V1\Utils\MediaResource;
use App\Http\Resources\V1\Role\RoleResourceCollection;
use App\Http\Resources\V1\ResponderType\ResponderTypeResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'auth_phone' => $this->relationLoaded('authPhone')
                ? PhoneResource::make($this->authPhone)
                : null,
            'profile_image' => $this->relationLoaded('media') && $this->hasMedia('profile_image')
                ? MediaResource::make($this->getFirstMedia('profile_image'))
                : null,
            'roles' => $this->relationLoaded('roles')
                ? RoleResourceCollection::make($this->roles)
                : null,
            'responder_type' => $this->relationLoaded('responderType')
                ? ResponderTypeResource::make($this->responderType)
                : null,
        ];

        return $data;    
    }
}
