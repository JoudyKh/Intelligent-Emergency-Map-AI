<?php

namespace App\Services\V1\CivilEmergencyType;

use App\Models\CivilEmergencyType;

class CivilEmergencyTypeService
{
    public function getAll()
    {
        return CivilEmergencyType::withCount(['civilEmergencies'])->get();
    }
}
