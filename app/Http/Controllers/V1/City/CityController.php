<?php

namespace App\Http\Controllers\V1\City;

use App\Http\Controllers\Controller;
use App\Services\V1\City\CityService;
use Illuminate\Http\Request;
use App\Http\Resources\V1\City\CityResourceCollection;

class CityController extends Controller
{
    public function __construct(private CityService $cityService)
    {
    }

    public function index(Request $request)
    {
        $cities = $this->cityService->getAll();

        return response()->success([
            'cities' => CityResourceCollection::make($cities),
        ]);
    }
}
