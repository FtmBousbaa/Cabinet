@props(['title' => null])

<header class="glass-panel flex flex-col gap-4 px-4 py-4 sm:px-5 lg:flex-row lg:items-center lg:justify-between">
    <div class="flex min-w-0 items-center gap-4">
        <div class="brand-mark hidden sm:flex">
            <span class="brand-mark__dot"></span>
        </div>

        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-[0.32em] text-slate-500">
                {{ __('messages.brand.name') }}
            </p>
            <h1 class="text-xl font-semibold text-slate-900">{{ $title ?? __('messages.appointments.title') }}</h1>
        </div>
    </div>

    <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-end">
        <div class="flex items-center justify-center gap-2 rounded-full border border-white/70 bg-white/80 px-2 py-2 shadow-sm backdrop-blur-xl sm:justify-start">
            @foreach (config('app.available_locales', []) as $locale => $label)
                <a
                    href="{{ route('locale.switch', $locale) }}"
                    class="{{ app()->getLocale() === $locale ? 'locale-pill locale-pill--active' : 'locale-pill' }}"
                >
                    {{ __('messages.locale.'.$locale) }}
                </a>
            @endforeach
        </div>

        <div class="hidden rounded-full border border-white/70 bg-white/80 px-4 py-2 text-sm font-medium text-slate-600 shadow-sm backdrop-blur-xl md:block">
            {{ auth()->user()->name }} · {{ __('messages.roles.'.auth()->user()->role) }}
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="secondary-button">
                <x-icon name="log-out" />
                {{ __('messages.actions.logout') }}
            </button>
        </form>
    </div>
</header>
