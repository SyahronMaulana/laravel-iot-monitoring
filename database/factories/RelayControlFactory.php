<?php

namespace Database\Factories;

use App\Models\RelayControl;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RelayControl>
 */
class RelayControlFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'blower' => false,
            'sirine' => false,
        ];
    }
}
