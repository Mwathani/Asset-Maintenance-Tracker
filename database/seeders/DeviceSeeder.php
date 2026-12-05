<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\School;
use Illuminate\Database\Seeder;

class DeviceSeeder extends Seeder
{
    public function run(): void
    {
        $schools = School::all();

        if ($schools->isEmpty()) {
            return;
        }

        // Assign 8-12 devices to each existing school
        foreach ($schools as $school) {
            Device::factory(rand(8, 12))->create([
                'school_id' => $school->id,
            ]);
        }
    }
}
