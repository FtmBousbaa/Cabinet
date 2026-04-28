<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureAdmin();

        $search = trim($request->string('search')->toString());

        $users = User::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($innerQuery) use ($search): void {
                    $innerQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("case role when 'admin' then 1 when 'doctor' then 2 else 3 end")
            ->orderBy('name')
            ->get();

        return view('users.index', [
            'users' => $users,
            'search' => $search,
            'roles' => User::roles(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', Rule::unique(User::class)],
                'role' => ['required', Rule::in(User::roles())],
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
        );

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => $validated['password'],
            'email_verified_at' => now(),
        ]);

        return redirect()->route('users.index')->with('success', __('messages.users.created'));
    }

    public function edit(User $user): View
    {
        $this->ensureAdmin();

        return view('users.edit', [
            'editedUser' => $user,
            'roles' => User::roles(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', Rule::unique(User::class)->ignore($user)],
                'role' => ['required', Rule::in(User::roles())],
                'password' => ['nullable', 'confirmed', Password::defaults()],
            ],
            [
                'name.required' => __('messages.auth.validation.name_required'),
                'email.required' => __('messages.auth.validation.email_required'),
                'email.email' => __('messages.auth.validation.email_valid'),
                'email.unique' => __('messages.auth.validation.email_unique'),
                'password.confirmed' => __('messages.auth.validation.password_confirmed'),
            ],
        );

        if (auth()->id() === $user->id && $validated['role'] !== User::ROLE_ADMIN) {
            return back()->withErrors([
                'role' => __('messages.users.keep_admin_role'),
            ])->withInput();
        }

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $user->update($payload);

        return redirect()->route('users.index')->with('success', __('messages.users.updated'));
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->ensureAdmin();

        if (auth()->id() === $user->id) {
            return back()->withErrors([
                'user' => __('messages.users.delete_self_forbidden'),
            ]);
        }

        if ($user->patientAppointments()->exists() || $user->doctorAppointments()->exists()) {
            return back()->withErrors([
                'user' => __('messages.users.delete_with_appointments_forbidden'),
            ]);
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', __('messages.users.deleted'));
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
    }
}
