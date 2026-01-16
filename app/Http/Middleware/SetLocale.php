<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;

class SetLocale
{
    public function handle($request, Closure $next)
    {
        // حدد اللغة من السيشن أو اللغة الافتراضية من config/app.php
        $locale = session('language', config('app.locale'));
        App::setLocale($locale);

        return $next($request);
    }
}
