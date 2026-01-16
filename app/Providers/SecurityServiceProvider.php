<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class SecurityServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        RateLimiter::for('global', function ($request) {
            return Limit::perMinute(120)->by(optional($request->user())?->id ?: $request->ip());
        });

        // Rate limiter for clinic registration
        RateLimiter::for('clinic-registration', function ($request) {
            return Limit::perHour(3)->by($request->ip());
        });
    }
}
