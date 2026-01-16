<?php

namespace App\Http\Controllers\V1\CivilEmergency;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\CivilEmergency\DeleteCivilEmergencyRequest;
use App\Models\CivilEmergency;
use Illuminate\Http\Request;
use App\Http\Requests\V1\CivilEmergency\GetAllCivilEmergencyRequest;
use App\Http\Requests\V1\CivilEmergency\StoreCivilEmergencyRequest;
use App\Http\Requests\V1\CivilEmergency\UpdateCivilEmergencyRequest;
use App\Http\Resources\V1\CivilEmergency\CivilEmergencyResource;
use App\Http\Resources\V1\CivilEmergency\CivilEmergencyResourceCollection;
use App\Services\V1\CivilEmergency\CivilEmergencyService;

class CivilEmergencyController extends Controller
{
    public function __construct(private CivilEmergencyService $civilEmergencyService)
    {
    }

    public function index(GetAllCivilEmergencyRequest $request)
    {
        $civilEmergencies = $this->civilEmergencyService->getAll($request->validated(), auth('sanctum')->user() ?? null);

        return response()->success([
            'civil_emergencies' => CivilEmergencyResourceCollection::make($civilEmergencies),
        ]);
    }

    public function show(CivilEmergency $civilEmergency)
    {
        $emergency = $this->civilEmergencyService->show($civilEmergency);
        return response()->success([
            'civil_emergency' => CivilEmergencyResource::make($emergency),
        ]);
    }

    public function store(StoreCivilEmergencyRequest $request)
    {
        $civilEmergency = $this->civilEmergencyService->store($request->validated(), $request->user('sanctum'));

        return response()->success([
            'civil_emergency' => CivilEmergencyResource::make($civilEmergency),
        ]);
    }

    public function update(CivilEmergency $civilEmergency, UpdateCivilEmergencyRequest $request)
    {
        $civilEmergency = $this->civilEmergencyService->update($civilEmergency, $request->validated());

        return response()->success([
            'civil_emergency' => CivilEmergencyResource::make($civilEmergency),
        ]);
    }

    public function destroy(CivilEmergency $civilEmergency, DeleteCivilEmergencyRequest $request)
    {
        $this->civilEmergencyService->destroy($civilEmergency);

        return response()->success([
            'message' => 'Civil emergency deleted successfully',
        ]);
    }
}
