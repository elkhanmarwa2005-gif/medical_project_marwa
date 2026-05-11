<x-mail::message>
# {{ __('notification.greeting') }},

@if($statusAction === 'accepted')
{{ __('appointments.status.accepted') }}
@elseif($statusAction === 'rejected')
{{ __('appointments.status.rejected') }}
@elseif($statusAction === 'cancelled_by_patient')
{{ __('appointments.status.cancelled_by_patient') }}
@elseif($statusAction === 'completed')
{{ __('appointments.status.completed') }}
@endif

**{{ __('email.details') }}**
- **{{ __('appointments.patient') }} :** {{ $appointment->patient->name ?? __('appointments.unknown') }}
- **{{ __('pdf.doctor') }} :** {{ __('common.dr') }} {{ $appointment->medecin->name ?? __('appointments.unknown') }}
- **{{ __('pdf.service') }} :** {{ $appointment->service->nom ?? __('appointments.unknown') }}
- **{{ __('appointments.date') }} :** {{ $appointment->date_rdv->format('d/m/Y H:i') }}

<x-mail::button :url="config('app.url') . '/dashboard'">
{{ __('email.view_dashboard') }}
</x-mail::button>

{{ __('email.regards') }},<br>
{{ config('app.name') }}
</x-mail::message>
