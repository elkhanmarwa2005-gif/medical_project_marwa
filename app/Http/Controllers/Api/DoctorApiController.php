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

        // Fetch availabilities
        $availabilities = \App\Models\Availability::where('user_id', $user->id)
            ->where('is_available', true)
            ->get();

        $availabilityEvents = [];
        
        // FullCalendar sends 'start' and 'end' as ISO strings
        // We iterate through the period to create explicit events
        try {
            $period = \Carbon\CarbonPeriod::create(
                \Carbon\Carbon::parse($start)->startOfDay(), 
                \Carbon\Carbon::parse($end)->endOfDay()
            );

            foreach ($period as $date) {
                $dayName = strtolower($date->format('l'));
                $av = $availabilities->where('day_of_week', $dayName)->first();
                
                if ($av) {
                    $availabilityEvents[] = [
                        'title' => 'Disponible',
                        'start' => $date->format('Y-m-d') . 'T' . substr($av->start_time, 0, 8),
                        'end' => $date->format('Y-m-d') . 'T' . substr($av->end_time, 0, 8),
                        'display' => 'background',
                        'backgroundColor' => '#dcfce7', // bg-emerald-100
                        'allDay' => false
                    ];
                }
            }
        } catch (\Exception $e) {
            // Fallback or log
        }

        // Merge both
        $allEvents = $events->toArray();
        foreach ($availabilityEvents as $avEvent) {
            $allEvents[] = $avEvent;
        }

        return response()->json($allEvents);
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
            'availabilities.*.start_time' => 'required_if:availabilities.*.is_available,1,true|nullable|date_format:H:i',
            'availabilities.*.end_time' => 'required_if:availabilities.*.is_available,1,true|nullable|date_format:H:i',
            'availabilities.*.is_available' => 'nullable',
        ]);

        // Delete old
        Availability::where('user_id', $user->id)->delete();
        
        $insertData = [];
        foreach ($request->availabilities as $av) {
            $isAvailable = filter_var($av['is_available'] ?? false, FILTER_VALIDATE_BOOLEAN);
            
            // Only insert if available and times are set
            if ($isAvailable && !empty($av['start_time']) && !empty($av['end_time'])) {
                $insertData[] = [
                    'user_id' => $user->id,
                    'day_of_week' => $av['day_of_week'],
                    'start_time' => $av['start_time'],
                    'end_time' => $av['end_time'],
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        if (!empty($insertData)) {
            Availability::insert($insertData);
        }

        return response()->json(['message' => 'Disponibilités mises à jour avec succès']);
    }

    public function saveAvailabilitiesWeb(Request $request)
    {
        $user = $request->user();
        if (!$user->isMedecin()) abort(403);

        $request->validate([
            'availabilities' => 'required|array',
            'availabilities.*.day_of_week' => 'required|string',
            'availabilities.*.start_time' => 'nullable|date_format:H:i',
            'availabilities.*.end_time' => 'nullable|date_format:H:i',
            'availabilities.*.is_available' => 'nullable',
        ]);

        Availability::where('user_id', $user->id)->delete();
        
        $insertData = [];
        foreach ($request->availabilities as $av) {
            $isAvailable = isset($av['is_available']) && ($av['is_available'] == "1" || $av['is_available'] === true);
            
            if ($isAvailable && !empty($av['start_time']) && !empty($av['end_time'])) {
                $insertData[] = [
                    'user_id' => $user->id,
                    'day_of_week' => $av['day_of_week'],
                    'start_time' => $av['start_time'],
                    'end_time' => $av['end_time'],
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        if (!empty($insertData)) {
            Availability::insert($insertData);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Disponibilités enregistrées avec succès.',
                'data' => Availability::where('user_id', $user->id)->get()
            ]);
        }

        return redirect()->back()->with('success', 'Disponibilités enregistrées avec succès.');
    }
}
