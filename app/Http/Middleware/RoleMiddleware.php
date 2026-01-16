<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): mixed
    {
        $user = auth('sanctum')->user();

        // If no user is logged in
        if (!$user) {
            return response()->error(
                'Unauthorized - Please log in',
                Response::HTTP_UNAUTHORIZED,
                ['auth' => 'Authentication required']
            );
        }

        // Convert single role to array if needed
        $roles = is_array($roles) ? $roles : [$roles];

        // Check if user has any of the required roles
        if (!$user->hasAnyRole($roles)) {
            return response()->error(
                'Forbidden - Insufficient permissions',
                Response::HTTP_FORBIDDEN,
                ['roles' => 'Required roles: ' . implode(', ', $roles)]
            );
        }

        return $next($request);
    }
}