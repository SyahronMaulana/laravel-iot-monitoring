<?php

namespace Database\Seeders;

use App\Models\DeviceStatus;
use App\Models\Node;
use App\Models\RelayControl;
use App\Models\SensorLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'URECEL Admin',
            'email' => 'admin@urecel.local',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Control Operator',
            'email' => 'operator@urecel.local',
            'password' => Hash::make('password'),
            'role' => 'operator',
        ]);

        RelayControl::create(['blower' => false, 'sirine' => false, 'updated_by' => $admin->id]);

        collect(range(1, 12))->each(function (int $number): void {
            $node = Node::factory()->create([
                'node_id' => sprintf('FOAM-%03d', $number),
                'nama_node' => sprintf('Foam Storage Node %03d', $number),
                'lokasi' => 'Warehouse Zone '.ceil($number / 3),
            ]);

            DeviceStatus::factory()->create(['node_id' => $node->id]);
            SensorLog::factory(80)->create(['node_id' => $node->id]);
        });
    }
}
