<?php

namespace App\Http\Controllers\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\CheckOtpRequest;
use App\Http\Requests\V1\Auth\SendOtpRequest;
use App\Services\V1\Auth\OtpService;
use Illuminate\Http\Request;

class OtpController extends Controller
{
    public function __construct(private OtpService $otpService)
    {
    }
    public function sendOtp(SendOtpRequest $request)
    {
        $this->otpService->send($request->validated('phone_number'),$request->otpType);

        return response()->success();
    }
    public function checkOtp(CheckOtpRequest $request)
    {
        $this->otpService->check(
            $request->validated('phone_number'),
            $request->validated('code'),
            $request->otpType
        );

        return response()->success();
    }
}
