<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\View\View;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index(): View
    {
        $devices = Device::all();
        return view('dashboard', compact('devices'));
    }
}