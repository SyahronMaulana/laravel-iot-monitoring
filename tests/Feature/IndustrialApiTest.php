<?php

namespace Tests\Feature;

use App\Models\DeviceStatus;
use App\Models\Node;
use App\Models\SensorLog;
use App\Models\User;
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

    public function test_admin_can_open_create_node_page_without_being_matched_as_a_node(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/nodes/create')
            ->assertOk()
            ->assertSee('Tambah Node');
    }

    public function test_node_detail_reads_all_three_sensor_values(): void
    {
        $node = Node::factory()->create(['last_seen' => now()]);
        DeviceStatus::factory()->create([
            'node_id' => $node->id,
            'suhu' => 29.5,
            'kelembapan' => 67.25,
            'asap' => 321,
            'online' => true,
        ]);
        $user = User::factory()->create(['role' => 'operator']);

        $this->actingAs($user)
            ->get(route('nodes.show', $node))
            ->assertOk()
            ->assertSee('29.50 C')
            ->assertSee('67.25%')
            ->assertSee('321');
    }

    public function test_dashboard_chart_and_csv_use_hourly_averages_from_all_nodes(): void
    {
        $firstNode = Node::factory()->create();
        $secondNode = Node::factory()->create();
        $timestamp = now()->subHour()->startOfHour()->addMinutes(10);

        SensorLog::create(['node_id' => $firstNode->id, 'suhu' => 20, 'kelembapan' => 40, 'asap' => 100, 'created_at' => $timestamp]);
        SensorLog::create(['node_id' => $secondNode->id, 'suhu' => 30, 'kelembapan' => 60, 'asap' => 300, 'created_at' => $timestamp->copy()->addMinutes(20)]);
        $user = User::factory()->create(['role' => 'operator']);

        $this->actingAs($user)
            ->getJson(route('dashboard.chart'))
            ->assertOk()
            ->assertJsonPath('suhu.0', 25)
            ->assertJsonPath('kelembapan.0', 50)
            ->assertJsonPath('asap.0', 200);

        $export = $this->actingAs($user)->get(route('export.sensor-logs', ['range' => '24h']));
        $export->assertOk();
        $this->assertStringContainsString('rata_rata_suhu_c', $export->streamedContent());
        $this->assertStringContainsString('25', $export->streamedContent());
    }
}
