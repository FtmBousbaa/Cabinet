@php
    $viewerRole = auth()->user()->role;
@endphp

<x-layouts.app :title="__('messages.appointments.details_title')">
    <div class="space-y-6">
        <section class="glass-panel px-6 py-6 sm:px-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <p class="section-kicker">{{ __('messages.nav.appointments') }}</p>
                    <h2 class="page-title">{{ __('messages.appointments.details_title') }}</h2>
                    <p class="page-subtitle">{{ __('messages.appointments.details_subtitle') }}</p>
                </div>

                <div class="flex flex-wrap gap-3">
                    @if ($viewerRole === \App\Models\User::ROLE_DOCTOR)
                        <a href="{{ route('appointments.edit', $appointment) }}" class="primary-button">
                            <x-icon name="edit" />
                            {{ __('messages.actions.edit') }}
                        </a>

                        @if ($appointment->status !== \App\Models\Appointment::STATUS_CANCELLED)
                            <button
                                type="button"
                                class="secondary-button"
                                data-confirm-action="{{ route('appointments.cancel', $appointment) }}"
                                data-confirm-method="PATCH"
                                data-confirm-title="{{ __('messages.appointments.confirm_cancel_title') }}"
                                data-confirm-message="{{ __('messages.appointments.confirm_cancel_message', ['patient' => $appointment->patient->name]) }}"
                                data-confirm-submit-label="{{ __('messages.actions.cancel') }}"
                            >
                                <x-icon name="cancel" />
                                {{ __('messages.actions.cancel') }}
                            </button>
                        @endif

                        <button
                            type="button"
                            class="danger-button"
                            data-confirm-action="{{ route('appointments.destroy', $appointment) }}"
                            data-confirm-method="DELETE"
                            data-confirm-title="{{ __('messages.appointments.confirm_delete_title') }}"
                            data-confirm-message="{{ __('messages.appointments.confirm_delete_message', ['patient' => $appointment->patient->name]) }}"
                            data-confirm-submit-label="{{ __('messages.actions.delete') }}"
                        >
                            <x-icon name="trash" />
                            {{ __('messages.actions.delete') }}
                        </button>
                    @else
                        <div class="count-pill">
                            <x-status-badge :status="$appointment->status" />
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <x-flash />

        <section class="grid gap-6 xl:grid-cols-2">
            <article class="glass-panel px-6 py-6">
                <dl class="space-y-5">
                    <div class="detail-row">
                        <dt>{{ __('messages.appointments.fields.patient') }}</dt>
                        <dd>{{ $appointment->patient->name }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>{{ __('messages.appointments.fields.doctor') }}</dt>
                        <dd>{{ $appointment->doctor->name }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>{{ __('messages.appointments.fields.service') }}</dt>
                        <dd>{{ $appointment->service->name }}</dd>
                    </div>
                </dl>
            </article>

            <article class="glass-panel px-6 py-6">
                <dl class="space-y-5">
                    <div class="detail-row">
                        <dt>{{ __('messages.appointments.fields.scheduled_at') }}</dt>
                        <dd>{{ $appointment->scheduled_at->translatedFormat('d M Y · H:i') }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>{{ __('messages.appointments.fields.status') }}</dt>
                        <dd><x-status-badge :status="$appointment->status" /></dd>
                    </div>
                    <div class="detail-row">
                        <dt>{{ __('messages.actions.back') }}</dt>
                        <dd>
                            <a href="{{ route('appointments.index') }}" class="secondary-button">
                                <x-icon name="back" />
                                {{ __('messages.actions.back') }}
                            </a>
                        </dd>
                    </div>
                </dl>
            </article>
        </section>
    </div>

    @if ($viewerRole === \App\Models\User::ROLE_DOCTOR)
        <x-confirm-action-modal />
    @endif
</x-layouts.app>
