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
     * Display a listing of the devices with Search functionality.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');

        // Eager load 'school' and filter by serial number or type if searching
        $devices = Device::with('school')
            ->when($search, function ($query, $search) {
                return $query->where('serial_number', 'like', "%{$search}%")
                             ->orWhere('type', 'like', "%{$search}%");
            })
            ->latest()
            ->get(); 

        return view('dashboard', compact('devices', 'search'));
    }

    /**
     * Show the form for creating a new device.
     */
    public function create(): View
    {
        // For the dropdown in your view
        $schools = School::all();
        return view('create', compact('schools'));
    }

    /**
     * Store a newly created device in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'serial_number' => 'required|unique:devices',
            'type'          => 'required',
            'assigned_to'   => 'required',
            'school_id'     => 'required|exists:schools,id', 
        ]);

        $device = Device::create([
            'serial_number' => $request->serial_number,
            'type'          => $request->type,
            'assigned_to'   => $request->assigned_to,
            'status'        => 'functional',
            'school_id'     => $request->school_id,
        ]);

        \App\Events\DeviceUpdated::dispatch();

        return redirect()->route('dashboard')->with('success', "Device {$device->serial_number} registered!");
    }

    /**
     * Quickly toggle a device status to 'faulty' or 'functional'.
     * This is useful for your field maintenance reports.
     */
    public function toggleStatus(Device $device): RedirectResponse
    {
        $newStatus = ($device->status === 'functional') ? 'faulty' : 'functional';
        
        $device->update(['status' => $newStatus]);

        return back()->with('success', "Device marked as {$newStatus}.");
    }

    /**
     * Show the form for editing the specified device.
     */
    public function edit(Device $device): View
    {
        $schools = School::all();
        return view('edit', compact('device', 'schools'));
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
            'status'        => 'required',
            'school_id'     => 'required|exists:schools,id'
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