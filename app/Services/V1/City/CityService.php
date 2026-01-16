<?php

namespace App\Services\V1\City;

use App\Models\City;

class CityService
{
    public function getAll()
    {
        return City::withCount(['civilEmergencies'])->get();
    }
}
