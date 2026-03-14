@extends('layouts.app')

@section('title', 'Riwayat - MuktiAQ')

@section('content')
<div class="mb-4">
    <h1 class="text-base font-semibold text-white">History Monitoring</h1>
    <p class="text-[11px] text-slate-400 mt-1">
        Pilih periode untuk melihat grafik CO₂, suhu, dan kelembaban. Data maksimal 3 hari terakhir.
    </p>
</div>

<div class="bg-[var(--card-bg)] rounded-[12px] p-4 shadow-md mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="text-sm text-slate-200 font-medium">
            Pilih Periode:
        </div>
        <div>
            <select id="range" class="bg-[#0d1117] border border-slate-600 text-slate-100 text-xs rounded-[12px] px-3 py-2 focus:outline-none focus:border-[var(--primary-color)]">
                <option value="1h">1 Jam Terakhir</option>
                <option value="1d">1 Hari Terakhir</option>
                <option value="3d" selected>3 Hari Terakhir</option>
            </select>
        </div>
    </div>
</div>

<div class="grid md:grid-cols-3 gap-4 mb-6">
    <div class="bg-[var(--card-bg)] rounded-[12px] p-4 shadow-md">
        <h2 class="text-sm font-semibold text-slate-100 mb-2">Suhu (°C)</h2>
        <canvas id="chartSuhu" height="120"></canvas>
    </div>
    <div class="bg-[var(--card-bg)] rounded-[12px] p-4 shadow-md">
        <h2 class="text-sm font-semibold text-slate-100 mb-2">Kelembaban (%)</h2>
        <canvas id="chartKelembaban" height="120"></canvas>
    </div>
    <div class="bg-[var(--card-bg)] rounded-[12px] p-4 shadow-md">
        <h2 class="text-sm font-semibold text-slate-100 mb-2">CO₂ (ppm)</h2>
        <canvas id="chartPPM" height="120"></canvas>
    </div>
</div>

<div class="bg-[var(--card-bg)] rounded-[12px] shadow-md overflow-hidden">
    <div class="px-4 py-3 border-b border-slate-700 flex items-center justify-between">
        <div>
            <div class="text-sm font-semibold text-slate-100">Tabel Riwayat (maks. 3 hari)</div>
            <div class="text-[11px] text-slate-400">Data terbaru dari sensor udara.</div>
        </div>
        <a
            href="{{ route('history.export') }}"
            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-[12px] text-[11px] bg-[var(--primary-color)] text-[var(--bg-color)] hover:bg-emerald-400"
        >
            ⬇️ <span>Export CSV</span>
        </a>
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
                @forelse ($readings as $reading)
                    <tr class="border-t border-slate-700 hover:bg-slate-800/80">
                        <td class="px-3 py-2 text-slate-100">
                            {{ $reading->waktu->format('d M Y H:i') }}
                        </td>
                        <td class="px-3 py-2 text-center text-slate-100">
                            {{ number_format($reading->ppm, 0) }}
                        </td>
                        <td class="px-3 py-2 text-center text-slate-100">
                            {{ number_format($reading->suhu, 1) }}
                        </td>
                        <td class="px-3 py-2 text-center text-slate-100">
                            {{ number_format($reading->kelembaban, 1) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-3 py-4 text-center text-slate-400">
                            Belum ada data dalam 3 hari terakhir.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($readings->hasPages())
        <div class="px-4 py-3 border-t border-slate-700">
            {{ $readings->links() }}
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let chartSuhu, chartKelembaban, chartPPM;

    async function fetchAndRender(range) {
        try {
            const res = await fetch('{{ route('history.api') }}?range=' + encodeURIComponent(range));
            const data = await res.json();

            const waktu = data.map(d => d.waktu);
            const suhu = data.map(d => parseFloat(d.suhu));
            const kelembaban = data.map(d => parseFloat(d.kelembaban));
            const ppm = data.map(d => parseFloat(d.ppm));

            if (chartSuhu) {
                chartSuhu.data.labels = waktu;
                chartSuhu.data.datasets[0].data = suhu;
                chartSuhu.update();

                chartKelembaban.data.labels = waktu;
                chartKelembaban.data.datasets[0].data = kelembaban;
                chartKelembaban.update();

                chartPPM.data.labels = waktu;
                chartPPM.data.datasets[0].data = ppm;
                chartPPM.update();
            } else {
                chartSuhu = new Chart(document.getElementById('chartSuhu'), {
                    type: 'line',
                    data: {
                        labels: waktu,
                        datasets: [{
                            label: 'Suhu (°C)',
                            data: suhu,
                            borderColor: '#00c49a',
                            backgroundColor: 'rgba(0, 196, 154, 0.15)',
                            fill: true,
                            tension: 0.3,
                            pointRadius: 0
                        }]
                    },
                    options: {
                        plugins: { legend: { labels: { color: '#e0e0e0' } } },
                        scales: {
                            x: { ticks: { color: '#9ca3af' }, grid: { color: '#1f2933' } },
                            y: { ticks: { color: '#9ca3af' }, grid: { color: '#1f2933' } }
                        }
                    }
                });

                chartKelembaban = new Chart(document.getElementById('chartKelembaban'), {
                    type: 'line',
                    data: {
                        labels: waktu,
                        datasets: [{
                            label: 'Kelembaban (%)',
                            data: kelembaban,
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.2)',
                            fill: true,
                            tension: 0.3,
                            pointRadius: 0
                        }]
                    },
                    options: {
                        plugins: { legend: { labels: { color: '#e0e0e0' } } },
                        scales: {
                            x: { ticks: { color: '#9ca3af' }, grid: { color: '#1f2933' } },
                            y: { ticks: { color: '#9ca3af' }, grid: { color: '#1f2933' } }
                        }
                    }
                });

                chartPPM = new Chart(document.getElementById('chartPPM'), {
                    type: 'line',
                    data: {
                        labels: waktu,
                        datasets: [{
                            label: 'PPM',
                            data: ppm,
                            borderColor: '#dc3545',
                            backgroundColor: 'rgba(220, 53, 69, 0.2)',
                            fill: true,
                            tension: 0.3,
                            pointRadius: 0
                        }]
                    },
                    options: {
                        plugins: { legend: { labels: { color: '#e0e0e0' } } },
                        scales: {
                            x: { ticks: { color: '#9ca3af' }, grid: { color: '#1f2933' } },
                            y: { ticks: { color: '#9ca3af' }, grid: { color: '#1f2933' } }
                        }
                    }
                });
            }
        } catch (e) {
            console.error(e);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('range');
        if (!select) return;
        fetchAndRender(select.value);
        select.addEventListener('change', function () {
            fetchAndRender(this.value);
        });
    });
</script>
@endsection
