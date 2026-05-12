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
        
        if (!$user) {
            return response()->json(['data' => [], 'message' => 'Unauthenticated'], 401);
        }

        $isDoctor = $user->isDoctor();
        
        $search = $request->query('search');
        $status = $request->query('status');
        $sort = $request->query('sort', 'date_rdv');
        $direction = $request->query('direction', 'desc');

        $query = Appointment::with(['patient', 'doctor', 'service']);

        // Scope the query based on role
        if ($isDoctor) {
            $query->where('doctor_id', $user->id);
        } else {
            $query->where('user_id', $user->id);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('patient', fn($pq) => $pq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('doctor', fn($mq) => $mq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('service', fn($sq) => $sq->where('nom', 'like', "%{$search}%"))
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
                'doctor_name' => $rdv->doctor->name ?? 'Inconnu',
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
            'doctor_id' => 'required|exists:users,id',
            'date_rdv' => 'required|date|after:now',
            'motif' => 'required|string|max:255',
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            $rdv = Appointment::create([
                'user_id' => $request->user()->id,
                'service_id' => $request->service_id,
                'doctor_id' => $request->doctor_id,
                'date_rdv' => $request->date_rdv,
                'motif' => $request->motif,
                'statut' => 'pending',
            ]);

            // Notifications
            $doctor = $rdv->doctor;
            $doctor->notify(new \App\Notifications\AppointmentCreatedNotification($rdv));
            
            // Mail will be sent via Notification if configured, or manually if requested
            // The notification already has ShouldQueue and toMail.
            // But if user wants separate Mail class:
            // \Illuminate\Support\Facades\Mail::to($doctor->email)->send(new \App\Mail\AppointmentCreatedMail($rdv));

            return response()->json([
                'message' => __('appointments.created_success'),
                'appointment' => $rdv
            ], 201);
        });
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'statut' => 'required|in:pending,accepted,rejected,cancelled_by_patient'
        ]);

        $user = $request->user();
        $newStatus = $request->statut;
        
        // Validation des droits
        if ($user->isDoctor() && $appointment->doctor_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        if ($user->isPatient() && $appointment->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return \Illuminate\Support\Facades\DB::transaction(function () use ($appointment, $newStatus) {
            $oldStatus = $appointment->statut;
            $appointment->update(['statut' => $newStatus]);

            // Logique de notification par statut
            if ($newStatus === 'accepted') {
                $appointment->patient->notify(new \App\Notifications\AppointmentAcceptedNotification($appointment));
            } elseif ($newStatus === 'rejected') {
                $appointment->patient->notify(new \App\Notifications\AppointmentRejectedNotification($appointment));
            } elseif ($newStatus === 'cancelled_by_patient') {
                $appointment->doctor->notify(new \App\Notifications\AppointmentCancelledNotification($appointment));
            }

            return response()->json([
                'message' => __('appointments.updated_success'),
                'statut' => $appointment->statut
            ]);
        });
    }
    public function availableDoctors(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'service_id' => 'required|exists:services,id'
        ]);

        $date = \Carbon\Carbon::parse($request->date);
        $dayOfWeek = strtolower($date->format('l'));

        // Fetch doctors for this service who have availability for this day of week
        $doctors = \App\Models\User::where('role', 'doctor')
            ->where('service_id', $request->service_id)
            ->whereHas('availabilities', function($q) use ($dayOfWeek) {
                $q->where('day_of_week', $dayOfWeek)
                  ->where('is_available', true);
            })
            ->get(['id', 'name', 'specialite']);

        return response()->json($doctors);
    }

    public function availableSlots(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'doctor_id' => 'required|exists:users,id'
        ]);

        $date = \Carbon\Carbon::parse($request->date);
        $dayOfWeek = strtolower($date->format('l'));

        // 1. Get doctor's availability for that day
        $availability = \App\Models\Availability::where('user_id', $request->doctor_id)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_available', true)
            ->first();

        if (!$availability) {
            return response()->json([]);
        }

        // 2. Generate 30-min slots
        $start = \Carbon\Carbon::parse($date->format('Y-m-d') . ' ' . $availability->start_time);
        $end = \Carbon\Carbon::parse($date->format('Y-m-d') . ' ' . $availability->end_time);
        
        $slots = [];
        $current = clone $start;

        // 3. Get existing appointments for that doctor on that date
        $existingRdv = Appointment::where('doctor_id', $request->doctor_id)
            ->whereDate('date_rdv', $date->format('Y-m-d'))
            ->whereIn('statut', ['pending', 'accepted'])
            ->get()
            ->pluck('date_rdv')
            ->map(fn($d) => $d->format('H:i'))
            ->toArray();

        while ($current < $end) {
            $timeStr = $current->format('H:i');
            
            // Exclude if already booked OR if it's today and the time has passed
            $isPast = ($date->isToday() && $current->isPast());
            
            if (!in_array($timeStr, $existingRdv) && !$isPast) {
                $slots[] = $timeStr;
            }
            
            $current->addMinutes(30);
        }

        return response()->json($slots);
    }
}
