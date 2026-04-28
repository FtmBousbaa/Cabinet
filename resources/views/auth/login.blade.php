<x-layouts.guest :title="__('messages.auth.title')">
    <div class="glass-panel px-6 py-7 sm:px-8">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">
                {{ __('messages.brand.name') }}
            </p>
            <h1 class="mt-3 text-3xl font-semibold text-slate-900">{{ __('messages.auth.title') }}</h1>
            <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('messages.auth.subtitle') }}</p>
        </div>

        <x-flash />

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="form-label">{{ __('messages.auth.fields.email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input-shell" />
                <x-field-error name="email" />
            </div>

            <div>
                <label for="password" class="form-label">{{ __('messages.auth.fields.password') }}</label>
                <input id="password" type="password" name="password" required class="input-shell" />
                <x-field-error name="password" />
            </div>

            <button type="submit" class="primary-button w-full justify-center">
                <x-icon name="log-in" />
                {{ __('messages.actions.login') }}
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            {{ __('messages.auth.switch_to_register') }}
            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 font-semibold text-slate-900 underline decoration-slate-300 underline-offset-4">
                <x-icon name="user-plus" class="h-4 w-4" />
                {{ __('messages.actions.register') }}
            </a>
        </p>
    </div>
</x-layouts.guest>
