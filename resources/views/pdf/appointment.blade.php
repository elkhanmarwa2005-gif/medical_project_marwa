<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('pdf.title') }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; line-height: 1.6; font-size: 14px; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
        .header { text-align: center; margin-bottom: 40px; border-bottom: 2px solid #10b981; padding-bottom: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: #10b981; margin-bottom: 10px; }
        .title { font-size: 20px; text-transform: uppercase; letter-spacing: 1px; color: #374151; }
        .details { margin-bottom: 30px; }
        .details table { width: 100%; border-collapse: collapse; }
        .details th { text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; padding: 10px; background-color: #f3f4f6; width: 40%; color: #4b5563; }
        .details td { padding: 10px; border-bottom: 1px solid #e5e7eb; }
        .footer { position: absolute; bottom: 30px; width: 100%; text-align: center; font-size: 12px; color: #6b7280; border-top: 1px solid #e5e7eb; padding-top: 10px; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .badge-accepted { background-color: #d1fae5; color: #065f46; }
        .badge-pending { background-color: #fef3c7; color: #92400e; }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo">MediCare</div>
        <div class="title">{{ __('pdf.title') }}</div>
        <p>{{ __('pdf.generated_at') }} {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="details">
        <h3>{{ __('pdf.patient_info') }}</h3>
        <table>
            <tr>
                <th>{{ __('pdf.patient_name') }}</th>
                <td>{{ $appointment->patient->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>{{ __('auth.email') }}</th>
                <td>{{ $appointment->patient->email ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <div class="details">
        <h3>{{ __('pdf.consultation_details') }}</h3>
        <table>
            <tr>
                <th>{{ __('pdf.date_time') }}</th>
                <td><strong>{{ $appointment->date_rdv->format('d/m/Y H:i') }}</strong></td>
            </tr>
            <tr>
                <th>{{ __('pdf.doctor') }}</th>
                <td>{{ __('common.dr') }} {{ $appointment->doctor->name ?? __('appointments.unknown') }}</td>
            </tr>
            <tr>
                <th>{{ __('pdf.service') }}</th>
                <td>{{ $appointment->service->nom ?? __('appointments.unknown') }}</td>
            </tr>
            <tr>
                <th>{{ __('appointments.motif') }}</th>
                <td>{{ $appointment->motif ?? __('appointments.no_motif') }}</td>
            </tr>
            <tr>
                <th>{{ __('appointments.status_label') }}</th>
                <td>
                    @if($appointment->statut === 'accepted')
                        <span class="badge badge-accepted">{{ __('appointments.status.accepted') }}</span>
                    @else
                        <span class="badge badge-pending">{{ __('appointments.status.' . $appointment->statut) }}</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>{{ __('pdf.footer_note') }}</p>
        <p>{{ __('pdf.slogan') }}</p>
    </div>

</body>
</html>
