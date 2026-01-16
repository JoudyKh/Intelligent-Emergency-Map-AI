<?php

namespace App\Http\Controllers\V1\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\User\GetAllUserRequest;
use App\Http\Requests\V1\User\UpdateLocationRequest;
use App\Http\Resources\V1\Location\LocationResource;
use App\Http\Resources\V1\User\UserResourceCollection;
use App\Services\V1\User\UserService;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\V1\Report\ParticipationRequestResource;


class UserController extends Controller
{
    public function __construct(private UserService $userService)
    {
    }

    public function updateLocation(UpdateLocationRequest $request)
    {
        $location = $this->userService->updateLocation($request->user('sanctum'), $request->validated());

        return response()->success([
            'location' => LocationResource::make($location),
        ]);
    }

    public function index(GetAllUserRequest $request)
    {
        $data = $request->validated();

        // Extract location parameters
        $options = [
            'filters' => $data['filters'] ?? [],
            'location' => $data['location'] ?? [],
        ];

        $users = $this->userService->getAll($options);

        return response()->success([
            'users' => UserResourceCollection::make($users),
        ]);
    }
}
