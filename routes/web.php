<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DeviceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    // Your DLP Routes
    Route::get('/dashboard', [DeviceController::class, 'index'])->name('dashboard');
    Route::get('/devices/create', [DeviceController::class, 'create']);
    Route::post('/devices', [DeviceController::class, 'store']);
    Route::get('/devices/{device}/edit', [DeviceController::class, 'edit']);
    Route::put('/devices/{device}', [DeviceController::class, 'update']);
    Route::delete('/devices/{device}', [DeviceController::class, 'destroy']);

    // Standard Breeze Profile Routes (Fixes the Error)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// The login/register routes are added automatically by Breeze
require __DIR__.'/auth.php';
