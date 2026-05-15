<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DeviceController;
use Illuminate\Support\Facades\Route;

// 1. Public Routes
Route::get('/', function () {
    return view('welcome');
});

/**
 * 2. Docker Health Check Route
 * This MUST be outside the 'auth' middleware so Docker can 
 * ping it without needing a login session.
 */
Route::get('/health', function () {
    return response()->json([
        'status' => 'up',
        'services' => 'all-good',
        'timestamp' => now()->toIso8601String(),
    ], 200);
});

// 3. Protected DLP Routes
Route::middleware(['auth'])->group(function () {
    // Your DLP Routes
    Route::get('/dashboard', [DeviceController::class, 'index'])->name('dashboard');
    Route::get('/devices/create', [DeviceController::class, 'create']);
    Route::post('/devices', [DeviceController::class, 'store']);
    Route::get('/devices/{device}/edit', [DeviceController::class, 'edit']);
    Route::put('/devices/{device}', [DeviceController::class, 'update']);
    Route::delete('/devices/{device}', [DeviceController::class, 'destroy']);

    // Standard Breeze Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/devices/{device}/toggle-status', [DeviceController::class, 'toggleStatus'])->name('devices.toggle-status');
});

// The login/register routes are added automatically by Breeze
require __DIR__.'/auth.php';