<?php

namespace Database\Factories;

use App\Models\Node;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Node>
 */
class NodeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'node_id' => 'FOAM-'.fake()->unique()->numberBetween(100, 999),
            'nama_node' => 'Foam Node '.fake()->unique()->numberBetween(100, 999),
            'lokasi' => fake()->randomElement(['Warehouse A', 'Warehouse B', 'Mixing Area', 'Dispatch Bay']),
            'deskripsi' => fake()->sentence(),
            'status' => 'active',
            'last_seen' => now()->subSeconds(fake()->numberBetween(1, 90)),
        ];
    }
}
