@php
    $editingUser = $editingUser ?? null;
    $selectedRole = old('role', data_get($editingUser, 'role', \App\Models\User::ROLE_PATIENT));
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="form-label">{{ __('messages.auth.fields.name') }}</label>
        <input id="name" type="text" name="name" value="{{ old('name', data_get($editingUser, 'name', '')) }}" required class="input-shell" />
        <x-field-error name="name" />
    </div>

    <div>
        <label for="email" class="form-label">{{ __('messages.auth.fields.email') }}</label>
        <input id="email" type="email" name="email" value="{{ old('email', data_get($editingUser, 'email', '')) }}" required class="input-shell" />
        <x-field-error name="email" />
    </div>

    <div>
        <label for="role" class="form-label">{{ __('messages.users.fields.role') }}</label>
        <select id="role" name="role" class="select-shell" required>
            @foreach ($roles as $role)
                <option value="{{ $role }}" @selected($selectedRole === $role)>
                    {{ __('messages.roles.'.$role) }}
                </option>
            @endforeach
        </select>
        <x-field-error name="role" />
    </div>

    <div>
        <label for="password" class="form-label">{{ __('messages.auth.fields.password') }}</label>
        <input
            id="password"
            type="password"
            name="password"
            {{ isset($editingUser) ? '' : 'required' }}
            class="input-shell"
        />
        <x-field-error name="password" />
    </div>

    <div class="md:col-span-2">
        <label for="password_confirmation" class="form-label">{{ __('messages.auth.fields.password_confirmation') }}</label>
        <input id="password_confirmation" type="password" name="password_confirmation" class="input-shell" {{ isset($editingUser) ? '' : 'required' }} />
    </div>
</div>
