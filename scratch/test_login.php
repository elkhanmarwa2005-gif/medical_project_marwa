<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Auth;

// Test Patient login
$patientOk = Auth::attempt(['email' => 'patient.demo.medical@gmail.com', 'password' => 'password']);
echo "Patient login: " . ($patientOk ? 'SUCCESS' : 'FAILED') . "\n";
if ($patientOk) {
    $u = Auth::user();
    echo "  -> name={$u->name}, role={$u->role}, isPatient=" . ($u->isPatient() ? 'YES' : 'NO') . "\n";
}
Auth::logout();

// Test Doctor login
$doctorOk = Auth::attempt(['email' => 'doctor.demo.medical@gmail.com', 'password' => 'password']);
echo "Doctor login: " . ($doctorOk ? 'SUCCESS' : 'FAILED') . "\n";
if ($doctorOk) {
    $u = Auth::user();
    echo "  -> name={$u->name}, role={$u->role}, isDoctor=" . ($u->isDoctor() ? 'YES' : 'NO') . "\n";
}
Auth::logout();

echo "\nAll checks complete.\n";
