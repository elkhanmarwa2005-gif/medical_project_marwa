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
        
        return view('appointments.index', compact('services', 'medecins'));
    }
}