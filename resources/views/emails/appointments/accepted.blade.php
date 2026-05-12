<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; line-height: 1.6; }
        .container { width: 100%; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px; }
        .header { text-align: center; padding-bottom: 20px; border-bottom: 2px solid #10b981; }
        .content { padding: 20px 0; }
        .footer { text-align: center; font-size: 12px; color: #777; border-top: 1px solid #eee; padding-top: 20px; }
        .btn { display: inline-block; padding: 10px 20px; background-color: #10b981; color: #fff; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .info-box { background-color: #f9fafb; border-radius: 8px; padding: 15px; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="color: #10b981;">MediCare</h2>
        </div>
        <div class="content">
            <h3>{{ __('notification.greeting') }}</h3>
            <p>{{ __('notification.appointment_accepted_line', ['doctor' => $appointment->doctor->name, 'date' => $appointment->date_rdv->format('d/m/Y H:i')]) }}</p>
            
            <div class="info-box">
                <strong>{{ __('appointments.service') }}:</strong> {{ $appointment->service->nom }}<br>
                <strong>{{ __('appointments.date') }}:</strong> {{ $appointment->date_rdv->format('d/m/Y H:i') }}
            </div>

            <p style="text-align: center;">
                <a href="{{ route('dashboard') }}" class="btn">{{ __('notification.action') }}</a>
            </p>
        </div>
        <div class="footer">
            <p>{{ __('notification.thanks') }}</p>
            <p>&copy; {{ date('Y') }} MediCare. {{ __('nav.rights') }}</p>
        </div>
    </div>
</body>
</html>
