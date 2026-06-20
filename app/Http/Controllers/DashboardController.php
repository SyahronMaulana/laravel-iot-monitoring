<?php

namespace App\Http\Controllers;

use App\Models\AlarmLog;
use App\Models\Node;
use App\Models\RelayControl;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'relay' => RelayControl::latest()->first() ?? RelayControl::create(),
            'recentAlarms' => AlarmLog::with('node')->latest('created_at')->limit(8)->get(),
        ]);
    }

    public function data(): JsonResponse
    {
        $nodes = Node::with('status')->where('status', 'active')->orderBy('node_id')->get();

        $payload = $nodes->map(function (Node $node): array {
            $state = $node->computedStatus();

            return [
                'id' => $node->id,
                'node_id' => $node->node_id,
                'nama_node' => $node->nama_node,
                'lokasi' => $node->lokasi,
                'suhu' => (float) ($node->status?->suhu ?? 0),
                'kelembapan' => (float) ($node->status?->kelembapan ?? 0),
                'asap' => (int) ($node->status?->asap ?? 0),
                'online' => $state !== 'offline',
                'status' => $state,
                'last_update' => optional($node->status?->last_update)->diffForHumans() ?? '-',
                'detail_url' => route('nodes.show', $node),
            ];
        });

        return response()->json([
            'summary' => [
                'total' => $payload->count(),
                'online' => $payload->where('status', '!=', 'offline')->count(),
                'offline' => $payload->where('status', 'offline')->count(),
                'warning' => $payload->where('status', 'warning')->count(),
                'danger' => $payload->where('status', 'danger')->count(),
            ],
            'nodes' => $payload->values(),
            'relay' => RelayControl::latest()->first(),
        ]);
    }
}
