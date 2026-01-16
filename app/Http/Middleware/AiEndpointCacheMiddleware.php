<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class AiEndpointCacheMiddleware
{
    private const CACHE_TTL = 3600 * 24; // 1 day
    private const CACHE_KEY = 'ai_endpoint_url';
    public const HEADER_NAME = 'Ask-Ai-Endpoint';

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if AI endpoint is configured
        $aiEndpoint = request()->header(self::HEADER_NAME , config('ai.answer_endpoint'));

        self::setAiEndpoint($aiEndpoint);
        
        // Continue with the request
        return $next($request);
    }

    /**
     * Set AI endpoint URL (called by frontend)
     */
    public static function setAiEndpoint(string $endpoint): void
    {
        Cache::put(self::CACHE_KEY, $endpoint, self::CACHE_TTL);
    }

    /**
     * Get current AI endpoint URL
     */
    public static function getAiEndpoint(): ?string
    {
        return Cache::get(self::CACHE_KEY, config('ai.endpoint'));
    }

    /**
     * Clear cached AI endpoint
     */
    public static function clearAiEndpoint(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
