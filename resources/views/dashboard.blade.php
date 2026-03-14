@extends('layouts.app')

@section('title', 'Dashboard - MuktiAQ')

@section('content')
    @if (!$latest)
        <div class="bg-[var(--card-bg)] border border-slate-700 rounded-[12px] p-6 text-center text-slate-300 shadow-md">
            Belum ada data sensor yang masuk.
        </div>
    @else
        <div class="grid md:grid-cols-3 gap-4 mb-6">
            <div class="bg-[var(--card-bg)] border border-slate-700 rounded-[12px] p-4 flex flex-col gap-2 shadow-md">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">CO₂ (ppm)</span>
                    <span class="text-slate-400 text-lg">🌫️</span>
                </div>
                <div id="co2Value" class="text-3xl font-semibold text-[var(--primary-color)]">
                    {{ number_format($latest->ppm, 0) }}
                </div>
                <div class="text-[11px] text-slate-400">
                    Terakhir update: <span id="lastUpdated">{{ $latest->waktu->format('d M Y H:i') }}</span>
                </div>
            </div>
            <div class="bg-[var(--card-bg)] border border-slate-700 rounded-[12px] p-4 flex flex-col gap-2 shadow-md">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">Suhu</span>
                    <span class="text-slate-400 text-lg">🌡️</span>
                </div>
                <div id="tempValue" class="text-3xl font-semibold text-emerald-300">
                    {{ number_format($latest->suhu, 1) }}°C
                </div>
            </div>
            <div class="bg-[var(--card-bg)] border border-slate-700 rounded-[12px] p-4 flex flex-col gap-2 shadow-md">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">Kelembaban</span>
                    <span class="text-slate-400 text-lg">💧</span>
                </div>
                <div id="humValue" class="text-3xl font-semibold text-cyan-300">
                    {{ number_format($latest->kelembaban, 1) }}%
                </div>
            </div>
        </div>

        <div class="mb-6 bg-[var(--card-bg)] border border-slate-700 rounded-[12px] p-4 flex flex-col gap-2 shadow-md">
            <div class="text-sm text-slate-200 font-semibold">Ringkasan</div>
            <div class="flex items-center gap-2">
                <span id="qualityStatus" class="text-lg font-semibold"></span>
                <span class="text-[11px] text-slate-400">berdasarkan CO₂ saat ini</span>
            </div>
            <div id="qualityDesc" class="text-[13px] text-slate-300"></div>
        </div>

        <div class="bg-[var(--card-bg)] border border-slate-700 rounded-[12px] p-4 shadow-md">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <div class="text-sm font-semibold text-slate-100">10 Data Terakhir</div>
                    <div class="text-[11px] text-slate-400">Riwayat pembacaan terbaru dari sensor.</div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-[12px]">
                    <thead class="bg-[var(--secondary-color)] text-slate-100">
                        <tr>
                            <th class="px-3 py-2 text-left">Waktu</th>
                            <th class="px-3 py-2 text-center">CO₂ (ppm)</th>
                            <th class="px-3 py-2 text-center">Suhu (°C)</th>
                            <th class="px-3 py-2 text-center">Kelembaban (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestTen as $row)
                            <tr class="border-t border-slate-700 hover:bg-slate-800/80">
                                <td class="px-3 py-2 text-slate-100">
                                    {{ $row->waktu->format('d M Y H:i') }}
                                </td>
                                <td class="px-3 py-2 text-center text-slate-100">
                                    {{ number_format($row->ppm, 0) }}
                                </td>
                                <td class="px-3 py-2 text-center text-slate-100">
                                    {{ number_format($row->suhu, 1) }}
                                </td>
                                <td class="px-3 py-2 text-center text-slate-100">
                                    {{ number_format($row->kelembaban, 1) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-4 text-center text-slate-400">
                                    Belum ada data yang bisa ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
@if ($latest)
<script>
    function setStatusFromPPM(ppm) {
        var statusText;
        var statusClass;
        if (ppm >= 350 && ppm <= 450) {
            statusText = "Baik"; statusClass = "baik";
        } else if (ppm >= 451 && ppm <= 1000) {
            statusText = "Sedang"; statusClass = "sedang";
        } else if (ppm >= 1001 && ppm <= 2000) {
            statusText = "Tidak Sehat"; statusClass = "tidak-sehat";
        } else if (ppm >= 2001 && ppm <= 5000) {
            statusText = "Buruk"; statusClass = "buruk";
        } else if (ppm > 5000) {
            statusText = "Sangat Buruk"; statusClass = "sangat-buruk";
        } else {
            statusText = "Tidak Diketahui"; statusClass = "";
        }

        var qs = document.getElementById('qualityStatus');
        var qd = document.getElementById('qualityDesc');

        if (qs) {
            qs.textContent = statusText;
            qs.className = 'text-lg font-semibold ' + statusClass;
        }
        if (qd) {
            if (statusText === "Baik") {
                qd.textContent = "Kualitas udara baik dan nyaman untuk beraktivitas.";
            } else if (statusText === "Sedang") {
                qd.textContent = "Kualitas udara masih cukup baik untuk beraktivitas.";
            } else if (statusText === "Tidak Sehat") {
                qd.textContent = "Kualitas udara tidak sehat.";
            } else if (statusText === "Buruk") {
                qd.textContent = "Kualitas udara buruk.";
            } else if (statusText === "Sangat Buruk") {
                qd.textContent = "Kualitas udara sangat buruk, hindari berada di area ini terlalu lama.";
            } else {
                qd.textContent = "Status kualitas udara belum dapat ditentukan.";
            }
        }
    }

    setStatusFromPPM({{ $latest->ppm }});

    async function fetchLatest() {
        try {
            const res = await fetch('{{ url('/api/sensor/latest') }}');
            const json = await res.json();
            if (json.status !== 'ok') {
                return;
            }
            const d = json.data;
            var ppm = parseFloat(d.ppm);
            var suhu = parseFloat(d.suhu);
            var kelembaban = parseFloat(d.kelembaban);
            var waktu = new Date(d.waktu);
            var co2El = document.getElementById('co2Value');
            var tempEl = document.getElementById('tempValue');
            var humEl = document.getElementById('humValue');
            var lastEl = document.getElementById('lastUpdated');
            if (co2El) co2El.textContent = Math.round(ppm);
            if (tempEl) tempEl.textContent = suhu.toFixed(1) + '°C';
            if (humEl) humEl.textContent = kelembaban.toFixed(1) + '%';
            if (lastEl) lastEl.textContent = waktu.toLocaleString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
            setStatusFromPPM(ppm);
        } catch (e) {
            console.error(e);
        }
    }

    setInterval(fetchLatest, 10000);
</script>
@endif
@endsection
