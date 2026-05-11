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
        
        if (!$user->isDoctor()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $startStr = $request->query('start');
        $endStr = $request->query('end');

        if (!$startStr || !$endStr) {
            return response()->json([]);
        }

        $start = \Carbon\Carbon::parse($startStr);
        $end = \Carbon\Carbon::parse($endStr);

        // Fetch appointments for this doctor in the range with eager loading
        $appointments = Appointment::with('patient:id,name')
            ->where('doctor_id', $user->id)
            ->whereBetween('date_rdv', [$start, $end])
            ->get();

        $events = $appointments->map(function ($rdv) {
            $color = match($rdv->statut) {
                'pending' => '#eab308', 
                'accepted' => '#10b981', 
                'rejected' => '#ef4444', 
                'cancelled_by_patient' => '#9ca3af', 
                'completed' => '#059669', 
                default => '#9ca3af',
            };

            return [
                'id' => $rdv->id,
                'title' => ($rdv->patient->name ?? 'Patient') . ' - ' . __("appointments.status.{$rdv->statut}"),
                'start' => $rdv->date_rdv->toIso8601String(),
                'end' => $rdv->date_rdv->copy()->addMinutes(30)->toIso8601String(),
                'backgroundColor' => $color,
                'borderColor' => $color,
                'extendedProps' => [
                    'statut' => $rdv->statut,
                    'motif' => $rdv->motif,
                    'patient_name' => $rdv->patient->name ?? 'Inconnu'
                ]
            ];
        });

        // Optimize Availabilities: Key them by day of week for O(1) lookup
        $availabilities = Availability::where('user_id', $user->id)
            ->where('is_available', true)
            ->get()
            ->keyBy('day_of_week');

        $availabilityEvents = [];
        
        if ($availabilities->isNotEmpty()) {
            $period = \Carbon\CarbonPeriod::create($start->copy()->startOfDay(), $end->copy()->endOfDay());

            foreach ($period as $date) {
                $dayName = strtolower($date->format('l'));
                $av = $availabilities->get($dayName);
                
                if ($av) {
                    $dateStr = $date->format('Y-m-d');
                    $availabilityEvents[] = [
                        'title' => 'Disponible',
                        'start' => $dateStr . 'T' . $av->start_time,
                        'end' => $dateStr . 'T' . $av->end_time,
                        'display' => 'background',
                        'backgroundColor' => '#dcfce7', 
                        'allDay' => false
                    ];
                }
            }
        }

        return response()->json(array_merge($events->toArray(), $availabilityEvents));
    }

    public function getAvailabilities(Request $request)
    {
        $user = $request->user();
        if (!$user->isDoctor()) return response()->json(['message' => 'Unauthorized'], 403);

        $availabilities = Availability::where('user_id', $user->id)->get();
        return response()->json($availabilities);
    }

    public function saveAvailabilities(Request $request)
    {
        $user = $request->user();
        if (!$user->isDoctor()) return response()->json(['message' => 'Unauthorized'], 403);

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
        if (!$user->isDoctor()) abort(403);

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
