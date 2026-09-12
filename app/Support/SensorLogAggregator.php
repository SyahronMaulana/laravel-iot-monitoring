<?php

namespace App\Support;

use App\Models\SensorLog;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class SensorLogAggregator
{
    /**
     * @return array{from: CarbonInterface, unit: string, label_format: string}
     */
    public function settings(string $range): array
    {
        return match ($range) {
            '7d' => ['from' => now()->subDays(7)->startOfDay(), 'unit' => 'day', 'label_format' => 'd M Y'],
            '30d' => ['from' => now()->subDays(30)->startOfDay(), 'unit' => 'day', 'label_format' => 'd M Y'],
            '1y' => ['from' => now()->subYear()->startOfMonth(), 'unit' => 'month', 'label_format' => 'M Y'],
            default => ['from' => now()->subDay()->startOfHour(), 'unit' => 'hour', 'label_format' => 'd M H:00'],
        };
    }

    /**
     * @return Collection<int, array{period: string, label: string, suhu: float, kelembapan: float, asap: float, samples: int, nodes: int}>
     */
    public function averages(string $range, ?int $nodeId = null): Collection
    {
        $settings = $this->settings($range);
        $logs = SensorLog::query()
            ->when($nodeId, fn ($query) => $query->where('node_id', $nodeId))
            ->where('created_at', '>=', $settings['from'])
            ->orderBy('created_at')
            ->get();

        return $logs->groupBy(fn (SensorLog $log) => $log->created_at->copy()->startOf($settings['unit'])->toIso8601String())
            ->map(function (Collection $bucket) use ($settings): array {
                /** @var SensorLog $first */
                $first = $bucket->first();
                $period = $first->created_at->copy()->startOf($settings['unit']);

                return [
                    'period' => $period->toIso8601String(),
                    'label' => $period->format($settings['label_format']),
                    'suhu' => round((float) $bucket->avg('suhu'), 2),
                    'kelembapan' => round((float) $bucket->avg('kelembapan'), 2),
                    'asap' => round((float) $bucket->avg('asap'), 2),
                    'samples' => $bucket->count(),
                    'nodes' => $bucket->pluck('node_id')->unique()->count(),
                ];
            })
            ->values();
    }
}
