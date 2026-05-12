<?php

use App\Models\User;
use App\Models\Appointment;
use App\Notifications\AppointmentCreatedNotification;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = User::first();
$rdv = Appointment::first();

if (!$user || !$rdv) {
    echo "User or Appointment not found\n";
    exit;
}

echo "Initial job count: " . DB::table('jobs')->count() . "\n";
echo "Sending notification to: " . $user->email . "\n";

$user->notify(new AppointmentCreatedNotification($rdv));

echo "Final job count: " . DB::table('jobs')->count() . "\n";
