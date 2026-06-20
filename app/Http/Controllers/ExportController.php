<?php

namespace App\Http\Controllers;

use App\Models\SensorLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function sensorLogs(Request $request): StreamedResponse
    {
        $query = SensorLog::with('node')->orderByDesc('created_at');

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }

        if ($request->filled('month')) {
            $query->whereYear('created_at', substr($request->month, 0, 4))
                ->whereMonth('created_at', substr($request->month, 5, 2));
        }

        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->integer('year'));
        }

        $format = $request->query('format', 'csv');
        $extension = $format === 'excel' ? 'xls' : 'csv';

        return response()->streamDownload(function () use ($query): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['timestamp', 'node_id', 'nama_node', 'lokasi', 'suhu', 'kelembapan', 'asap']);

            $query->chunk(1000, function ($logs) use ($handle): void {
                foreach ($logs as $log) {
                    fputcsv($handle, [
                        $log->created_at,
                        $log->node->node_id,
                        $log->node->nama_node,
                        $log->node->lokasi,
                        $log->suhu,
                        $log->kelembapan,
                        $log->asap,
                    ]);
                }
            });

            fclose($handle);
        }, 'urecel-sensor-logs-'.now()->format('Ymd-His').'.'.$extension, [
            'Content-Type' => $extension === 'xls' ? 'application/vnd.ms-excel' : 'text/csv',
        ]);
    }
}
