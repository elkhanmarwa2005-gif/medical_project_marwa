<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px; }
        .header { background: linear-gradient(135deg, #2ecc71, #27ae60); color: white; padding: 20px; border-radius: 8px 8px 0 0; text-align: center; }
        .content { padding: 20px; }
        .footer { text-align: center; font-size: 0.8em; color: #718096; margin-top: 20px; }
        .button { display: inline-block; padding: 12px 24px; background-color: #27ae60; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 20px; }
        .info-box { background-color: #f8fafc; border-left: 4px solid #27ae60; padding: 15px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Consultation terminée</h1>
        </div>
        <div class="content">
            <p>Bonjour {{ $appointment->patient->name }},</p>
            <p>Votre consultation avec le Dr. <strong>{{ $appointment->doctor->name }}</strong> est maintenant terminée.</p>
            
            <div class="info-box">
                <p><strong>Service :</strong> {{ $appointment->service->nom }}</p>
                <p><strong>Date :</strong> {{ $appointment->date_rdv->format('d/m/Y H:i') }}</p>
            </div>

            <p>Nous espérons que tout s'est bien passé. Vous pouvez retrouver le récapitulatif de votre rendez-vous dans votre espace patient.</p>
            
            <a href="{{ route('dashboard') }}" class="button">Voir mon espace</a>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.
        </div>
    </div>
</body>
</html>
