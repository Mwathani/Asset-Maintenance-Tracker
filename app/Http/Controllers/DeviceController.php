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
        // 1. Get the search term from the URL query string (e.g., ?search=GOK)
        $search = $request->input('search');

        // 2. Fetch devices from the database, eager loading the 'school' relationship
        // to prevent performance issues (N+1 query problem) on limited hardware.
        $devices = Device::with('school')
            // The when() helper only executes the enclosed query if $search is not empty
            ->when($search, function ($query, $search) {
                return $query->where('serial_number', 'like', "%{$search}%")
                             ->orWhere('type', 'like', "%{$search}%");
            })
            ->latest() // Sorts items so the newest records appear at the top
            ->get(); 

        // 3. Send the records and the search term back to the dashboard view
        return view('dashboard', compact('devices', 'search'));
    }

    /**
     * Show the form for creating a new device.
     */
    public function create(): View
    {
        // Fetch all registered schools to populate the dropdown selection in the form
        $schools = School::all();
        return view('create', compact('schools'));
    }

    /**
     * Store a newly created device in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Define custom, professional error messages for our input validation rules
        $messages = [
            'serial_number.regex'  => 'The serial number must contain only uppercase letters, numbers, and hyphens (e.g., GOK-2026-DLP-001).',
            'serial_number.unique' => 'This device serial number is already registered in the system.',
        ];

        // 2. Run the form validation. If it fails, Laravel automatically redirects back
        // with the custom errors and the user's old input data.
        $request->validate([
            'serial_number' => [
                'required',               // Cannot be left blank
                'string',                 // Must be valid text
                'min:8',                  // Minimum text length of 8 characters
                'max:24',                 // Maximum text length of 24 characters
                'unique:devices,serial_number', // Checks the 'devices' table to prevent duplicates
                'regex:/^[A-Z0-9\-]+$/'   // Regex: Alphanumeric characters and hyphens only
            ],
            'type'          => 'required',
            'assigned_to'   => 'required',
            'school_id'     => 'required|exists:schools,id', // Must match an existing primary key in 'schools' table
        ], $messages); // <-- Passing the custom messages array as the second argument

        // 3. Create the database entry using mass-assignment protection overrides
        $device = Device::create([
            'serial_number' => $request->serial_number,
            'type'          => $request->type,
            'assigned_to'   => $request->assigned_to,
            'status'        => 'functional', // New devices default to functional upon registration
            'school_id'     => $request->school_id,
        ]);

        // 4. Trigger the real-time event to refresh counters instantly via WebSockets/Reverb
        \App\Events\DeviceUpdated::dispatch();

        // 5. Redirect the administrator back to the dashboard with a success badge notice
        return redirect()->route('dashboard')->with('success', "Device {$device->serial_number} registered!");
    }

    /**
     * Quickly toggle a device status to 'faulty' or 'functional'.
     * This is useful for rapid updates during physical school site visits.
     */
    public function toggleStatus(Device $device): RedirectResponse
    {
        // Inline conditional statement: if current status is functional, switch to faulty (and vice versa)
        $newStatus = ($device->status === 'functional') ? 'faulty' : 'functional';
        
        // Save the updated status attribute changes to the database
        $device->update(['status' => $newStatus]);

        // Send the user back to the screen they were on before clicking the toggle button
        return back()->with('success', "Device marked as {$newStatus}.");
    }

    /**
     * Show the form for editing the specified device.
     */
    public function edit(Device $device): View
    {
        // Fetch all schools so the user can re-assign the asset location if needed during the edit
        $schools = School::all();
        return view('edit', compact('device', 'schools'));
    }

    /**
     * Update the specified device in storage.
     */
    public function update(Request $request, Device $device): RedirectResponse
    {
        // 1. Define the custom, professional messages for the update action
        $messages = [
            'serial_number.regex'  => 'The serial number must contain only uppercase letters, numbers, and hyphens (e.g., GOK-2026-DLP-001).',
            'serial_number.unique' => 'This device serial number is already registered in the system.',
        ];

        // 2. Validate the modified inputs sent by the edit form
        $validated = $request->validate([
            'serial_number' => [
                'required',
                'string',
                'min:8',
                'max:24',
                // Critically adds ','.$device->id to ignore this exact record's ID.
                // This stops Laravel from breaking when you save without changing the serial number itself.
                'unique:devices,serial_number,' . $device->id, 
                'regex:/^[A-Z0-9\-]+$/'
            ],
            'type'          => 'required',
            'assigned_to'   => 'required',
            'status'        => 'required',
            'school_id'     => 'required|exists:schools,id'
        ], $messages); // <-- Passing custom messages here too

        // 3. Persist the array of validated input modifications directly to the database model
        $device->update($validated);

        return redirect()->route('dashboard')->with('success', 'Device updated successfully!');
    }

    /**
     * Remove the specified device from storage.
     */
    public function destroy(Device $device): RedirectResponse
    {
        // Execute a hard delete statement against the matching row item in your MySQL database
        $device->delete();
        return redirect()->route('dashboard')->with('success', 'Device removed from system.');
    }
}