<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ __('messages.landing.title') }} • {{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen text-slate-900 antialiased">
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="background-orb background-orb-one"></div>
            <div class="background-orb background-orb-two"></div>
            <div class="background-grid"></div>
        </div>

        <div class="relative flex min-h-screen w-full flex-col px-4 py-5 sm:px-6 lg:px-8">
            <header class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <a href="{{ route('home') }}" class="brand-pill">
                    <span class="brand-pill__mark"></span>
                    <span>{{ __('messages.brand.name') }}</span>
                </a>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2 rounded-full border border-white/70 bg-white/80 px-2 py-2 shadow-sm backdrop-blur-xl">
                        @foreach (config('app.available_locales', []) as $locale => $label)
                            <a
                                href="{{ route('locale.switch', $locale) }}"
                                class="{{ app()->getLocale() === $locale ? 'locale-pill locale-pill--active' : 'locale-pill' }}"
                            >
                                {{ __('messages.locale.'.$locale) }}
                            </a>
                        @endforeach
                    </div>

                    @auth
                        <a href="{{ route('dashboard') }}" class="primary-button">
                            <x-icon name="dashboard" />
                            {{ __('messages.nav.dashboard') }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="secondary-button">
                            <x-icon name="log-in" />
                            {{ __('messages.actions.login') }}
                        </a>

                        <a href="{{ route('register') }}" class="primary-button">
                            <x-icon name="user-plus" />
                            {{ __('messages.actions.register') }}
                        </a>
                    @endauth
                </div>
            </header>

            <main class="flex-1 space-y-6">
                <section class="landing-hero">
                    <div class="glass-panel landing-hero__content">
                        <div class="landing-copy">
                            <p class="section-kicker">{{ __('messages.landing.eyebrow') }}</p>
                            <h1 class="landing-title">{{ __('messages.landing.title') }}</h1>
                            <p class="landing-subtitle">{{ __('messages.landing.subtitle') }}</p>

                            <div class="mt-8 flex flex-wrap gap-3">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="primary-button">
                                        <x-icon name="dashboard" />
                                        {{ __('messages.landing.dashboard_cta') }}
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="primary-button">
                                        <x-icon name="log-in" />
                                        {{ __('messages.landing.login_cta') }}
                                    </a>

                                    <a href="{{ route('register') }}" class="secondary-button">
                                        <x-icon name="user-plus" />
                                        {{ __('messages.landing.register_cta') }}
                                    </a>
                                @endauth
                            </div>
                        </div>

                        <div class="glass-panel landing-highlight">
                            <p class="section-kicker">{{ __('messages.landing.highlight_kicker') }}</p>
                            <div class="mt-5 space-y-4">
                                <div class="landing-highlight__row">
                                    <span class="landing-highlight__icon"><x-icon name="calendar" /></span>
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ __('messages.landing.cards.appointments_title') }}</p>
                                        <p class="text-sm leading-6 text-slate-600">{{ __('messages.landing.cards.appointments_text') }}</p>
                                    </div>
                                </div>
                                <div class="landing-highlight__row">
                                    <span class="landing-highlight__icon"><x-icon name="globe" /></span>
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ __('messages.landing.cards.languages_title') }}</p>
                                        <p class="text-sm leading-6 text-slate-600">{{ __('messages.landing.cards.languages_text') }}</p>
                                    </div>
                                </div>
                                <div class="landing-highlight__row">
                                    <span class="landing-highlight__icon"><x-icon name="mail" /></span>
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ __('messages.landing.cards.mails_title') }}</p>
                                        <p class="text-sm leading-6 text-slate-600">{{ __('messages.landing.cards.mails_text') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="landing-grid">
                    <article class="glass-panel landing-feature">
                        <span class="landing-feature__icon"><x-icon name="shield" /></span>
                        <h2>{{ __('messages.landing.features.secure_title') }}</h2>
                        <p>{{ __('messages.landing.features.secure_text') }}</p>
                    </article>

                    <article class="glass-panel landing-feature">
                        <span class="landing-feature__icon"><x-icon name="dashboard" /></span>
                        <h2>{{ __('messages.landing.features.dashboard_title') }}</h2>
                        <p>{{ __('messages.landing.features.dashboard_text') }}</p>
                    </article>

                    <article class="glass-panel landing-feature">
                        <span class="landing-feature__icon"><x-icon name="stethoscope" /></span>
                        <h2>{{ __('messages.landing.features.roles_title') }}</h2>
                        <p>{{ __('messages.landing.features.roles_text') }}</p>
                    </article>
                </section>
            </main>

            <x-layout.footer />
        </div>
    </body>
</html>
