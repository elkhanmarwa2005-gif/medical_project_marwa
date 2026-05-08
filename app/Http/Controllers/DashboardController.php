<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isMedecin()) {
            $stats = [
                'total_rdv'       => Appointment::count(),
                'rdv_aujourdhui'  => Appointment::whereDate('date_rdv', today())->count(),
                'rdv_en_attente'  => Appointment::where('statut', 'en_attente')->count(),
                'total_patients'  => User::where('role', 'patient')->count(),
                'total_services'  => Service::where('actif', true)->count(),
                'rdv_confirmes'   => Appointment::where('statut', 'confirme')->count(),
            ];
            $recent = Appointment::with(['patient', 'service'])
                ->latest()->take(5)->get();
        } else {
            $stats = [
                'total_rdv'      => Appointment::where('user_id', $user->id)->count(),
                'rdv_en_attente' => Appointment::where('user_id', $user->id)->where('statut', 'en_attente')->count(),
                'rdv_confirmes'  => Appointment::where('user_id', $user->id)->where('statut', 'confirme')->count(),
                'rdv_prochain'   => Appointment::where('user_id', $user->id)->where('date_rdv', '>=', now())->count(),
            ];
            $recent = Appointment::with(['service', 'medecin'])
                ->where('user_id', $user->id)
                ->latest()->take(5)->get();
        }

        return view('dashboard', compact('stats', 'recent'));
    }
}