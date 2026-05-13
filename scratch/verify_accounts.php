<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$emails = ['patient.demo.medical@gmail.com', 'doctor.demo.medical@gmail.com'];
$users = User::whereIn('email', $emails)->get();

foreach ($users as $u) {
    $hashOk = Hash::check('password', $u->password) ? 'OK' : 'FAIL';
    $verified = $u->email_verified_at ? 'YES' : 'NO';
    echo "{$u->email} | role={$u->role} | verified={$verified} | password_check={$hashOk}\n";
}

if ($users->isEmpty()) {
    echo "ERROR: No demo accounts found!\n";
}
