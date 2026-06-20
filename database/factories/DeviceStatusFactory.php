<?php

namespace Database\Factories;

use App\Models\DeviceStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DeviceStatus>
 */
class DeviceStatusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $suhu = fake()->randomFloat(2, 27, 39);
        $asap = fake()->numberBetween(300, 1900);

        return [
            'suhu' => $suhu,
            'kelembapan' => fake()->randomFloat(2, 48, 80),
            'asap' => $asap,
            'online' => fake()->boolean(85),
            'last_update' => now()->subSeconds(fake()->numberBetween(1, 70)),
        ];
    }
}
