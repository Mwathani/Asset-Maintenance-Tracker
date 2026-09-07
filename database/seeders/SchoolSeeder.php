<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        // Create Sub-County Administrator
        User::firstOrCreate(
            ['email' => 'admin@subcounty.go.ke'],
            [
                'name' => 'Sub-County ICT Officer',
                'password' => Hash::make('password123'),
                'is_subcounty_admin' => true,
                'school_id' => null,
            ]
        );

        // Create 5 schools, each with an associated School Patron user
        School::factory(5)->create()->each(function ($school) {
            User::create([
                'name' => $school->name . ' Patron',
                'email' => strtolower(preg_replace('/[^a-z0-9]/', '', $school->code)) . '@school.go.ke',
                'password' => Hash::make('password123'),
                'is_subcounty_admin' => false,
                'school_id' => $school->id,
            ]);
        });
    }
}