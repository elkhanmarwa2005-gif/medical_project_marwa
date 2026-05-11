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
        $medecins = User::where('role', 'medecin')->get();
        
        $user = Auth::user();
        
        $query = Appointment::with(['patient', 'medecin', 'service']);

        if ($user->role !== 'admin') {
            if ($user->isMedecin()) {
                $query->where('medecin_id', $user->id);
            } else {
                $query->where('user_id', $user->id);
            }
        }

        $appointmentsPaginated = $query->orderBy('date_rdv', 'desc')->paginate(10);

        // Transformation identique à l'API pour la cohérence
        $appointmentsPaginated->getCollection()->transform(function ($rdv) {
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
            ];
        });
        
        return view('appointments.index', [
            'services' => $services,
            'medecins' => $medecins,
            'initialAppointments' => $appointmentsPaginated->items(),
            'initialLastPage' => $appointmentsPaginated->lastPage(),
        ]);
    }

    private function notifyStatusChange(Appointment $appointment, $status)
    {
        try {
            if (in_array($status, ['accepted', 'rejected', 'completed'])) {
                $appointment->patient->notify(new \App\Notifications\AppointmentStatusNotification($appointment, $status));
            }
            if ($status === 'cancelled_by_patient') {
                $appointment->medecin->notify(new \App\Notifications\AppointmentStatusNotification($appointment, $status));
            }
            \Illuminate\Support\Facades\Mail::to($appointment->patient->email)
                ->send(new \App\Mail\AppointmentStatusUpdated($appointment, $status));
        } catch (\Exception $e) { }
    }

    public function accept(Appointment $appointment)
    {
        if (!auth()->user()->isMedecin() || $appointment->medecin_id !== auth()->id()) abort(403);
        $appointment->update(['statut' => 'accepted']);
        $this->notifyStatusChange($appointment, 'accepted');
        return response()->json(['success' => true]);
    }

    public function reject(Appointment $appointment)
    {
        if (!auth()->user()->isMedecin() || $appointment->medecin_id !== auth()->id()) abort(403);
        $appointment->update(['statut' => 'rejected']);
        $this->notifyStatusChange($appointment, 'rejected');
        return response()->json(['success' => true]);
    }

    public function complete(Appointment $appointment)
    {
        if (!auth()->user()->isMedecin() || $appointment->medecin_id !== auth()->id()) abort(403);
        $appointment->update(['statut' => 'completed']);
        $this->notifyStatusChange($appointment, 'completed');
        return response()->json(['success' => true]);
    }

    public function cancel(Appointment $appointment)
    {
        if (auth()->user()->isMedecin() && $appointment->medecin_id !== auth()->id()) abort(403);
        if (auth()->user()->isPatient() && $appointment->user_id !== auth()->id()) abort(403);
        $appointment->update(['statut' => 'cancelled_by_patient']);
        $this->notifyStatusChange($appointment, 'cancelled_by_patient');
        return response()->json(['success' => true]);
    }
}