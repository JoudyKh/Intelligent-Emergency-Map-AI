<?php

namespace App\Providers;

use App\Helpers\MediaHelper;
use Illuminate\Support\ServiceProvider;

class SingltonServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(MediaHelper::class, function ($app) {
            return new MediaHelper();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
