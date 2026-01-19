<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\DoctorAuthController;
use App\Http\Controllers\Doctor\DoctorDashboardController;
use App\Http\Controllers\Doctor\DoctorProfileController;
use App\Http\Controllers\Doctor\PrescriptionController;

// Guest (not logged in)
Route::middleware('guest:doctor')->group(function () {
    Route::get('/doctor/login', [DoctorAuthController::class, 'showLogin'])->name('doctor.login');
    Route::post('/doctor/login', [DoctorAuthController::class, 'login']);

    Route::get('/doctor/register', [DoctorAuthController::class, 'showRegister'])->name('doctor.register');
    Route::post('/doctor/register', [DoctorAuthController::class, 'register']);
});

// Authenticated doctor routes
Route::middleware('auth:doctor')->group(function () {

    Route::get('/doctor/dashboard', [DoctorDashboardController::class, 'index'])->name('doctor.dashboard');

    Route::get('/doctor/profile', [DoctorProfileController::class, 'index'])->name('doctor.profile');
    Route::post('/doctor/profile/update', [DoctorProfileController::class, 'update'])->name('doctor.profile.update');




    Route::get('/doctor/consultations', [PrescriptionController::class, 'consultations'])->name('doctor.consultations');
    Route::get('/doctor/prescription/{id}', [PrescriptionController::class, 'create'])->name('doctor.prescription.create');
    Route::post('/doctor/prescription/store', [PrescriptionController::class, 'store'])->name('doctor.prescription.store');

    Route::get('/doctor/prescription/edit/{id}', [PrescriptionController::class, 'edit'])->name('doctor.prescription.edit');
    Route::post('/doctor/prescription/update/{id}', [PrescriptionController::class, 'update'])->name('doctor.prescription.update');

    Route::post('/doctor/logout', [DoctorAuthController::class, 'logout'])->name('doctor.logout');
});
