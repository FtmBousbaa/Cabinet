<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    private const COOKIE_NAME = 'cabinetcare_locale';

    public function handle(Request $request, Closure $next): Response
    {
        $availableLocales = array_keys(config('app.available_locales', []));
        $locale = $request->session()->get('locale')
            ?: $request->cookie(self::COOKIE_NAME)
            ?: config('app.locale');

        if (! in_array($locale, $availableLocales, true)) {
            $locale = config('app.fallback_locale');
        }

        $request->session()->put('locale', $locale);

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
