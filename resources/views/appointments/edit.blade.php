<x-layouts.app :title="__('messages.appointments.edit_title')">
    <div class="space-y-6">
        <section class="glass-panel px-6 py-6 sm:px-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="section-kicker">{{ __('messages.nav.appointments') }}</p>
                    <h2 class="page-title">{{ __('messages.appointments.edit_title') }}</h2>
                    <p class="page-subtitle">{{ __('messages.appointments.edit_subtitle') }}</p>
                </div>

                <a href="{{ route('appointments.show', $appointment) }}" class="secondary-button">
                    <x-icon name="back" />
                    {{ __('messages.actions.back') }}
                </a>
            </div>
        </section>

        <x-flash />

        <section class="glass-panel px-6 py-6">
            <form method="POST" action="{{ route('appointments.update', $appointment) }}" class="space-y-6">
                @csrf
                @method('PUT')

                @include('appointments.partials.form-fields')

                <div class="flex justify-end">
                    <button type="submit" class="primary-button">
                        <x-icon name="edit" />
                        {{ __('messages.actions.update') }}
                    </button>
                </div>
            </form>
        </section>
    </div>
</x-layouts.app>
