<x-mail::message>
# Bonjour {{ $appointment->patient->name ?? 'Patient' }},

@if($statusAction === 'accepted')
Votre rendez-vous a été **confirmé** avec succès.
@elseif($statusAction === 'rejected')
Votre demande de rendez-vous a malheureusement été **refusée** par le médecin.
@elseif($statusAction === 'cancelled_by_patient')
Votre rendez-vous a été **annulé** comme demandé.
@endif

**Détails du rendez-vous :**
- **Médecin :** Dr. {{ $appointment->medecin->name ?? 'Non assigné' }}
- **Service :** {{ $appointment->service->nom ?? 'Général' }}
- **Date :** {{ $appointment->date_rdv->format('d/m/Y à H:i') }}

@if($statusAction === 'accepted')
Nous vous prions de vous présenter 10 minutes avant l'heure prévue.
@endif

<x-mail::button :url="config('app.url') . '/dashboard'">
Voir mes rendez-vous
</x-mail::button>

Cordialement,<br>
{{ config('app.name') }}
</x-mail::message>
