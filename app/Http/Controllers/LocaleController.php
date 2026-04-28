<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cookie;

class LocaleController extends Controller
{
    private const COOKIE_NAME = 'cabinetcare_locale';

    public function __invoke(string $locale): RedirectResponse
    {
        abort_unless(array_key_exists($locale, config('app.available_locales', [])), 404);

        session(['locale' => $locale]);
        Cookie::queue(cookie()->forever(self::COOKIE_NAME, $locale));

        return back();
    }
}
