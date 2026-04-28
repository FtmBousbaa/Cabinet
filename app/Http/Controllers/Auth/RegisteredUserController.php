<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $locale = $request->session()->get('locale', app()->getLocale());

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', Rule::unique(User::class)],
                'password' => ['required', 'confirmed', Password::defaults()],
            ],
            [
                'name.required' => __('messages.auth.validation.name_required'),
                'email.required' => __('messages.auth.validation.email_required'),
                'email.email' => __('messages.auth.validation.email_valid'),
                'email.unique' => __('messages.auth.validation.email_unique'),
                'password.required' => __('messages.auth.validation.password_required'),
                'password.confirmed' => __('messages.auth.validation.password_confirmed'),
            ],
            [
                'name' => __('messages.auth.fields.name'),
                'email' => __('messages.auth.fields.email'),
                'password' => __('messages.auth.fields.password'),
            ],
        );

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => User::ROLE_PATIENT,
        ]);

        event(new Registered($user));

        Auth::login($user);

        $request->session()->regenerate();
        $request->session()->put('locale', $locale);

        return redirect()->route('dashboard')->with('success', __('messages.auth.registered'));
    }
}
