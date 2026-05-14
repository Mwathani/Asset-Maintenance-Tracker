<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\School;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class DeviceController extends Controller
{
    /**
     * Display a listing of the devices.
     */
    public function index(): View
    {
        // Eager load the 'school' relationship to prevent N+1 query issues 
        // especially important for performance on your 4GB RAM hardware.
        $devices = Device::with('school')->get(); 
        return view('dashboard', compact('devices'));
    }

    /**
     * Show the form for creating a new device.
     */
    public function create(): View
    {
        return view('create');
    }

    /**
     * Store a newly created device in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Force Validation to require school_id if it's in the request
        $request->validate([
            'serial_number' => 'required|unique:devices',
            'type'          => 'required',
            'assigned_to'   => 'required',
            'school_id'     => 'required|exists:schools,id', 
        ]);

        // 2. Explicitly pull from the request first, then fallback to user profile
        // This bypasses any session logic that might be failing
        $targetSchoolId = $request->input('school_id') ?? auth()->user()->school_id;

        // 3. Prevent the NULL error before it hits the DB
        if (!$targetSchoolId) {
            return back()->withErrors(['school_id' => 'Could not determine the target school.'])->withInput();
        }

        Device::create([
            'serial_number' => $request->serial_number,
            'type'          => $request->type,
            'assigned_to'   => $request->assigned_to,
            'status'        => 'functional',
            'school_id'     => $targetSchoolId,
        ]);

        \App\Events\DeviceUpdated::dispatch();

        return redirect()->route('dashboard')->with('success', 'Device successfully registered!');
    }

    /**
     * Show the form for editing the specified device.
     */
    public function edit(Device $device): View
    {
        return view('edit', compact('device'));
    }

    /**
     * Update the specified device in storage.
     */
    public function update(Request $request, Device $device): RedirectResponse
    {
        $validated = $request->validate([
            'serial_number' => 'required|unique:devices,serial_number,' . $device->id,
            'type'          => 'required',
            'assigned_to'   => 'required',
            'status'        => 'required'
        ]);

        $device->update($validated);

        return redirect()->route('dashboard')->with('success', 'Device updated successfully!');
    }

    /**
     * Remove the specified device from storage.
     */
    public function destroy(Device $device): RedirectResponse
    {
        $device->delete();
        return redirect()->route('dashboard')->with('success', 'Device removed from system.');
    }
}