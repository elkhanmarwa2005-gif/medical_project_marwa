<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Switch langue
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('appointments', AppointmentController::class);
    
    Route::get('/schedule', function() {
        if(!auth()->user()->isMedecin()) abort(403);
        return view('doctor.schedule');
    })->name('doctor.schedule');

    Route::get('/my-documents', function() {
        return view('documents.index');
    })->name('documents.view');

    // Internal API endpoints (using Session Auth)
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/dashboard/stats', [\App\Http\Controllers\Api\DashboardApiController::class, 'stats'])->name('dashboard.stats');
        
        Route::get('/appointments', [\App\Http\Controllers\Api\AppointmentApiController::class, 'index'])->name('appointments.index');
        Route::post('/appointments', [\App\Http\Controllers\Api\AppointmentApiController::class, 'store'])->name('appointments.store');
        Route::patch('/appointments/{appointment}/status', [\App\Http\Controllers\Api\AppointmentApiController::class, 'updateStatus'])->name('appointments.status');

        Route::get('/notifications', [\App\Http\Controllers\Api\NotificationApiController::class, 'index'])->name('notifications.index');
        Route::patch('/notifications/{id}/read', [\App\Http\Controllers\Api\NotificationApiController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [\App\Http\Controllers\Api\NotificationApiController::class, 'markAllAsRead'])->name('notifications.read-all');
        
        // Doctor Endpoints
        Route::get('/doctor/events', [\App\Http\Controllers\Api\DoctorApiController::class, 'events'])->name('doctor.events');
        Route::get('/doctor/availabilities', [\App\Http\Controllers\Api\DoctorApiController::class, 'getAvailabilities'])->name('doctor.availabilities.get');
        Route::post('/doctor/availabilities', [\App\Http\Controllers\Api\DoctorApiController::class, 'saveAvailabilities'])->name('doctor.availabilities.save');
        // Patient Endpoints
        Route::get('/documents', [\App\Http\Controllers\Api\DocumentApiController::class, 'index'])->name('documents.index');
        Route::post('/documents', [\App\Http\Controllers\Api\DocumentApiController::class, 'store'])->name('documents.store');
        
        Route::get('/services/{service}/doctors', function (\App\Models\Service $service) {
            return response()->json($service->users()->where('role', 'medecin')->get(['id', 'name', 'specialite']));
        })->name('services.doctors');
    });

    // PDF Download
    Route::get('/appointments/{appointment}/pdf', function (\App\Models\Appointment $appointment) {
        if (!auth()->user()->isMedecin() && auth()->user()->id !== $appointment->user_id) {
            abort(403);
        }
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.appointment', compact('appointment'));
        return $pdf->download("rendezvous-{$appointment->id}.pdf");
    })->name('appointments.pdf');

    // Document Download
    Route::get('/documents/{document}/download', function (\App\Models\Document $document) {
        if (!auth()->user()->isMedecin() && auth()->user()->id !== $document->user_id) {
            abort(403);
        }
        return Storage::disk('public')->download($document->file_path, $document->title);
    })->name('documents.download');
});

require __DIR__.'/auth.php';