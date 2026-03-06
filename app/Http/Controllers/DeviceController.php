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

    public function create(): View
    {
        return view('create');
    }

    public function store(Request $request)
    {
        // 1. Validate the input
        $validated = $request->validate([
            'serial_number' => 'required|unique:devices',
            'type' => 'required',
            'assigned_to' => 'required',
        ]);

        // 2. Save to database (uses the $fillable settings we added to the Model)
        Device::create($validated);

        // 3. Go back to dashboard with success message
        return redirect('/dashboard')->with('success', 'New device registered successfully!');
    }
} // <--- Make sure this closing brace is at the very end!