<?php

namespace App\Exceptions\Otp;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OtpIsInValidException extends Exception
{
    public function render(Request $request): JsonResponse
    {
        return response()->error(
            message: __('exceptions.otp.invalid'),
            statusCode: 422,
            errors: [
                'otp' => __('exceptions.otp.invalid')
            ]
        );
    }
}
