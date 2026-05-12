<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
$doctors = User::where('role', 'doctor')->get();
foreach($doctors as $d) {
    echo "ID: {$d->id}, Name: {$d->name}, Specialite: {$d->specialite}, ServiceID: {$d->service_id}\n";
}
