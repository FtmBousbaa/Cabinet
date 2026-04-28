@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ? $title.' • '.config('app.name') : config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen text-slate-900 antialiased">
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="background-orb background-orb-one"></div>
            <div class="background-orb background-orb-two"></div>
            <div class="background-grid"></div>
        </div>

        <div class="relative flex min-h-screen w-full flex-col px-4 py-5 sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-between">
                <a href="{{ route('home') }}" class="brand-pill">
                    <span class="brand-pill__mark"></span>
                    <span>{{ __('messages.brand.name') }}</span>
                </a>

                <div class="flex flex-wrap items-center gap-2">
                    @foreach (config('app.available_locales', []) as $locale => $label)
                        <a
                            href="{{ route('locale.switch', $locale) }}"
                            class="{{ app()->getLocale() === $locale ? 'locale-pill locale-pill--active' : 'locale-pill' }}"
                        >
                            {{ __('messages.locale.'.$locale) }}
                        </a>
                    @endforeach
                </div>
            </div>

            <main class="flex flex-1 items-center justify-center">
                <div class="w-full max-w-lg">
                    {{ $slot }}
                </div>
            </main>

            <x-layout.footer />
        </div>
    </body>
</html>
