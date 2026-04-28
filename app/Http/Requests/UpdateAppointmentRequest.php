<?php

namespace App\Http\Requests;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isDoctor() ?? false;
    }

    public function rules(): array
    {
        return match ($this->user()->role) {
            User::ROLE_PATIENT => [
                'patient_id' => ['nullable'],
                'doctor_id' => [
                    'required',
                    Rule::exists('users', 'id')->where('role', User::ROLE_DOCTOR),
                ],
                'service_id' => ['required', 'exists:services,id'],
                'scheduled_at' => ['required', 'date', 'after_or_equal:tomorrow'],
                'status' => ['prohibited'],
            ],
            User::ROLE_DOCTOR => [
                'patient_id' => [
                    'required',
                    Rule::exists('appointments', 'patient_id')->where(fn ($query) => $query->where('doctor_id', $this->user()->id)),
                ],
                'doctor_id' => ['nullable'],
                'service_id' => ['required', 'exists:services,id'],
                'scheduled_at' => ['required', 'date', 'after_or_equal:tomorrow'],
                'status' => ['nullable', Rule::in(Appointment::statuses())],
            ],
            default => [],
        };
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => __('messages.validation.patient_required'),
            'patient_id.exists' => __('messages.validation.patient_belongs_to_doctor'),
            'doctor_id.required' => __('messages.validation.doctor_required'),
            'service_id.required' => __('messages.validation.service_required'),
            'scheduled_at.required' => __('messages.validation.datetime_required'),
            'scheduled_at.date' => __('messages.validation.datetime_valid'),
            'scheduled_at.after_or_equal' => __('messages.validation.datetime_after_today'),
            'status.prohibited' => __('messages.validation.status_not_allowed'),
        ];
    }

    public function attributes(): array
    {
        return [
            'patient_id' => __('messages.appointments.fields.patient'),
            'doctor_id' => __('messages.appointments.fields.doctor'),
            'service_id' => __('messages.appointments.fields.service'),
            'scheduled_at' => __('messages.appointments.fields.scheduled_at'),
            'status' => __('messages.appointments.fields.status'),
        ];
    }
}
