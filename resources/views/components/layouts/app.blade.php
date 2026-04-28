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

        <div class="relative flex min-h-screen w-full flex-col px-3 py-3 sm:px-4 sm:py-4 xl:px-5 xl:py-5">
            <div class="flex flex-1 gap-3 lg:gap-5">
                <aside class="hidden w-64 shrink-0 lg:block xl:w-72">
                    <x-layout.sidebar />
                </aside>

                <div class="flex min-w-0 flex-1 flex-col gap-3 lg:gap-5">
                    <x-layout.header :title="$title" />

                    <div class="lg:hidden">
                        <x-layout.sidebar mobile />
                    </div>

                    <main class="flex-1 w-full">
                        {{ $slot }}
                    </main>

                    <x-layout.footer />
                </div>
            </div>
        </div>
    </body>
</html>
