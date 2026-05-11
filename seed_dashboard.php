use App\Models\User;
use App\Models\Appointment;
use App\Models\Service;
use Carbon\Carbon;

$patientRole = 'patient';
$existingPatients = User::where('role', $patientRole)->count();
if ($existingPatients < 5) {
    for ($i = 0; $i < 5; $i++) {
        User::create([
            'name' => 'Patient ' . ($i + 1),
            'email' => 'patient' . ($i + 1) . '@example.com',
            'password' => bcrypt('password'),
            'role' => $patientRole,
        ]);
    }
}

$patients = User::where('role', $patientRole)->get();
$service = Service::first() ?? Service::create(['nom' => 'Général', 'description' => 'Général']);
$doctor = User::where('role', 'medecin')->first();

$statuses = ['pending', 'accepted', 'completed', 'cancelled_by_patient'];

for ($i = 0; $i < 15; $i++) {
    $date = Carbon::today()->subDays(rand(0, 10))->addHours(rand(8, 18));
    Appointment::create([
        'user_id' => $patients->random()->id,
        'medecin_id' => $doctor->id,
        'service_id' => $service->id,
        'date_rdv' => $date,
        'statut' => $statuses[array_rand($statuses)],
        'motif' => 'Motif test ' . ($i + 1),
    ]);
}

print("Seeded 15 appointments.\n");
