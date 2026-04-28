<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $locale = $request->session()->get('locale', app()->getLocale());

        $credentials = $request->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required', 'string'],
            ],
            [
                'email.required' => __('messages.auth.validation.email_required'),
                'email.email' => __('messages.auth.validation.email_valid'),
                'password.required' => __('messages.auth.validation.password_required'),
            ],
            [
                'email' => __('messages.auth.fields.email'),
                'password' => __('messages.auth.fields.password'),
            ],
        );

        if (! Auth::attempt($credentials, false)) {
            throw ValidationException::withMessages([
                'email' => __('messages.auth.failed'),
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put('locale', $locale);

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $locale = $request->session()->get('locale', app()->getLocale());

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('locale', $locale);

        return redirect()->route('home')->with('success', __('messages.auth.logged_out'));
    }
}
