<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\School;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::with('school')->latest()->get();
        $schools = School::orderBy('name')->get();

        return view('dashboard', compact('devices', 'schools'));
    }

    public function create()
    {
        $schools = School::orderBy('name')->get();

        return view('devices.create', compact('schools'));
    }

    public function store(Request $request)
    {
        $isNewSchool = filter_var($request->input('is_new_school', false), FILTER_VALIDATE_BOOLEAN);

        $validated = $request->validate([
            'serial_number' => 'required|string|unique:devices,serial_number|max:255',
            'type' => 'required|string',
            'assigned_to' => 'required|string|max:255',
            'school_id' => $isNewSchool ? 'nullable' : 'required|exists:schools,id',
            'new_school_name' => $isNewSchool ? 'required|string|max:255' : 'nullable|string|max:255',
            'new_school_code' => $isNewSchool ? 'required|string|unique:schools,code|max:50' : 'nullable|string|max:50',
            'new_sub_county' => 'nullable|string|max:255',
            'new_zone' => 'nullable|string|max:255',
            'new_ward' => $isNewSchool ? 'required|string|max:255' : 'nullable|string|max:255',
        ]);

        $schoolId = $validated['school_id'] ?? null;

        // If sub-county admin opted to register a new school inline
        if ($isNewSchool) {
            $school = School::create([
                'name' => $validated['new_school_name'],
                'code' => $validated['new_school_code'],
                'level' => 'primary',
                'ward' => $validated['new_ward'] ?? 'Unassigned',
                'sub_county' => $validated['new_sub_county'] ?? null,
                'zone' => $validated['new_zone'] ?? null,
            ]);
            $schoolId = $school->id;
        }

        Device::create([
            'school_id' => $schoolId,
            'serial_number' => strtoupper($validated['serial_number']),
            'type' => $validated['type'],
            'assigned_to' => $validated['assigned_to'],
            'status' => 'functional',
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Device registered successfully.'], 201);
        }

        return redirect()->route('dashboard')->with('success', 'DLP device registered successfully.');
    }
}
