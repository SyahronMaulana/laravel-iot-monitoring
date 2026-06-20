<?php

namespace App\Http\Controllers;

use App\Models\Node;
use App\Models\SensorLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoricalController extends Controller
{
    public function index(): View
    {
        return view('historical.index', ['nodes' => Node::orderBy('node_id')->get()]);
    }

    public function compare(Request $request): JsonResponse
    {
        $nodeIds = collect(explode(',', (string) $request->query('nodes')))->filter()->take(10);
        $range = $request->query('range', '24h');
        $from = match ($range) {
            '7d' => now()->subDays(7),
            '30d' => now()->subDays(30),
            '1y' => now()->subYear(),
            default => now()->subDay(),
        };

        $nodes = Node::whereIn('id', $nodeIds)->orderBy('node_id')->get();

        return response()->json([
            'series' => $nodes->map(function (Node $node) use ($from): array {
                $logs = SensorLog::where('node_id', $node->id)
                    ->where('created_at', '>=', $from)
                    ->orderBy('created_at')
                    ->limit(700)
                    ->get();

                return [
                    'name' => $node->node_id,
                    'labels' => $logs->map(fn (SensorLog $log) => $log->created_at->format('d M H:i')),
                    'suhu' => $logs->pluck('suhu')->map(fn ($value) => (float) $value),
                    'kelembapan' => $logs->pluck('kelembapan')->map(fn ($value) => (float) $value),
                    'asap' => $logs->pluck('asap'),
                ];
            }),
        ]);
    }
}
