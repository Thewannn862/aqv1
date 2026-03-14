<?php

namespace App\Http\Controllers;

use App\Models\SensorData;

class DashboardController extends Controller
{
    public function index()
    {
        $latest = SensorData::orderByDesc('waktu')->first();

        $latestTen = SensorData::orderByDesc('waktu')
            ->limit(10)
            ->get();

        return view('dashboard', [
            'latest' => $latest,
            'latestTen' => $latestTen,
        ]);
    }
}
