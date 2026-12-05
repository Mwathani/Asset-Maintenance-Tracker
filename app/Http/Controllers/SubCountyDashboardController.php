<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\School;

class SubCountyDashboardController extends Controller
{
    public function index()
    {
        // Fetch schools with individual device status counts using subqueries
        $schools = School::withCount([
            'devices as total_devices',
            'devices as functional_devices' => fn ($q) => $q->where('status', 'functional'),
            'devices as damaged_devices' => fn ($q) => $q->where('status', 'damaged'),
            'devices as missing_devices' => fn ($q) => $q->where('status', 'missing'),
        ])->get();

        // Calculate overall sub-county metrics for summary cards
        $summary = [
            'total_schools' => School::count(),
            'total_devices' => Device::count(),
            'functional' => Device::where('status', 'functional')->count(),
            'damaged' => Device::where('status', 'damaged')->count(),
            'missing' => Device::where('status', 'missing')->count(),
        ];

        return view('sub-county.dashboard', compact('schools', 'summary'));
    }
}
