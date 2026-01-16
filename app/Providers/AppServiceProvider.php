<?php

namespace App\Providers;


use App\Models\Report;
use App\Observers\ReportObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // $allowedEnvironments = config('telescope.allowed_environments', ['local']);
        // if ($this->app->environment($allowedEnvironments) && class_exists(\Laravel\Telescope\TelescopeServiceProvider::class)) {

        //     $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
        //     // $this->app->register(TelescopeServiceProvider::class);
        //     \Laravel\Telescope\Telescope::auth(function ($request) use ($allowedEnvironments) {
        //         return app()->environment($allowedEnvironments);
        //     });
        // }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (!app()->isProduction()) {
            Model::preventLazyLoading();
        }

        // Register observers
        Report::observe(ReportObserver::class);
    }
}
