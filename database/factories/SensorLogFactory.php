<?php

namespace Database\Factories;

use App\Models\SensorLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SensorLog>
 */
class SensorLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'suhu' => fake()->randomFloat(2, 25, 42),
            'kelembapan' => fake()->randomFloat(2, 45, 85),
            'asap' => fake()->numberBetween(250, 2200),
            'created_at' => now()->subMinutes(fake()->numberBetween(1, 1440)),
        ];
    }
}
