<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Availability;
use Illuminate\Http\Request;

class DoctorApiController extends Controller
{
    public function events(Request $request)
    {
        $user = $request->user();
        
        if (!$user->isMedecin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $start = $request->query('start');
        $end = $request->query('end');

        // Fetch appointments for this doctor in the range
        $appointments = Appointment::with('patient')
            ->where('medecin_id', $user->id)
            ->whereBetween('date_rdv', [$start, $end])
            ->get();

        $events = $appointments->map(function ($rdv) {
            $color = match($rdv->statut) {
                'pending' => '#eab308', // yellow-500
                'accepted' => '#10b981', // emerald-500
                'rejected' => '#ef4444', // red-500
                'cancelled_by_patient' => '#9ca3af', // gray-400
                'completed' => '#059669', // emerald-600
                default => '#9ca3af',
            };

            return [
                'id' => $rdv->id,
                'title' => ($rdv->patient->name ?? 'Patient') . ' - ' . __("appointments.status.{$rdv->statut}"),
                'start' => $rdv->date_rdv->format('Y-m-d\TH:i:s'),
                'end' => $rdv->date_rdv->addMinutes(30)->format('Y-m-d\TH:i:s'), // Assuming 30min slots
                'backgroundColor' => $color,
                'borderColor' => $color,
                'extendedProps' => [
                    'statut' => $rdv->statut,
                    'motif' => $rdv->motif,
                    'patient_name' => $rdv->patient->name ?? 'Inconnu'
                ]
            ];
        });

        return response()->json($events);
    }

    public function getAvailabilities(Request $request)
    {
        $user = $request->user();
        if (!$user->isMedecin()) return response()->json(['message' => 'Unauthorized'], 403);

        $availabilities = Availability::where('user_id', $user->id)->get();
        return response()->json($availabilities);
    }

    public function saveAvailabilities(Request $request)
    {
        $user = $request->user();
        if (!$user->isMedecin()) return response()->json(['message' => 'Unauthorized'], 403);

        $request->validate([
            'availabilities' => 'required|array',
            'availabilities.*.day_of_week' => 'required|string',
            'availabilities.*.start_time' => 'required|date_format:H:i',
            'availabilities.*.end_time' => 'required|date_format:H:i|after:availabilities.*.start_time',
            'availabilities.*.is_available' => 'required|boolean',
        ]);

        // Delete old and insert new (simple sync)
        Availability::where('user_id', $user->id)->delete();
        
        $insertData = [];
        foreach ($request->availabilities as $av) {
            $insertData[] = [
                'user_id' => $user->id,
                'day_of_week' => $av['day_of_week'],
                'start_time' => $av['start_time'],
                'end_time' => $av['end_time'],
                'is_available' => $av['is_available'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Availability::insert($insertData);

        return response()->json(['message' => 'Disponibilités mises à jour avec succès']);
    }
}
