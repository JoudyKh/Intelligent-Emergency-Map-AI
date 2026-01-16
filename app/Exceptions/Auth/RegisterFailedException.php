<?php

namespace App\Exceptions\Auth;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegisterFailedException extends Exception
{
    public function render(Request $request): JsonResponse
    {
        return response()->error(
            message: __('exceptions.auth.register_failed'),
            statusCode: 400
        );
    }
}
