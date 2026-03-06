<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DeviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Device::create([
            'serial_number' => 'DLP-TABLET-001',
            'type' => 'Learner Tablet',
            'assigned_to' => 'Grade 7 West',
            'status' => 'functional'
        ]);
    }
}
