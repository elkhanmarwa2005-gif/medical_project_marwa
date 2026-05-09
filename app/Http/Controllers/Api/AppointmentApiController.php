<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isMedecin = $user->isMedecin() ?? false;
        
        $search = $request->query('search');
        $status = $request->query('status');
        $sort = $request->query('sort', 'date_rdv');
        $direction = $request->query('direction', 'desc');

        $query = Appointment::with(['patient', 'medecin', 'service'])
            ->when(!$isMedecin, fn($q) => $q->where('user_id', $user->id))
            ->when($isMedecin, fn($q) => $q->where('medecin_id', $user->id));

        if ($search) {
            $query->where(function ($q) use ($search, $isMedecin) {
                if ($isMedecin) {
                    $q->whereHas('patient', fn($q) => $q->where('name', 'like', "%{$search}%"));
                } else {
                    $q->whereHas('medecin', fn($q) => $q->where('name', 'like', "%{$search}%"));
                }
                $q->orWhereHas('service', fn($q) => $q->where('nom', 'like', "%{$search}%"))
                  ->orWhere('motif', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('statut', $status);
        }

        $appointments = $query->orderBy($sort, $direction)->paginate(10);

        // Transform collection to add helper properties
        $appointments->getCollection()->transform(function ($rdv) {
            return [
                'id' => $rdv->id,
                'patient_name' => $rdv->patient->name ?? 'Inconnu',
                'medecin_name' => $rdv->medecin->name ?? 'Inconnu',
                'service_name' => $rdv->service->nom ?? 'Inconnu',
                'date_rdv' => $rdv->date_rdv->format('Y-m-d\TH:i'),
                'date_formatted' => $rdv->date_rdv->format('d/m/Y H:i'),
                'motif' => $rdv->motif,
                'statut' => $rdv->statut,
                'statut_label' => __("appointments.status.{$rdv->statut}"),
                'color' => match($rdv->statut) {
                    'pending' => 'yellow',
                    'accepted' => 'green',
                    'rejected' => 'red',
                    'cancelled_by_patient' => 'gray',
                    'completed' => 'emerald',
                    default => 'gray',
                }
            ];
        });

        return response()->json($appointments);
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'medecin_id' => 'required|exists:users,id',
            'date_rdv' => 'required|date|after:now',
            'motif' => 'required|string|max:255',
        ]);

        $rdv = Appointment::create([
            'user_id' => $request->user()->id,
            'service_id' => $request->service_id,
            'medecin_id' => $request->medecin_id,
            'date_rdv' => $request->date_rdv,
            'motif' => $request->motif,
            'statut' => 'pending',
        ]);

        return response()->json([
            'message' => __('appointments.created_success'),
            'appointment' => $rdv
        ], 201);
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'statut' => 'required|in:pending,accepted,rejected,cancelled_by_patient,completed'
        ]);

        $user = $request->user();
        
        // Ensure user can update
        if (!$user->isMedecin() && $appointment->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($user->isMedecin() && $appointment->medecin_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $appointment->update(['statut' => $request->statut]);

        // Envoyer les notifications
        if (in_array($request->statut, ['accepted', 'rejected', 'completed', 'cancelled_by_patient'])) {
            try {
                // Notifier le patient si le médecin change le statut
                if (in_array($request->statut, ['accepted', 'rejected', 'completed'])) {
                    $appointment->patient->notify(new \App\Notifications\AppointmentStatusNotification($appointment, $request->statut));
                }
                
                // Notifier le médecin si le patient annule
                if ($request->statut === 'cancelled_by_patient') {
                    $appointment->medecin->notify(new \App\Notifications\AppointmentStatusNotification($appointment, $request->statut));
                }

                // Mail en fallback
                \Illuminate\Support\Facades\Mail::to($appointment->patient->email)
                    ->send(new \App\Mail\AppointmentStatusUpdated($appointment, $request->statut));
            } catch (\Exception $e) {
                // Ne pas bloquer si erreur mail
            }
        }

        return response()->json([
            'message' => __('appointments.updated_success'),
            'statut' => $appointment->statut
        ]);
    }
}
