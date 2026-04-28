@php
    $userRole = auth()->user()->role;
    $selectedPatient = old('patient_id', data_get($appointment ?? null, 'patient_id', ''));
    $selectedDoctor = old('doctor_id', data_get($appointment ?? null, 'doctor_id', ''));
    $selectedService = old('service_id', data_get($appointment ?? null, 'service_id', ''));
    $selectedStatus = old('status', data_get($appointment ?? null, 'status', \App\Models\Appointment::STATUS_CONFIRMED));
    $scheduledAt = old('scheduled_at', optional(data_get($appointment ?? null, 'scheduled_at'))->format('Y-m-d\TH:i'));
    $minimumScheduledAt = now()->addDay()->startOfDay()->format('Y-m-d\TH:i');
@endphp

<div class="grid gap-5 md:grid-cols-2">
    @if ($userRole !== \App\Models\User::ROLE_PATIENT)
        <div>
            <label for="patient_id" class="form-label">{{ __('messages.appointments.fields.patient') }}</label>
            <select id="patient_id" name="patient_id" required class="select-shell">
                <option value="">{{ __('messages.appointments.select_patient') }}</option>
                @foreach ($patients as $patient)
                    <option value="{{ $patient->id }}" @selected((string) $selectedPatient === (string) $patient->id)>
                        {{ $patient->name }}
                    </option>
                @endforeach
            </select>
            <x-field-error name="patient_id" />
        </div>
    @endif

    @if ($userRole === \App\Models\User::ROLE_ADMIN || $userRole === \App\Models\User::ROLE_PATIENT)
        <div>
            <label for="doctor_id" class="form-label">{{ __('messages.appointments.fields.doctor') }}</label>
            <select id="doctor_id" name="doctor_id" required class="select-shell">
                <option value="">{{ __('messages.appointments.select_doctor') }}</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected((string) $selectedDoctor === (string) $doctor->id)>
                        {{ $doctor->name }}
                    </option>
                @endforeach
            </select>
            <x-field-error name="doctor_id" />
        </div>
    @else
        <div class="role-summary-card">
            <p class="role-summary-card__label">{{ __('messages.appointments.fields.doctor') }}</p>
            <p class="role-summary-card__value">{{ auth()->user()->name }}</p>
        </div>
    @endif

    <div>
        <label for="service_id" class="form-label">{{ __('messages.appointments.fields.service') }}</label>
        <select id="service_id" name="service_id" required class="select-shell">
            <option value="">{{ __('messages.appointments.select_service') }}</option>
            @foreach ($services as $service)
                <option value="{{ $service->id }}" @selected((string) $selectedService === (string) $service->id)>
                    {{ $service->name }}
                </option>
            @endforeach
        </select>
        <x-field-error name="service_id" />
    </div>

    <div>
        <label for="scheduled_at" class="form-label">{{ __('messages.appointments.fields.scheduled_at') }}</label>
        <input id="scheduled_at" type="datetime-local" name="scheduled_at" value="{{ $scheduledAt }}" min="{{ $minimumScheduledAt }}" required class="input-shell" />
        <x-field-error name="scheduled_at" />
    </div>

    @if ($userRole !== \App\Models\User::ROLE_PATIENT)
        <div class="md:col-span-2">
            <label for="status" class="form-label">{{ __('messages.appointments.fields.status') }}</label>
            <select id="status" name="status" class="select-shell">
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected($selectedStatus === $status)>
                        {{ __('messages.statuses.'.$status) }}
                    </option>
                @endforeach
            </select>
            <x-field-error name="status" />
        </div>
    @endif
</div>
