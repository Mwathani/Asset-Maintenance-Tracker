<?php

namespace Database\Factories;

use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeviceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'serial_number' => 'SN-' . strtoupper(fake()->unique()->bothify('??###-####')),
            'type' => fake()->randomElement(['Learner Digital Device', 'Teacher Laptop', 'Projector', 'Wi-Fi Router']),
            'assigned_to' => 'Lab / ' . fake()->name(),
            'status' => fake()->randomElement(['functional', 'functional', 'functional', 'damaged', 'missing']),
            'school_id' => School::factory(),
        ];
    }
}