<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Dispatch;

class TrackLastActiveMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth('sanctum')->user();

        if ($user) {
            dispatch(function () use ($user) {
                $user->forceFill(['last_active_at' => now()])->save();
            })->afterResponse();
        }

        return $next($request);
    }
}
