<x-mail::message>
# Bonjour,

@if($statusAction === 'accepted')
Le rendez-vous a été **confirmé** avec succès.
@elseif($statusAction === 'rejected')
Le rendez-vous a été **refusé**.
@elseif($statusAction === 'cancelled_by_patient')
Le patient a **annulé** son rendez-vous.
@elseif($statusAction === 'completed')
La consultation est maintenant marquée comme **terminée**.
@endif

**Détails du rendez-vous :**
- **Patient :** {{ $appointment->patient->name ?? 'Inconnu' }}
- **Médecin :** Dr. {{ $appointment->medecin->name ?? 'Non assigné' }}
- **Service :** {{ $appointment->service->nom ?? 'Général' }}
- **Date :** {{ $appointment->date_rdv->format('d/m/Y à H:i') }}

<x-mail::button :url="config('app.url') . '/dashboard'">
Voir l'espace de gestion
</x-mail::button>

Cordialement,<br>
{{ config('app.name') }}
</x-mail::message>
