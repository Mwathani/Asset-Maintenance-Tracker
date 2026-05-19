<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\School;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeviceController extends Controller
{
    /**
     * Display a listing of the devices.
     * Optimized: Includes a debug path to bypass scoping if data is missing.
     */
    public function index(Request $request): View
    {
        $search = trim($request->input('search'));
        $user = auth()->user();

        // Base query with eager loading
        $query = Device::with('school');

        // ROLE SECURITY: Enforce scoping unless user is admin
        if (!$user->is_subcounty_admin) {
            $query->where(fn($q) => $q->where('school_id', $user->school_id)->orWhere('user_id', $user->id));
        }

        // Apply filters
        $devices = $query->when($search, function ($query, $search) {
                return $query->where(fn($inner) => $inner->where('serial_number', 'like', "%{$search}%")
                               ->orWhere('type', 'like', "%{$search}%")
                               ->orWhere('assigned_to', 'like', "%{$search}%"));
            })
            ->latest()
            ->get(); 

        return view('dashboard', compact('devices', 'search'));
    }

    public function create(): View
    {
        return view('devices.create', ['schools' => School::orderBy('name', 'asc')->get()]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $request->merge($request->isJson() ? $request->json()->all() : $request->all());

        $request->validate([
            'serial_number' => ['required', 'string', 'min:8', 'max:24', 'unique:devices,serial_number', 'regex:/^[A-Z0-9\-]+$/'],
            'type'          => 'required|string|max:255',
            'assigned_to'   => 'required|string|max:255',
            'school_id'     => 'required_without:new_school_name|nullable|exists:schools,id',
        ]);

        try {
            $device = DB::transaction(function () use ($request) {
                $schoolId = $request->input('school_id');

                if ($request->filled('new_school_name')) {
                    $school = School::updateOrCreate(
                        ['code' => $request->input('new_school_code')],
                        ['name' => $request->input('new_school_name'), 'level' => 'primary']
                    );
                    $schoolId = $school->id;
                }

                // If user is not admin and school_id is missing, default to user's assigned school
                if (!auth()->user()->is_subcounty_admin && is_null($schoolId)) {
                    $schoolId = auth()->user()->school_id;
                }

                return Device::create([
                    'user_id'       => auth()->id(),
                    'serial_number' => strtoupper($request->input('serial_number')),
                    'type'          => $request->input('type'),
                    'assigned_to'   => $request->input('assigned_to'),
                    'status'        => 'functional', 
                    'school_id'     => $schoolId,
                ]);
            });

            return redirect()->route('dashboard')->with('success', "Device {$device->serial_number} registered!");

        } catch (\Exception $e) {
            Log::error('Registration Error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'System error: Unable to save device.']);
        }
    }

    public function toggleStatus(Device $device): RedirectResponse
    {
        $device->update(['status' => $device->status === 'functional' ? 'damaged' : 'functional']);
        return back()->with('success', "Status updated.");
    }

    public function edit(Device $device): View
    {
        return view('devices.edit', ['device' => $device, 'schools' => School::orderBy('name', 'asc')->get()]);
    }

    public function update(Request $request, Device $device): RedirectResponse
    {
        $validated = $request->validate([
            'serial_number' => 'required|min:8|max:24|unique:devices,serial_number,' . $device->id,
            'type'          => 'required',
            'assigned_to'   => 'required',
            'status'        => 'required|in:functional,damaged,missing',
            'school_id'     => 'required|exists:schools,id'
        ]);

        $device->update($validated);
        return redirect()->route('dashboard')->with('success', 'Device updated!');
    }

    public function destroy(Device $device): RedirectResponse
    {
        $device->delete();
        return redirect()->route('dashboard')->with('success', 'Device removed.');
    }
}