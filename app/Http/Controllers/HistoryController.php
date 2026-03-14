<?php

namespace App\Http\Controllers;

use App\Models\SensorData;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index()
    {
        $from = now()->subDays(3);

        $readings = SensorData::where('waktu', '>=', $from)
            ->orderByDesc('waktu')
            ->paginate(20);

        return view('history', [
            'readings' => $readings,
        ]);
    }

    public function api(Request $request)
    {
        $range = $request->query('range', '3d');

        switch ($range) {
            case '1h':
                $from = now()->subHour();
                break;
            case '1d':
                $from = now()->subDay();
                break;
            case '3d':
            default:
                $from = now()->subDays(3);
                break;
        }

        $rows = SensorData::where('waktu', '>=', $from)
            ->orderBy('waktu', 'asc')
            ->get(['waktu', 'ppm', 'suhu', 'kelembaban']);

        if (in_array($range, ['1d', '3d'])) {
            $maxPoints = 300;
            $count = $rows->count();

            if ($count > $maxPoints) {
                $step = (int) ceil($count / $maxPoints);
                $rows = $rows->filter(function ($item, $index) use ($step) {
                    return $index % $step === 0;
                })->values();
            }
        }

        return response()->json($rows);
    }

    public function export()
    {
        $from = now()->subDays(3);

        $rows = SensorData::where('waktu', '>=', $from)
            ->orderBy('waktu', 'asc')
            ->get(['waktu', 'ppm', 'suhu', 'kelembaban']);

        $filename = 'riwayat_3_hari_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return response()->stream(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['waktu', 'ppm', 'suhu', 'kelembaban']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->waktu ? $row->waktu->format('Y-m-d H:i:s') : '',
                    $row->ppm,
                    $row->suhu,
                    $row->kelembaban,
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
