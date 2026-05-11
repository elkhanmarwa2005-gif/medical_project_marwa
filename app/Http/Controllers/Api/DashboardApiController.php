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
        $isDoctor = $user->isDoctor();

        $totalRdv = Appointment::when(!$isDoctor, fn($q) => $q->where('user_id', $user->id))
            ->when($isDoctor, fn($q) => $q->where('doctor_id', $user->id))
            ->count();

        $rdvAujourdhui = Appointment::whereDate('date_rdv', today())
            ->when(!$isDoctor, fn($q) => $q->where('user_id', $user->id))
            ->when($isDoctor, fn($q) => $q->where('doctor_id', $user->id))
            ->count();

        $rdvEnAttente = Appointment::where('statut', 'pending')
            ->when(!$isDoctor, fn($q) => $q->where('user_id', $user->id))
            ->when($isDoctor, fn($q) => $q->where('doctor_id', $user->id))
            ->count();

        // For doctor: total unique patients, for patient: confirmed rdvs
        $totalPatients = $isDoctor ? Appointment::where('doctor_id', $user->id)->distinct('user_id')->count('user_id') : null;
        $rdvConfirmes = !$isDoctor ? Appointment::where('statut', 'accepted')->where('user_id', $user->id)->count() : null;
        $rdvProchain = !$isDoctor ? Appointment::where('statut', 'accepted')->whereDate('date_rdv', '>=', today())->where('user_id', $user->id)->count() : null;

        // Recent Activity
        $recentActivity = Appointment::with(['patient', 'service'])
            ->when(!$isDoctor, fn($q) => $q->where('user_id', $user->id))
            ->when($isDoctor, fn($q) => $q->where('doctor_id', $user->id))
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

        // Charts Data
        $sevenDaysAgo = today()->subDays(6);
        $chartRawData = Appointment::when(!$isDoctor, fn($q) => $q->where('user_id', $user->id))
            ->when($isDoctor, fn($q) => $q->where('doctor_id', $user->id))
            ->whereDate('date_rdv', '>=', $sevenDaysAgo)
            ->selectRaw("DATE(date_rdv) as date, count(*) as count")
            ->groupBy('date')
            ->get()
            ->pluck('count', 'date');

        $chartData = [
            'labels' => [],
            'values' => []
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i)->format('Y-m-d');
            $chartData['labels'][] = \Carbon\Carbon::parse($date)->format('d/m');
            $chartData['values'][] = $chartRawData[$date] ?? 0;
        }

        return response()->json([
            'isDoctor' => $isDoctor,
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
