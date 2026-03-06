<?php

use Illuminate\Support\Facades\Route;
// ADD THIS LINE BELOW:
use App\Http\Controllers\DeviceController; 

Route::get('/', function () {
    return view('welcome');
});

// Ensure your route looks like this:
Route::get('/dashboard', [DeviceController::class, 'index']);
Route::get('/devices/create', [DeviceController::class, 'create']);
Route::post('/devices', [DeviceController::class, 'store']);