<x-mail::message>
# {{ __('messages.mail.heading') }}

{{ __('messages.mail.intro') }}

<x-mail::panel>
**{{ __('messages.appointments.fields.patient') }}:** {{ $appointment->patient->name }}  
**{{ __('messages.appointments.fields.doctor') }}:** {{ $appointment->doctor->name }}  
**{{ __('messages.appointments.fields.service') }}:** {{ $appointment->service->name }}  
**{{ __('messages.appointments.fields.scheduled_at') }}:** {{ $appointment->scheduled_at->translatedFormat('d M Y · H:i') }}  
**{{ __('messages.appointments.fields.status') }}:** {{ __('messages.statuses.'.$appointment->status) }}
</x-mail::panel>

{{ __('messages.mail.thanks') }}<br>
{{ __('messages.brand.name') }}
</x-mail::message>
