<x-layouts.app :title="$pageTitle">
    <div class="space-y-6">
        <section class="glass-panel px-6 py-6 sm:px-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl">
                    <p class="section-kicker">{{ __('messages.nav.dashboard') }}</p>
                    <h2 class="page-title">{{ $pageTitle }}</h2>
                    <p class="page-subtitle">{{ $pageSubtitle }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="count-pill">
                        <x-icon name="shield" />
                        {{ __('messages.dashboard.signed_in_as', ['name' => auth()->user()->name, 'role' => __('messages.roles.'.auth()->user()->role)]) }}
                    </div>

                    @if ($viewerRole === \App\Models\User::ROLE_ADMIN)
                        <a href="{{ route('users.index') }}" class="primary-button">
                            <x-icon name="users" />
                            {{ __('messages.dashboard.open_users') }}
                        </a>
                    @else
                        <a href="{{ route('appointments.index') }}" class="primary-button">
                            <x-icon name="calendar" />
                            {{ $viewerRole === \App\Models\User::ROLE_PATIENT ? __('messages.dashboard.book_appointment') : __('messages.dashboard.open_appointments') }}
                        </a>
                    @endif
                </div>
            </div>
        </section>

        <section class="dashboard-stats">
            @foreach ($stats as $stat)
                <article class="glass-panel stat-card">
                    <div class="stat-card__icon">
                        <x-icon :name="$stat['icon']" class="h-5 w-5" />
                    </div>
                    <p class="stat-card__label">{{ $stat['label'] }}</p>
                    <p class="stat-card__value">{{ $stat['value'] }}</p>
                </article>
            @endforeach
        </section>
    </div>
</x-layouts.app>
