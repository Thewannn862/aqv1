<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SensorData;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'ppm' => 'required|numeric',
            'suhu' => 'required|numeric',
            'kelembaban' => 'required|numeric',
        ]);

        $sensor = SensorData::create([
            'ppm' => $data['ppm'],
            'suhu' => $data['suhu'],
            'kelembaban' => $data['kelembaban'],
            'waktu' => now(),
        ]);

        return response()->json([
            'status' => 'ok',
            'data' => [
                'id' => $sensor->id ?? null,
                'ppm' => $sensor->ppm,
                'suhu' => $sensor->suhu,
                'kelembaban' => $sensor->kelembaban,
                'waktu' => $sensor->waktu->toDateTimeString(),
            ],
        ]);
    }

    public function latest()
    {
        $latest = SensorData::orderByDesc('waktu')->first();

        if (!$latest) {
            return response()->json(['status' => 'empty']);
        }

        return response()->json([
            'status' => 'ok',
            'data' => [
                'id' => $latest->id ?? null,
                'ppm' => $latest->ppm,
                'suhu' => $latest->suhu,
                'kelembaban' => $latest->kelembaban,
                'waktu' => $latest->waktu->toDateTimeString(),
            ],
        ]);
    }
}
