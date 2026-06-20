<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SensorStoreRequest;
use App\Models\AlarmLog;
use App\Models\DeviceStatus;
use App\Models\Node;
use App\Models\SensorLog;
use Illuminate\Http\JsonResponse;

class SensorApiController extends Controller
{
    public function store(SensorStoreRequest $request): JsonResponse
    {
        $data = $request->validated();

        $node = Node::firstOrCreate(
            ['node_id' => $data['node_id']],
            [
                'nama_node' => $data['node_id'],
                'lokasi' => 'Auto Registered',
                'deskripsi' => 'Registered automatically from ESP32 Master REST API.',
                'status' => 'active',
            ]
        );

        $now = now();

        SensorLog::create([
            'node_id' => $node->id,
            'suhu' => $data['suhu'],
            'kelembapan' => $data['kelembapan'],
            'asap' => $data['asap'],
            'created_at' => $now,
        ]);

        DeviceStatus::updateOrCreate(
            ['node_id' => $node->id],
            [
                'suhu' => $data['suhu'],
                'kelembapan' => $data['kelembapan'],
                'asap' => $data['asap'],
                'online' => ($data['status'] ?? 'online') === 'online',
                'last_update' => $now,
            ]
        );

        $node->update(['last_seen' => $now]);

        if ($data['suhu'] >= 35) {
            AlarmLog::create([
                'node_id' => $node->id,
                'jenis_alarm' => 'warning_temperature',
                'nilai' => $data['suhu'],
                'pesan' => 'Suhu node '.$node->node_id.' mencapai '.$data['suhu'].' C.',
                'created_at' => $now,
            ]);
        }

        if ($data['asap'] >= 1800) {
            AlarmLog::create([
                'node_id' => $node->id,
                'jenis_alarm' => 'danger_smoke',
                'nilai' => $data['asap'],
                'pesan' => 'Asap/gas node '.$node->node_id.' mencapai '.$data['asap'].'.',
                'created_at' => $now,
            ]);
        }

        return response()->json(['success' => true]);
    }
}
