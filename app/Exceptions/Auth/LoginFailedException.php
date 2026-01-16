<?php

namespace App\Exceptions\Auth;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoginFailedException extends Exception
{
    public function render(Request $request): JsonResponse
    {
        return response()->error(
            message: __('exceptions.auth.login_failed'),
            statusCode: 401
        );
    }
}
