<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation de Rendez-vous</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; line-height: 1.6; font-size: 14px; }
        .header { text-align: center; margin-bottom: 40px; border-bottom: 2px solid #10b981; padding-bottom: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: #10b981; margin-bottom: 10px; }
        .title { font-size: 20px; text-transform: uppercase; letter-spacing: 1px; color: #374151; }
        .details { margin-bottom: 30px; }
        .details table { w-full; border-collapse: collapse; }
        .details th { text-align: left; padding: 10px; background-color: #f3f4f6; width: 40%; color: #4b5563; }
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
        <div class="title">Fiche de Rendez-vous</div>
        <p>Généré le {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="details">
        <h3>Informations du Patient</h3>
        <table>
            <tr>
                <th>Nom du Patient</th>
                <td>{{ $appointment->patient->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $appointment->patient->email ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <div class="details">
        <h3>Détails de la Consultation</h3>
        <table>
            <tr>
                <th>Date et Heure</th>
                <td><strong>{{ $appointment->date_rdv->format('d/m/Y à H:i') }}</strong></td>
            </tr>
            <tr>
                <th>Médecin Traitant</th>
                <td>Dr. {{ $appointment->medecin->name ?? 'Non assigné' }}</td>
            </tr>
            <tr>
                <th>Service Médical</th>
                <td>{{ $appointment->service->nom ?? 'Général' }}</td>
            </tr>
            <tr>
                <th>Motif de la visite</th>
                <td>{{ $appointment->motif ?? 'Aucun motif renseigné' }}</td>
            </tr>
            <tr>
                <th>Statut du RDV</th>
                <td>
                    @if($appointment->statut === 'accepted')
                        <span class="badge badge-accepted">Confirmé</span>
                    @else
                        <span class="badge badge-pending">{{ ucfirst(str_replace('_', ' ', $appointment->statut)) }}</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Merci de vous présenter 15 minutes avant l'heure de votre rendez-vous.</p>
        <p>MediCare - Votre santé, notre priorité.</p>
    </div>

</body>
</html>
