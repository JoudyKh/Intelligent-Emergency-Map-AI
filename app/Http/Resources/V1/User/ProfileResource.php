<?php

namespace App\Http\Resources\V1\User;

use App\Models\Admin;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\V1\Phone\PhoneResourceCollection;
use App\Http\Resources\V1\Interest\InterestResourceCollection;
use App\Http\Resources\V1\Country\CountryResource;
use App\Http\Resources\V1\Nationality\NationalityResource;
use App\Http\Resources\V1\Phone\PhoneResource;
use App\Http\Resources\V1\Utils\MediaResource;
use App\Http\Resources\V1\Role\RoleResourceCollection;

class ProfileResource extends JsonResource
{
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
        ];

        return $data;
    }
}
