<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Switch langue
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::get('/', function() {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('appointments', AppointmentController::class);
    Route::patch('appointments/{appointment}/accept', [AppointmentController::class, 'accept'])->name('appointments.accept');
    Route::patch('appointments/{appointment}/reject', [AppointmentController::class, 'reject'])->name('appointments.reject');
    Route::patch('appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('appointments.complete');
    Route::patch('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::get('/schedule', function() {
        if(!auth()->user()->isMedecin()) abort(403);
        return view('doctor.schedule');
    })->name('doctor.schedule');
    
    Route::post('/schedule/save', [\App\Http\Controllers\Api\DoctorApiController::class, 'saveAvailabilitiesWeb'])->name('doctor.availabilities.store');

    Route::get('/my-documents', function() {
        return view('documents.index');
    })->name('documents.view');

    // Internal API endpoints (using Session Auth)
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/dashboard/stats', [\App\Http\Controllers\Api\DashboardApiController::class, 'stats'])->name('dashboard.stats');
        
        Route::get('/appointments', [\App\Http\Controllers\Api\AppointmentApiController::class, 'index'])->name('appointments.index');
        Route::post('/appointments', [\App\Http\Controllers\Api\AppointmentApiController::class, 'store'])->name('appointments.store');
        Route::patch('/appointments/{appointment}/status', [\App\Http\Controllers\Api\AppointmentApiController::class, 'updateStatus'])->name('appointments.status');
        Route::get('/available-doctors', [\App\Http\Controllers\Api\AppointmentApiController::class, 'availableDoctors'])->name('available-doctors');
        Route::get('/available-slots', [\App\Http\Controllers\Api\AppointmentApiController::class, 'availableSlots'])->name('available-slots');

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
        Route::delete('/documents/{id}', [\App\Http\Controllers\Api\DocumentApiController::class, 'destroy'])->name('documents.destroy');
        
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

    Route::get('/documents/{document}/download', function (\App\Models\Document $document) {
        if (!auth()->user()->isMedecin() && auth()->user()->id !== $document->user_id) {
            abort(403);
        }
        
        $filename = $document->original_name ?? ($document->title . '.' . pathinfo($document->file_path, PATHINFO_EXTENSION));
        $headers = [];
        if ($document->mime_type) {
            $headers['Content-Type'] = $document->mime_type;
        }

        return Storage::disk('public')->download($document->file_path, $filename, $headers);
    })->name('documents.download');
});

require __DIR__.'/auth.php';