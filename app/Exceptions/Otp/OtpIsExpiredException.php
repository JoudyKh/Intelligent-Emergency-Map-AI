<?php

namespace App\Exceptions\Otp;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OtpIsExpiredException extends Exception
{
    protected $expiredAt;

    public function __construct($expiredAt, $message = "OTP has expired", $code = 0, Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->expiredAt = $expiredAt;
    }

    public function render(Request $request): JsonResponse
    {
        return response()->error(
            message: __('exceptions.otp.is_expired'),
            statusCode: 422,
            errors: [
                'otp' => [
                    'expired_at' => $this->expiredAt,
                    'message' => __('exceptions.otp.is_expired')
                ]
            ]
        );
    }
}
