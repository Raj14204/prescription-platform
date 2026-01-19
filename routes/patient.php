<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\PatientAuthController;
use App\Http\Controllers\Patient\ConsultationController;
use App\Http\Controllers\Patient\PatientDashboardController;
use App\Http\Controllers\PatientPrescriptionController;

// Guest (not logged in)
Route::middleware('guest:patient')->group(function () {
    Route::get('/patient/login', [PatientAuthController::class, 'showLogin'])->name('patient.login');
    Route::post('/patient/login', [PatientAuthController::class, 'login']);

    Route::get('/patient/register', [PatientAuthController::class, 'showRegister'])->name('patient.register');
    Route::post('/patient/register', [PatientAuthController::class, 'register']);
});
// Make success page public
Route::get('/patient/consult/success', [ConsultationController::class, 'success'])
    ->name('patient.consult.success');

// Authenticated patients
Route::middleware('auth:patient')->group(function () {

    Route::get('/patient/dashboard', [PatientDashboardController::class, 'index'])->name('patient.dashboard');

    Route::get('/patient/doctors', [ConsultationController::class, 'doctorsList'])->name('patient.doctors.list');

    Route::get('/patient/doctors', [PatientDashboardController::class, 'doctors'])
        ->name('patient.doctors');
    Route::put('/patient/profile/update', [PatientDashboardController::class, 'updateProfile'])
        ->name('patient.profile.update');
    Route::get('/patient/consult/{doctor}', [ConsultationController::class, 'step1'])->name('patient.consult.step1');
    Route::post('/patient/consult/{doctor}/step1', [ConsultationController::class, 'storeStep1']);

    Route::get('/patient/consult/{doctor}/step2', [ConsultationController::class, 'step2'])->name('patient.consult.step2');
    Route::post('/patient/consult/{doctor}/step2', [ConsultationController::class, 'storeStep2']);

    Route::get('/patient/consult/{doctor}/step3', [ConsultationController::class, 'step3'])->name('patient.consult.step3');
    Route::post('/patient/consult/{doctor}/step3', [ConsultationController::class, 'storeStep3']);
    Route::get(
        '/patient/prescription/{prescription}',
        [PatientPrescriptionController::class, 'show']
    )->name('patient.prescription.show');

    Route::get(
        '/patient/prescriptions',
        [PatientPrescriptionController::class, 'index']
    )->name('patient.prescriptions.index');

    Route::post('/patient/logout', [PatientAuthController::class, 'logout'])->name('patient.logout');
});
// Route::get('/patient/consult/success', [ConsultationController::class, 'success'])->name('patient.consult.success');
