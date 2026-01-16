<?php

namespace App\Http\Controllers\V1\CivilEmergencyType;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\V1\CivilEmergencyType\CivilEmergencyTypeService;
use App\Http\Resources\V1\CivilEmergencyType\CivilEmergencyTypeResourceCollection;

class CivilEmergencyTypeController extends Controller
{
    public function __construct(private CivilEmergencyTypeService $civilEmergencyTypeService){}

    public function index(Request $request)
    {
        $civilEmergencyTypes = $this->civilEmergencyTypeService->getAll();

        return response()->success([
            'civil_emergency_types' => CivilEmergencyTypeResourceCollection::make($civilEmergencyTypes),
        ]);
    }
}
