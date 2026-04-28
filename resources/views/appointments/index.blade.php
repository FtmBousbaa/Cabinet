<x-layouts.app :title="$viewerRole === \App\Models\User::ROLE_PATIENT ? __('messages.appointments.patient_title') : __('messages.appointments.title')">
    <div class="space-y-6">
        <section class="glass-panel px-6 py-6 sm:px-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl">
                    <p class="section-kicker">{{ __('messages.nav.appointments') }}</p>
                    <h2 class="page-title">{{ $viewerRole === \App\Models\User::ROLE_PATIENT ? __('messages.appointments.patient_title') : __('messages.appointments.title') }}</h2>
                    <p class="page-subtitle">
                        {{ $viewerRole === \App\Models\User::ROLE_PATIENT ? __('messages.appointments.patient_subtitle') : __('messages.appointments.subtitle') }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="count-pill" id="appointments-count-label">
                        {{ trans_choice('messages.appointments.count', $appointments->count(), ['count' => $appointments->count()]) }}
                    </span>

                    @if ($viewerRole === \App\Models\User::ROLE_PATIENT)
                        <button type="button" class="primary-button" data-modal-open="quick-appointment-modal">
                            <x-icon name="plus" />
                            {{ __('messages.actions.quick_create') }}
                        </button>
                    @endif
                </div>
            </div>
        </section>

        <x-flash />

        <section class="glass-panel px-6 py-6">
            <div class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="section-kicker">{{ __('messages.appointments.search_title') }}</p>
                    <h3 class="text-xl font-semibold text-slate-900">{{ __('messages.appointments.search_subtitle') }}</h3>
                </div>

                <button type="button" class="secondary-button" data-search-reset>
                    <x-icon name="reset" />
                    {{ __('messages.actions.reset') }}
                </button>
            </div>

            <form
                action="{{ route('appointments.search') }}"
                method="GET"
                class="filter-toolbar"
                data-appointment-search
                data-results-target="#appointments-table-wrapper"
                data-count-target="#appointments-count-label"
            >
                <div class="filter-toolbar__search">
                    <label for="search" class="form-label">{{ __('messages.appointments.filters.search') }}</label>
                    <div class="input-with-icon">
                        <span class="input-with-icon__icon">
                            <x-icon name="search" />
                        </span>
                        <input
                            id="search"
                            type="text"
                            name="search"
                            value="{{ $filters['search'] }}"
                            placeholder="{{ __('messages.appointments.filters.search_placeholder') }}"
                            class="input-shell input-shell--with-icon"
                        />
                    </div>
                </div>

                <div>
                    <label for="date" class="form-label">{{ __('messages.appointments.filters.date') }}</label>
                    <input id="date" type="date" name="date" value="{{ $filters['date'] }}" class="input-shell" />
                </div>

                <div>
                    <label for="status-filter" class="form-label">{{ __('messages.appointments.filters.status') }}</label>
                    <div class="input-with-icon">
                        <span class="input-with-icon__icon">
                            <x-icon name="filter" />
                        </span>
                        <select id="status-filter" name="status" class="select-shell input-shell--with-icon">
                            <option value="">{{ __('messages.appointments.all_statuses') }}</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected($filters['status'] === $status)>
                                    {{ __('messages.statuses.'.$status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        </section>

        <section class="glass-panel px-6 py-6">
            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="section-kicker">{{ __('messages.appointments.table_title') }}</p>
                    <h3 class="text-xl font-semibold text-slate-900">{{ __('messages.appointments.table_subtitle') }}</h3>
                </div>
            </div>

            <div id="appointments-table-wrapper">
                @include('appointments.partials.table', ['appointments' => $appointments])
            </div>
        </section>
    </div>

    @if ($viewerRole === \App\Models\User::ROLE_PATIENT)
        <x-modal
            name="quick-appointment-modal"
            :title="__('messages.appointments.quick_create_title')"
            :show="$errors->any() && old('_form') === 'quick-create'"
        >
            <div class="space-y-5">
                @if ($errors->any() && old('_form') === 'quick-create')
                    <div class="rounded-[22px] border border-rose-200/80 bg-rose-50/90 px-4 py-3 text-sm text-rose-700">
                        {{ __('messages.validation.fix_errors') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('appointments.store') }}" class="space-y-5">
                    @csrf
                    <input type="hidden" name="_form" value="quick-create" />

                    @include('appointments.partials.form-fields')

                    <div class="flex justify-end">
                        <button type="submit" class="primary-button">
                            <x-icon name="plus" />
                            {{ __('messages.actions.create') }}
                        </button>
                    </div>
                </form>
            </div>
        </x-modal>
    @endif

    <x-confirm-action-modal />
</x-layouts.app>
