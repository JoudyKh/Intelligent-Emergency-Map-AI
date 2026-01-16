<?php

namespace App\Http\Controllers\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\LoginRequest;
use App\Http\Requests\V1\Auth\RegisterRequest;
use App\Http\Resources\V1\User\ProfileResource;
use App\Services\V1\Auth\AccountService;
use App\Services\V1\User\ProfileService;
use App\Services\V1\Notifications\FirebaseService;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function __construct(
        private AccountService $accountService,
        private ProfileService $userProfileService,
        private FirebaseService $firebaseService
    ) {
    }

    public function register(RegisterRequest $request)
    {
        $registerRes = $this->accountService->register($request->validated());

        $user = $registerRes['user'];
        
        if($request->has('fcm_token')){
            $this->firebaseService->updateFCMToken($user, $request->safe()->only('fcm_token', 'device_id'));
        }

        $profileRes = $this->userProfileService->getProfileFromUser($registerRes['user']);

        return response()->success([
            'user' => ProfileResource::make($profileRes['user']),
            'token' => $registerRes['token']
        ]);
    }

    public function login(LoginRequest $request)
    {
        $loginRes = $this->accountService->login($request->validated());

        $user = $loginRes['user'];
        
        if($request->has('fcm_token')){
            $this->firebaseService->updateFCMToken($user, $request->safe()->only('fcm_token', 'device_id'));
        }

        $profileRes = $this->userProfileService->getProfileFromUser($loginRes['user']);

        return response()->success([
            'user' => ProfileResource::make($profileRes['user']),
            'token' => $loginRes['token']
        ]);
    }
}
