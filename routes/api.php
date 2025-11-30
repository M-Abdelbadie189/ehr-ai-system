<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\PrescriptionItemController;
use App\Http\Controllers\API\NotificationController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DrugController;
use App\Http\Controllers\DrugReservationController;
use App\Http\Controllers\DoctorScheduleController;



// Authentication routes (public)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Protected routes
Route::middleware(['auth:sanctum'])->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    // Prescriptions
    // Doctor creates prescription
    Route::post('/prescriptions', [PrescriptionController::class, 'store'])
        ->middleware('role:doctor');
    
    // View prescriptions
    Route::get('/prescriptions', [PrescriptionController::class, 'index']);
    Route::get('/prescriptions/{prescription}', [PrescriptionController::class, 'show']);
    
    // Update and delete prescriptions (Doctor only)
    Route::put('/prescriptions/{prescription}', [PrescriptionController::class, 'update'])
        ->middleware('role:doctor');
    Route::delete('/prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])
        ->middleware('role:doctor');
    
    // Pharmacist adds items to prescription
    Route::post('/prescriptions/{prescription}/items', [PharmacyController::class, 'addItems'])
        ->middleware('role:pharmacist');
    
    // Pharmacist marks item as available
    Route::patch('/prescription-items/{prescriptionItem}', [PrescriptionItemController::class, 'markAvailable'])
        ->middleware('role:pharmacist');
    
    // Drugs
    Route::get('/drugs', [DrugController::class, 'index']);
    Route::get('/drugs/{drug}', [DrugController::class, 'show']);
    Route::post('/drugs', [DrugController::class, 'store']);
    Route::put('/drugs/{drug}', [DrugController::class, 'update']);
    Route::delete('/drugs/{drug}', [DrugController::class, 'destroy'])
        ->middleware('role:admin');
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'getNotifications']);
    
    // Drug Reservations (Waiting List)
    Route::post('/drug-reservations', [DrugReservationController::class, 'store'])
        ->middleware('role:patient');
    Route::get('/drug-reservations/my', [DrugReservationController::class, 'myReservations']);
    Route::get('/drug-reservations/pending', [DrugReservationController::class, 'pendingReservations'])
        ->middleware('role:pharmacist,admin');
    Route::delete('/drug-reservations/{reservation}', [DrugReservationController::class, 'cancel']);
    
    // Appointments
    Route::post('/appointments', [AppointmentController::class, 'store'])
        ->middleware('role:patient');
    Route::get('/appointments/my', [AppointmentController::class, 'myAppointments']);
    Route::get('/appointments/doctor', [AppointmentController::class, 'doctorAppointments'])
        ->middleware('role:doctor');
    
    // Doctor Schedules (Doctor or Admin can manage)
    Route::post('/doctor-schedules', [DoctorScheduleController::class, 'store'])
        ->middleware('role:doctor,admin');
    Route::get('/doctor-schedules', [DoctorScheduleController::class, 'index']);
    Route::get('/doctor-schedules/available-slots', [DoctorScheduleController::class, 'availableSlots']);
    Route::delete('/doctor-schedules/{schedule}', [DoctorScheduleController::class, 'destroy'])
        ->middleware('role:doctor,admin');
    
    // Admin routes
    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/users', [AdminController::class, 'index']);
        Route::get('/users/{user}', [AdminController::class, 'show']);
        Route::post('/users/{user}/make-admin', [AdminController::class, 'makeAdmin']);
        Route::post('/users/{user}/remove-admin', [AdminController::class, 'removeAdmin']);
    });
});
