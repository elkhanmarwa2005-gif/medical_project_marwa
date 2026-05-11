<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isMedecin = ($user->role === 'medecin');

        // Column definitions
        $colUser = 'user_id'; 
        $colMedecin = 'medecin_id'; 
        $colDate = 'date_rdv'; 
        $colStatus = 'statut'; 

        // Base query for current user context
        $baseQuery = Appointment::when(!$isMedecin, fn($q) => $q->where($colUser, $user->id))
            ->when($isMedecin, fn($q) => $q->where($colMedecin, $user->id));

        // 1. Stats
        $stats = [
            'total_rdv'      => (clone $baseQuery)->count(),
            'rdv_aujourdhui' => (clone $baseQuery)->whereDate($colDate, Carbon::today())->count(),
            'rdv_en_attente' => (clone $baseQuery)->where($colStatus, 'pending')->count(),
            'total_patients' => $isMedecin ? User::where('role', 'patient')->count() : 0,
            'rdv_confirmes'  => (clone $baseQuery)->where($colStatus, 'accepted')->count(),
            'rdv_prochain'   => (clone $baseQuery)->where($colStatus, 'accepted')->whereDate($colDate, '>=', Carbon::today())->count(),
        ];

        // 2. Recent Activity
        $recentActivity = (clone $baseQuery)->with(['patient', 'medecin', 'service'])
            ->latest('created_at')
            ->take(5)
            ->get();

        // 3. Optimized Chart Data (Last 7 days)
        $sevenDaysAgo = Carbon::today()->subDays(6);
        $chartRawData = (clone $baseQuery)
            ->whereDate($colDate, '>=', $sevenDaysAgo)
            ->selectRaw("DATE($colDate) as date, count(*) as count")
            ->groupBy('date')
            ->get()
            ->pluck('count', 'date');

        $chartData = [];
        $chartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i)->format('Y-m-d');
            $chartLabels[] = Carbon::parse($date)->format('d/m');
            $chartData[] = $chartRawData[$date] ?? 0;
        }

        return view('dashboard', compact('isMedecin', 'stats', 'recentActivity', 'user', 'chartData', 'chartLabels'));
    }
}