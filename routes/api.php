<?php

use App\Http\Controllers\Api\AppointmentApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Endpoint public : liste les RDV
Route::get('/appointments', [AppointmentApiController::class, 'index']);

// Endpoint public : créer un RDV
Route::post('/appointments', [AppointmentApiController::class, 'store']);

// Endpoint public : voir un RDV
Route::get('/appointments/{appointment}', [AppointmentApiController::class, 'show']);

// --- Endpoints protégés (Sanctum) ---
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn(Request $request) => $request->user());
});