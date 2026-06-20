<?php

namespace Database\Factories;

use App\Models\AlarmLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AlarmLog>
 */
class AlarmLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenis = fake()->randomElement(['warning_temperature', 'danger_smoke']);

        return [
            'jenis_alarm' => $jenis,
            'nilai' => $jenis === 'warning_temperature' ? fake()->randomFloat(2, 35, 45) : fake()->numberBetween(1800, 2600),
            'pesan' => $jenis === 'warning_temperature' ? 'Suhu melebihi ambang batas' : 'Asap/gas melebihi ambang batas',
            'created_at' => now()->subMinutes(fake()->numberBetween(1, 1440)),
        ];
    }
}
