<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardApiController extends Controller
{
    public function stats(Request $request)
    {
        $user = $request->user();
        $isMedecin = $user->isMedecin() ?? false; // Assuming isMedecin method exists or we check role

        $totalRdv = Appointment::when(!$isMedecin, fn($q) => $q->where('user_id', $user->id))
            ->when($isMedecin, fn($q) => $q->where('medecin_id', $user->id))
            ->count();

        $rdvAujourdhui = Appointment::whereDate('date_rdv', today())
            ->when(!$isMedecin, fn($q) => $q->where('user_id', $user->id))
            ->when($isMedecin, fn($q) => $q->where('medecin_id', $user->id))
            ->count();

        $rdvEnAttente = Appointment::where('statut', 'pending')
            ->when(!$isMedecin, fn($q) => $q->where('user_id', $user->id))
            ->when($isMedecin, fn($q) => $q->where('medecin_id', $user->id))
            ->count();

        // For doctor: total patients, for patient: confirmed rdvs
        $totalPatients = $isMedecin ? User::where('role', 'patient')->count() : null;
        $rdvConfirmes = !$isMedecin ? Appointment::where('statut', 'accepted')->where('user_id', $user->id)->count() : null;
        $rdvProchain = !$isMedecin ? Appointment::where('statut', 'accepted')->whereDate('date_rdv', '>=', today())->where('user_id', $user->id)->count() : null;

        // Recent Activity
        $recentActivity = Appointment::with(['patient', 'service'])
            ->when(!$isMedecin, fn($q) => $q->where('user_id', $user->id))
            ->when($isMedecin, fn($q) => $q->where('medecin_id', $user->id))
            ->latest('created_at')
            ->take(5)
            ->get()
            ->map(function ($rdv) {
                return [
                    'id' => $rdv->id,
                    'patient_name' => $rdv->patient->name ?? 'Inconnu',
                    'service_name' => $rdv->service->nom ?? 'Inconnu',
                    'date' => $rdv->date_rdv->format('d/m/Y H:i'),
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

        // Charts Data (Mocked or Real)
        $chartData = [
            'months' => ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil'],
            'appointments' => [12, 19, 15, 25, 22, 30, 28] // Real data would group by month
        ];

        return response()->json([
            'isMedecin' => $isMedecin,
            'stats' => [
                'total_rdv' => $totalRdv,
                'rdv_aujourdhui' => $rdvAujourdhui,
                'rdv_en_attente' => $rdvEnAttente,
                'total_patients' => $totalPatients,
                'rdv_confirmes' => $rdvConfirmes,
                'rdv_prochain' => $rdvProchain,
            ],
            'recent' => $recentActivity,
            'charts' => $chartData
        ]);
    }
}
