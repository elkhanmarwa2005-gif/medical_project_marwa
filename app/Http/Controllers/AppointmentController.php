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
    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'medecin', 'service'])
            ->latest();

        // Gestion des rôles : patient ne voit que ses RDV
        if (Auth::user()->isPatient()) {
            $query->where('user_id', Auth::id());
        }

        // Recherche asynchrone
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $appointments = $query->paginate(10)->withQueryString();
        $services     = Service::where('actif', true)->get();
        $medecins     = User::where('role', 'medecin')->get();

        // Réponse JSON pour Axios
        if ($request->expectsJson()) {
            return response()->json([
                'appointments' => $appointments->map(fn($a) => [
                    'id'          => $a->id,
                    'patient'     => $a->patient->name,
                    'medecin'     => $a->medecin?->name ?? '—',
                    'service'     => $a->service->nom,
                    'date_rdv'    => $a->date_rdv->format('d/m/Y H:i'),
                    'statut'      => $a->statut,
                    'statut_label'=> $a->statutLabel(),
                    'statut_color'=> $a->statutColor(),
                    'motif'       => $a->motif,
                ]),
                'total' => $appointments->total(),
            ]);
        }

        return view('appointments.index', compact('appointments', 'services', 'medecins'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id' => 'required|exists:services,id',
            'medecin_id' => 'nullable|exists:users,id',
            'date_rdv'   => 'required|date|after:now',
            'motif'      => 'nullable|string|max:500',
        ]);

        $data['user_id'] = Auth::id();
        $data['statut']  = 'en_attente';

        $appointment = Appointment::create($data);
        $appointment->load(['patient', 'service', 'medecin']);

        // Envoi email de confirmation
        try {
            Mail::to(Auth::user()->email)
                ->send(new AppointmentConfirmation($appointment));
        } catch (\Exception $e) {
            // Ne pas bloquer si mail échoue
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message'     => __('appointments.created_success'),
                'appointment' => $appointment,
            ], 201);
        }

        return redirect()->route('appointments.index')
            ->with('success', __('appointments.created_success'));
    }

    public function show(Appointment $appointment)
    {
        $this->authorizeAccess($appointment);
        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $this->authorizeAccess($appointment);
        $services = Service::where('actif', true)->get();
        $medecins = User::where('role', 'medecin')->get();
        return view('appointments.edit', compact('appointment', 'services', 'medecins'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $this->authorizeAccess($appointment);

        $data = $request->validate([
            'service_id' => 'required|exists:services,id',
            'medecin_id' => 'nullable|exists:users,id',
            'date_rdv'   => 'required|date',
            'statut'     => 'required|in:en_attente,confirme,annule,termine',
            'motif'      => 'nullable|string|max:500',
            'notes'      => 'nullable|string|max:1000',
        ]);

        $appointment->update($data);

        return redirect()->route('appointments.index')
            ->with('success', __('appointments.updated_success'));
    }

    public function destroy(Appointment $appointment)
    {
        $this->authorizeAccess($appointment);
        $appointment->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => __('appointments.deleted_success')]);
        }

        return redirect()->route('appointments.index')
            ->with('success', __('appointments.deleted_success'));
    }

    // ---- Helpers ----
    private function authorizeAccess(Appointment $appointment): void
    {
        if (Auth::user()->isPatient() && $appointment->user_id !== Auth::id()) {
            abort(403);
        }
    }
}