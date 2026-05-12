<?php

namespace App\Http\Controllers;

use App\Mail\AppointmentConfirmation;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AppointmentController extends Controller
{
    public function index()
    {
        $services = Service::where('actif', true)->get();
        $doctors = User::where('role', 'doctor')->get();
        
        $user = Auth::user();
        
        $query = Appointment::with(['patient', 'doctor', 'service']);
        
        if ($user->isDoctor()) {
            $query->where('doctor_id', $user->id);
        } else {
            $query->where('user_id', $user->id);
        }

        $appointmentsPaginated = $query->orderBy('date_rdv', 'desc')->paginate(10);

        // Transformation identique à l'API pour la cohérence
        $appointmentsPaginated->getCollection()->transform(function ($rdv) {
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
            ];
        });
        
        return view('appointments.index', [
            'services' => $services,
            'doctors' => $doctors,
            'initialAppointments' => $appointmentsPaginated->items(),
            'initialLastPage' => $appointmentsPaginated->lastPage(),
        ]);
    }

    public function accept(Appointment $appointment)
    {
        if (!auth()->user()->isDoctor() || $appointment->doctor_id !== auth()->id()) abort(403);
        
        \Illuminate\Support\Facades\DB::transaction(function () use ($appointment) {
            $appointment->update(['statut' => 'accepted']);
            $appointment->patient->notify(new \App\Notifications\AppointmentAcceptedNotification($appointment));
        });
        
        return response()->json(['success' => true]);
    }

    public function reject(Appointment $appointment)
    {
        if (!auth()->user()->isDoctor() || $appointment->doctor_id !== auth()->id()) abort(403);
        
        \Illuminate\Support\Facades\DB::transaction(function () use ($appointment) {
            $appointment->update(['statut' => 'rejected']);
            $appointment->patient->notify(new \App\Notifications\AppointmentRejectedNotification($appointment));
        });
        
        return response()->json(['success' => true]);
    }

    public function cancel(Appointment $appointment)
    {
        $user = auth()->user();
        if ($user->isDoctor() && $appointment->doctor_id !== $user->id) abort(403);
        if ($user->isPatient() && $appointment->user_id !== $user->id) abort(403);
        
        \Illuminate\Support\Facades\DB::transaction(function () use ($appointment) {
            $appointment->update(['statut' => 'cancelled_by_patient']);
            $appointment->doctor->notify(new \App\Notifications\AppointmentCancelledNotification($appointment));
        });

        return response()->json(['success' => true]);
    }
}