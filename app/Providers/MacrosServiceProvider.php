<?php

namespace App\Providers;

use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\ServiceProvider;

class MacrosServiceProvider extends ServiceProvider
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
        Response::macro('success', function (mixed $data = null, string|null $message = null, int $statusCode = HttpResponse::HTTP_OK, array $meta = []) {
            $response = [
                'success' => true,
                'message' => $message,
                'data' => $data
            ];

            if (!empty($meta)) {
                $response['meta'] = $meta;
            }

            return Response::json($response, $statusCode);
        });

        Response::macro('error', function (string|null $message = null, int $statusCode = HttpResponse::HTTP_BAD_REQUEST, array|null $errors = null) {
            return Response::json([
                'success' => false,
                'message' => $message,
                'errors' => $errors
            ], $statusCode);
        });
    }
}
