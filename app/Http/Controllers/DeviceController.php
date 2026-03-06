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

        public function edit(Device $device): View
    {
        // Laravel automatically finds the device by ID thanks to "Route Model Binding"
        return view('edit', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        $validated = $request->validate([
            'serial_number' => 'required|unique:devices,serial_number,' . $device->id,
            'type' => 'required',
            'assigned_to' => 'required',
            'status' => 'required'
        ]);

        $device->update($validated);

        return redirect('/dashboard')->with('success', 'Device updated successfully!');
    }

        public function destroy(Device $device)
    {
        $device->delete();

        return redirect('/dashboard')->with('success', 'Device removed from system.');
    }
} 