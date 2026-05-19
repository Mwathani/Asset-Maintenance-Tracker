<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\School;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeviceController extends Controller
{
    /**
     * Display a listing of the devices with Search functionality.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');

        // Optimized with Eager Loading ('school') to eliminate the N+1 problem on 4GB RAM setups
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
        // Pull schools alphabetically so the dropdown selection remains intuitive for users
        $schools = School::orderBy('name', 'asc')->get();
        return view('devices.create', compact('schools'));
    }

    /**
     * Store a newly created device in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Custom professional error messages for deep input validation
        $messages = [
            'serial_number.regex'         => 'The serial number must contain only uppercase letters, numbers, and hyphens.',
            'serial_number.unique'        => 'This device serial number is already registered in the system.',
            'school_id.required_without'  => 'Please select an existing school or click "+ Register New School" to input a fresh tracking target.',
            'new_school_name.required_without' => 'The New School Name field is required when registering a fresh institution.',
            'new_school_code.required_without' => 'The MoE Institution Code is required when registering a fresh institution.',
        ];

        // 2. Advanced conditional validation blueprint matching your crowd-sourced workflow
        $request->validate([
            'serial_number' => [
                'required',
                'string',
                'min:8',
                'max:24',
                'unique:devices,serial_number',
                'regex:/^[A-Z0-9\-]+$/'
            ],
            'type'            => 'required|string|max:255',
            'assigned_to'     => 'required|string|max:255',
            
            // Conditional Rules: school_id is required ONLY IF a new school name is not supplied
            'school_id'       => 'required_without:new_school_name|nullable|exists:schools,id',
            'new_school_name' => 'required_without:school_id|nullable|string|max:255',
            'new_school_code' => 'required_without:school_id|nullable|string|max:50',
            'new_sub_county'  => 'required_without:school_id|nullable|string|max:100',
            'new_zone'        => 'required_without:school_id|nullable|string|max:100',
            'new_ward'        => 'required_without:school_id|nullable|string|max:100',
        ], $messages);

        // 3. Database Transaction Shielding for structural stability
        try {
            $device = DB::transaction(function () use ($request) {
                $schoolId = $request->input('school_id');

                // If user toggled and submitted a fresh school layout
                if ($request->filled('new_school_name') && $request->filled('new_school_code')) {
                    $school = School::updateOrCreate(
                        ['code' => $request->input('new_school_code')],
                        [
                            'name'       => $request->input('new_school_name'),
                            'level'      => 'primary', // fallback baseline designation
                            'sub_county' => $request->input('new_sub_county'),
                            'zone'       => $request->input('new_zone'),
                            'ward'       => $request->input('new_ward'),
                        ]
                    );
                    $schoolId = $school->id;
                }

                // Create the device tied safely to the finalized school sequence
                return Device::create([
                    'serial_number' => $request->input('serial_number'),
                    'type'          => $request->input('type'),
                    'assigned_to'   => $request->input('assigned_to'),
                    'status'        => 'functional',
                    'school_id'     => $schoolId,
                ]);
            });

            // 4. Trigger WebSockets channel broadcast live refresh counter updates
            \App\Events\DeviceUpdated::dispatch();

            return redirect()->route('dashboard')->with('success', "Device {$device->serial_number} registered successfully!");

        } catch (\Exception $e) {
            // Logs out failures silently on production while safely preventing dirty data commits
            Log::error('Device Provisioning Failed: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'An internal asset tracking execution engine error occurred. Please retry submission.']);
        }
    }

    /**
     * Quickly toggle a device status to 'faulty' or 'functional'.
     */
    public function toggleStatus(Device $device): RedirectResponse
    {
        $newStatus = ($device->status === 'functional') ? 'faulty' : 'functional';
        $device->update(['status' => $newStatus]);

        // Broadcast stats counters via Reverb channel instantly on state changes
        \App\Events\DeviceUpdated::dispatch();

        return back()->with('success', "Device status updated to " . strtoupper($newStatus) . ".");
    }

    /**
     * Show the form for editing the specified device.
     */
    public function edit(Device $device): View
    {
        $schools = School::orderBy('name', 'asc')->get();
        return view('devices.edit', compact('device', 'schools'));
    }

    /**
     * Update the specified device in storage.
     */
    public function update(Request $request, Device $device): RedirectResponse
    {
        $messages = [
            'serial_number.regex'  => 'The serial number must contain only uppercase letters, numbers, and hyphens.',
            'serial_number.unique' => 'This device serial number is already registered in the system.',
        ];

        $validated = $request->validate([
            'serial_number' => [
                'required',
                'string',
                'min:8',
                'max:24',
                'unique:devices,serial_number,' . $device->id, // Safe unique validation exception check
                'regex:/^[A-Z0-9\-]+$/'
            ],
            'type'        => 'required|string|max:255',
            'assigned_to' => 'required|string|max:255',
            'status'      => 'required|string|in:functional,faulty,damaged,missing',
            'school_id'   => 'required|exists:schools,id'
        ], $messages);

        $device->update($validated);

        // Notify broadcast channels of data metrics shifts
        \App\Events\DeviceUpdated::dispatch();

        return redirect()->route('dashboard')->with('success', 'Device updated successfully!');
    }

    /**
     * Remove the specified device from storage.
     */
    public function destroy(Device $device): RedirectResponse
    {
        $device->delete();

        // Sync live dashboard counters upon deletion
        \App\Events\DeviceUpdated::dispatch();

        return redirect()->route('dashboard')->with('success', 'Device removed from system.');
    }
}