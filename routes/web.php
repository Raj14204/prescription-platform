<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Common\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Include role-based routes
require __DIR__ . '/doctor.php';
require __DIR__ . '/patient.php';
