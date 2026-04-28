@props(['mobile' => false])

@php
    $containerClasses = $mobile
        ? 'glass-panel flex items-center gap-2 overflow-x-auto px-3 py-3'
        : 'glass-panel sticky top-6 flex h-full min-h-[calc(100vh-3rem)] flex-col px-4 py-5';
@endphp

<nav class="{{ $containerClasses }}">
    @unless ($mobile)
        <div class="mb-8">
            <div class="brand-pill mb-4">
                <span class="brand-pill__mark"></span>
                <span>{{ __('messages.brand.name') }}</span>
            </div>

            <p class="text-sm leading-6 text-slate-600">
                {{ __('messages.brand.description') }}
            </p>
        </div>
    @endunless

    <div class="{{ $mobile ? 'flex w-full items-center gap-2' : 'space-y-2' }}">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'sidebar-link active' : 'sidebar-link' }}">
            <x-icon name="dashboard" />
            <span>{{ __('messages.nav.dashboard') }}</span>
        </a>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'sidebar-link active' : 'sidebar-link' }}">
                <x-icon name="users" />
                <span>{{ __('messages.nav.users') }}</span>
            </a>
        @else
            <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'sidebar-link active' : 'sidebar-link' }}">
                <x-icon name="calendar" />
                <span>{{ auth()->user()->isPatient() ? __('messages.nav.my_appointments') : __('messages.nav.appointments') }}</span>
            </a>
        @endif
    </div>
</nav>
