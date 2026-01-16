<?php

use App\Http\Controllers\V1\Auth\OtpController;
use App\Http\Middleware\BanUserMiddleware;
use App\Http\Middleware\OtpRateLimitMiddleware;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\AiEndpointCacheMiddleware;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Http\Middleware\TrackLastActiveMiddleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware(['api', 'throttle:global'])
                ->prefix('api/v1')
                ->group(base_path('routes/v1/api.php'));

                Route::middleware(['web', SetLocale::class])
                ->group(base_path('routes/v1/web.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->append([
            TrackLastActiveMiddleware::class,
            AiEndpointCacheMiddleware::class,
        ]);

        $middleware->alias([
            'otp.rate.limit' => OtpRateLimitMiddleware::class,
            'roles' => RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable|Exception $e) {
                // if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
                //     return response()->json([
                //         'success' => false,
                //         'message' => __('exceptions.not_found'),
                //     ], 404);
                // }
        });
    })
    ->create();
