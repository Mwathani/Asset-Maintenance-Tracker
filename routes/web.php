<?php

use App\Http\Controllers\DeviceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubCountyDashboardController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. Public Routes
// =========================================================================
Route::get('/', function () {
    return view('welcome');
});

/**
 * 2. Docker Health Check Route
 * Bypasses the 'auth' middleware group entirely so container monitoring
 * systems can ping it seamlessly to verify cluster availability.
 */
Route::get('/health', function () {
    return response()->json([
        'status' => 'up',
        'services' => 'all-good',
        'timestamp' => now()->toIso8601String(),
    ], 200);
});

// =========================================================================
// 3. Protected DLP Asset Tracker Ecosystem (Authenticated Session Guard)
// =========================================================================
Route::middleware(['auth'])->group(function () {

    // --- Core Device Lifecycle Management System ---
    // Route::get('/sub-county/dashboard', [SubCountyDashboardController::class, 'index'])
    //     ->name('sub-county.dashboard');
    Route::get('/dashboard', [DeviceController::class, 'index'])
        ->name('dashboard');

    Route::get('/devices/create', [DeviceController::class, 'create'])
        ->name('devices.create');

    Route::post('/devices', [DeviceController::class, 'store'])
        ->name('devices.store'); // <-- This explicitly fixes your RouteNotFoundException error!

    Route::get('/devices/{device}/edit', [DeviceController::class, 'edit'])
        ->name('devices.edit');

    Route::patch('/devices/{device}', [DeviceController::class, 'update'])
        ->name('devices.update'); // <-- Changed to PATCH to align cleanly with form definitions

    Route::delete('/devices/{device}', [DeviceController::class, 'destroy'])
        ->name('devices.destroy');

    // --- Rapid Field Maintenance Controls ---
    Route::patch('/devices/{device}/toggle-status', [DeviceController::class, 'toggleStatus'])
        ->name('devices.toggle-status');

    // --- Standard Application User Account Profile Management ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Automatically bundle scaffolding auth pathways generated via Laravel Breeze
require __DIR__.'/auth.php';
