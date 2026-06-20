<?php

namespace Tests\Feature;

use App\Models\DeviceStatus;
use App\Models\Node;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IndustrialApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_sensor_api_auto_registers_node_and_updates_status(): void
    {
        $response = $this->postJson('/api/sensor', [
            'node_id' => 'FOAM-500',
            'suhu' => 36.2,
            'kelembapan' => 64,
            'asap' => 450,
            'status' => 'online',
        ]);

        $response->assertOk()->assertJson(['success' => true]);

        $node = Node::where('node_id', 'FOAM-500')->firstOrFail();

        $this->assertDatabaseHas('sensor_logs', ['node_id' => $node->id, 'asap' => 450]);
        $this->assertDatabaseHas('device_statuses', ['node_id' => $node->id, 'online' => true]);
        $this->assertDatabaseHas('alarm_logs', ['node_id' => $node->id, 'jenis_alarm' => 'warning_temperature']);
    }

    public function test_control_api_returns_latest_relay_state(): void
    {
        \App\Models\RelayControl::create(['blower' => true, 'sirine' => false]);

        $this->getJson('/api/control')
            ->assertOk()
            ->assertJson(['blower' => 1, 'sirine' => 0]);
    }
}
