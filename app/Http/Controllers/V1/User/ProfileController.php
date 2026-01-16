<?php

namespace App\Http\Controllers\V1\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\UpdateProfileRequest;
use App\Http\Requests\V1\Patient\GetProfileDataRequest;
use App\Http\Resources\V1\Country\CountryResourceCollection;
use App\Http\Resources\V1\User\ProfileResource;
use Illuminate\Http\Request;
use App\Services\V1\User\ProfileService;
use App\Http\Resources\V1\Interest\InterestResourceCollection;
use \App\Http\Resources\V1\Nationality\NationalityResourceCollection;
use App\Models\User;

class ProfileController extends Controller
{
    public function __construct(private ProfileService $userProfileService)
    {
    }

    /** @intelephense-ignore-next-line */
    public function getProfile(): mixed
    {
        $profileRes = $this->userProfileService->getProfile( $user);

        /** @phpstan-ignore-next-line */
        // @intelephense-ignore-next-line
        return response()->success([
            'user' => (isset($profileRes['user']) ? ProfileResource::make($profileRes['user']) : null),
        ]);
    }


    public function updateProfile(UpdateProfileRequest $request)
    {
        $newProfileRes = $this->userProfileService->updateProfile( $request->validated());

        /** @phpstan-ignore-next-line */
        // @intelephense-ignore-next-line
        return response()->success([
            'user' => (isset($newProfileRes['user']) ? ProfileResource::make($newProfileRes['user']) : null),
        ]);
    }
}
