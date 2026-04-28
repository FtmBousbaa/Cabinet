@php
    $viewerRole = $viewerRole ?? auth()->user()->role;
    $columnCount = 4;

    if ($viewerRole !== \App\Models\User::ROLE_PATIENT) {
        $columnCount++;
    }

    if ($viewerRole !== \App\Models\User::ROLE_DOCTOR) {
        $columnCount++;
    }
@endphp

<div class="table-scroll">
    <table class="table-shell">
        <thead>
            <tr>
                @if ($viewerRole !== \App\Models\User::ROLE_PATIENT)
                    <th>{{ __('messages.appointments.fields.patient') }}</th>
                @endif
                @if ($viewerRole !== \App\Models\User::ROLE_DOCTOR)
                    <th>{{ __('messages.appointments.fields.doctor') }}</th>
                @endif
                <th>{{ __('messages.appointments.fields.service') }}</th>
                <th>{{ __('messages.appointments.fields.scheduled_at') }}</th>
                <th>{{ __('messages.appointments.fields.status') }}</th>
                <th>{{ __('messages.actions.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($appointments as $appointment)
                <tr>
                    @if ($viewerRole !== \App\Models\User::ROLE_PATIENT)
                        <td>{{ $appointment->patient->name }}</td>
                    @endif
                    @if ($viewerRole !== \App\Models\User::ROLE_DOCTOR)
                        <td>{{ $appointment->doctor->name }}</td>
                    @endif
                    <td>{{ $appointment->service->name }}</td>
                    <td>{{ $appointment->scheduled_at->translatedFormat('d M Y · H:i') }}</td>
                    <td><x-status-badge :status="$appointment->status" /></td>
                    <td>
                        <div class="table-actions">
                            <a
                                href="{{ route('appointments.show', $appointment) }}"
                                class="table-icon-button"
                                title="{{ __('messages.actions.view') }}"
                                aria-label="{{ __('messages.actions.view') }}"
                            >
                                <x-icon name="eye" />
                            </a>

                            @if ($viewerRole === \App\Models\User::ROLE_DOCTOR)
                                <a
                                    href="{{ route('appointments.edit', $appointment) }}"
                                    class="table-icon-button"
                                    title="{{ __('messages.actions.edit') }}"
                                    aria-label="{{ __('messages.actions.edit') }}"
                                >
                                    <x-icon name="edit" />
                                </a>

                                @if ($appointment->status !== \App\Models\Appointment::STATUS_CANCELLED)
                                    <button
                                        type="button"
                                        class="table-icon-button table-icon-button--warning"
                                        data-confirm-action="{{ route('appointments.cancel', $appointment) }}"
                                        data-confirm-method="PATCH"
                                        data-confirm-title="{{ __('messages.appointments.confirm_cancel_title') }}"
                                        data-confirm-message="{{ __('messages.appointments.confirm_cancel_message', ['patient' => $appointment->patient->name]) }}"
                                        data-confirm-submit-label="{{ __('messages.actions.cancel') }}"
                                        title="{{ __('messages.actions.cancel') }}"
                                        aria-label="{{ __('messages.actions.cancel') }}"
                                    >
                                        <x-icon name="cancel" />
                                    </button>
                                @endif

                                <button
                                    type="button"
                                    class="table-icon-button table-icon-button--danger"
                                    data-confirm-action="{{ route('appointments.destroy', $appointment) }}"
                                    data-confirm-method="DELETE"
                                    data-confirm-title="{{ __('messages.appointments.confirm_delete_title') }}"
                                    data-confirm-message="{{ __('messages.appointments.confirm_delete_message', ['patient' => $appointment->patient->name]) }}"
                                    data-confirm-submit-label="{{ __('messages.actions.delete') }}"
                                    title="{{ __('messages.actions.delete') }}"
                                    aria-label="{{ __('messages.actions.delete') }}"
                                >
                                    <x-icon name="trash" />
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $columnCount }}">
                        <div class="empty-state">
                            {{ __('messages.appointments.empty') }}
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
