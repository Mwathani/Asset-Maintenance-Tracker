<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company() . ' ' . fake()->randomElement(['Primary', 'Secondary']) . ' School',
            'code' => 'SCH-' . fake()->unique()->numerify('###'),
            'level' => fake()->randomElement(['primary', 'secondary']),
            'ward' => fake()->randomElement(['Central Ward', 'East Ward', 'West Ward', 'North Ward']),
            'sub_county' => 'Central Sub-County',
            'zone' => 'Zone ' . fake()->randomElement(['A', 'B', 'C']),
        ];
    }
}