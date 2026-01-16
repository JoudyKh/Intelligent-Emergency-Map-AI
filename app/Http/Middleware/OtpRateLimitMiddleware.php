<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class OtpRateLimitMiddleware
{
    public function handle(Request $request, Closure $next, string $type = 'send'): Response
    {
        $phoneNumber = $request->input('phone_number');

        $first = 5;
        $second = 10;
        $final = 30;

        if (!app()->isProduction()) {
            $first *= 10;
            $second *= 10;
            $final *= 10;
        }

        if (!$phoneNumber) {
            return response()->error(
                'Phone number is required',
                422
            );
        }

        $banKey = "otp_{$type}_ban:$phoneNumber";
        if ($banReason = Cache::get($banKey)) {
            return response()->error(
                "You are temporarily banned from {$type}ing OTPs. " . $banReason,
                429
            );
        }

        $rateLimitKey = "otp_{$type}:$phoneNumber";

        // Check 5 attempts in 15 minutes
        if (RateLimiter::tooManyAttempts($rateLimitKey . ':15min', $first)) {
            Cache::put($banKey, 'Too many attempts. Please try again in 1 hour.', 3600);
            return response()->error(
                "Too many OTP {$type} attempts. You are banned for 1 hour.",
                429
            );
        }

        // Check 10 attempts in 1 hour
        if (RateLimiter::tooManyAttempts($rateLimitKey . ':1hour', $second)) {
            Cache::put($banKey, 'Too many attempts. Please try again in 24 hours.', 86400);
            return response()->error(
                "Too many OTP {$type} attempts. You are banned for 24 hours.",
                429
            );
        }

        // Check 30 attempts in 1 day
        if (RateLimiter::tooManyAttempts($rateLimitKey . ':1day', $final)) {
            Cache::put($banKey, 'Too many attempts. Please try again in 30 days.', 2592000);
            return response()->error(
                "Too many OTP {$type} attempts. You are banned for 30 days.",
                429
            );
        }

        RateLimiter::hit($rateLimitKey . ':15min', 900);
        RateLimiter::hit($rateLimitKey . ':1hour', 3600);
        RateLimiter::hit($rateLimitKey . ':1day', 86400);

        return $next($request);
    }
}
