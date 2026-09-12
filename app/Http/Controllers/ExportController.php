<?php

namespace App\Http\Controllers;

use App\Support\SensorLogAggregator;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function sensorLogs(Request $request, SensorLogAggregator $aggregator): StreamedResponse
    {
        $range = $request->query('range', '24h');
        abort_unless(in_array($range, ['24h', '7d', '30d', '1y'], true), 422);
        $averages = $aggregator->averages($range);

        return response()->streamDownload(function () use ($averages): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['periode', 'rata_rata_suhu_c', 'rata_rata_kelembapan_persen', 'rata_rata_asap_gas', 'jumlah_sampel', 'jumlah_node']);

            foreach ($averages as $average) {
                fputcsv($handle, [$average['label'], $average['suhu'], $average['kelembapan'], $average['asap'], $average['samples'], $average['nodes']]);
            }

            fclose($handle);
        }, 'urecel-rerata-semua-node-'.$range.'-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
