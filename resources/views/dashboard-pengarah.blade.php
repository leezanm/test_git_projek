@extends('layouts.app')

@section('title', 'Dashboard Pengarah - SP3-POC PQC')
@section('page_title', 'Dashboard Pengarah')

@section('extra_css')
    @include('dashboard.partials.styles')
@endsection

@section('content')
<div class="dashboard-shell space-y-8">
    <div class="dashboard-hero rounded-[28px] border border-emerald-500/20 bg-gradient-to-r from-emerald-700 to-green-800 p-8 text-white shadow-lg">
        <div class="flex flex-col gap-6 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-emerald-100/80">Pemantauan Strategik</p>
                <h1 class="mt-3 text-3xl font-bold lg:text-4xl">Dashboard Pengarah</h1>
                <p class="mt-3 max-w-3xl text-sm leading-7 text-emerald-100">Gambaran menyeluruh terhadap beban kerja aktif, kelulusan, dan kemajuan outcome program dalam satu paparan ringkas.</p>
            </div>
            <a href="{{ route('permohonan.index', ['status_group' => 'fasa_permohonan']) }}" class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-emerald-900 transition hover:bg-emerald-50">
                Buka Senarai Permohonan
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 2xl:grid-cols-4">
        <div class="dashboard-stat-card rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-600">Jumlah Permohonan</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['jumlah'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Keseluruhan volum permohonan dalam sistem.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-blue-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-700">Permohonan Aktif</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['aktif'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Kes yang masih bergerak dalam aliran semakan atau dokumentasi.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-teal-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-teal-700">Diluluskan</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['diluluskan'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Permohonan yang telah melepasi peringkat kelulusan.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-emerald-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700">Selesai Perjanjian</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['selesai'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Kes yang telah lengkap sehingga penghujung fasa perjanjian.</p>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-5">

        {{-- Donut: Status Distribution --}}
        <div class="xl:col-span-2 rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Taburan Status</p>
            <h3 class="mt-1 text-lg font-bold text-slate-900">Keadaan Permohonan</h3>
            <div class="mt-6 flex items-center justify-center">
                <div class="relative h-52 w-52">
                    <canvas id="chart-donut"></canvas>
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-3xl font-bold text-slate-900">{{ $stats['jumlah'] }}</span>
                        <span class="text-xs text-slate-500 mt-1">Jumlah</span>
                    </div>
                </div>
            </div>
            <div id="donut-legend" class="mt-5 space-y-2"></div>
        </div>

        {{-- Line: Monthly Trend --}}
        <div class="xl:col-span-3 rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Trend Bulanan</p>
            <h3 class="mt-1 text-lg font-bold text-slate-900">Permohonan Diterima (12 Bulan)</h3>
            <div class="mt-6 h-56">
                <canvas id="chart-trend"></canvas>
            </div>
        </div>

    </div>

    {{-- Pipeline Bar Chart --}}
    <div class="rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Aliran Proses</p>
        <h3 class="mt-1 text-lg font-bold text-slate-900">Bilangan Permohonan Mengikut Fasa</h3>
        <div class="mt-6 h-56">
            <canvas id="chart-pipeline"></canvas>
        </div>
    </div>

</div>
@endsection

@section('extra_js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    Chart.defaults.font.family = "'Inter', 'ui-sans-serif', system-ui, sans-serif";
    Chart.defaults.color = '#64748b';

    // ── Donut: Status Distribution ──────────────────────────────────
    const statusBreakdown = @json($statusBreakdown);

    const statusGroups = [
        { label: 'Dalam Semakan',  color: '#f59e0b', statuses: ['Baru', 'Sedang Diproses', 'Menunggu Pengesahan', 'Menunggu Kelulusan'] },
        { label: 'Diluluskan',     color: '#14b8a6', statuses: ['Diluluskan'] },
        { label: 'Fasa Perjanjian',color: '#6366f1', statuses: ['Menunggu Dokumen Perjanjian', 'Menunggu Surat Tawaran MKN', 'Menunggu Surat Tawaran', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'] },
        { label: 'Fasa Serahan',   color: '#059669', statuses: ['Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'] },
        { label: 'Ditolak',        color: '#f43f5e', statuses: ['Ditolak'] },
    ];

    const donutData = statusGroups.map(g => ({
        label: g.label,
        value: g.statuses.reduce((sum, s) => sum + (statusBreakdown[s] || 0), 0),
        color: g.color,
    })).filter(d => d.value > 0);

    new Chart(document.getElementById('chart-donut'), {
        type: 'doughnut',
        data: {
            labels: donutData.map(d => d.label),
            datasets: [{
                data: donutData.map(d => d.value),
                backgroundColor: donutData.map(d => d.color),
                borderWidth: 3,
                borderColor: '#ffffff',
                hoverBorderWidth: 4,
            }],
        },
        options: {
            cutout: '72%',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.label + ': ' + ctx.parsed + ' permohonan',
                    },
                },
            },
        },
    });

    // Donut legend
    const legendEl = document.getElementById('donut-legend');
    donutData.forEach(d => {
        const row = document.createElement('div');
        row.className = 'flex items-center justify-between text-sm';
        row.innerHTML = `<span class="flex items-center gap-2"><span style="background:${d.color}" class="inline-block h-2.5 w-2.5 rounded-full shrink-0"></span><span class="text-slate-600">${d.label}</span></span><span class="font-semibold text-slate-900">${d.value}</span>`;
        legendEl.appendChild(row);
    });

    // ── Line: Monthly Trend ─────────────────────────────────────────
    const trendLabels = @json($trendLabels);
    const trendData   = @json($trendData);

    new Chart(document.getElementById('chart-trend'), {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Permohonan',
                data: trendData,
                borderColor: '#059669',
                backgroundColor: 'rgba(5, 150, 105, 0.08)',
                borderWidth: 2.5,
                pointRadius: 4,
                pointBackgroundColor: '#059669',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                fill: true,
                tension: 0.4,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.parsed.y + ' permohonan',
                    },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: { font: { size: 11 } },
                },
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, font: { size: 11 } },
                    grid: { color: 'rgba(148,163,184,0.15)' },
                    border: { display: false },
                },
            },
        },
    });

    // ── Bar: Pipeline ───────────────────────────────────────────────
    const pipelineLabels = @json(array_keys($pipeline));
    const pipelineData   = @json(array_values($pipeline));
    const pipelineColors = ['#6366f1', '#14b8a6', '#8b5cf6', '#f59e0b', '#059669'];

    new Chart(document.getElementById('chart-pipeline'), {
        type: 'bar',
        data: {
            labels: pipelineLabels,
            datasets: [{
                label: 'Permohonan',
                data: pipelineData,
                backgroundColor: pipelineColors,
                borderRadius: 10,
                borderSkipped: false,
                barThickness: 40,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.parsed.y + ' permohonan',
                    },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: { font: { size: 12, weight: '500' } },
                },
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, font: { size: 11 } },
                    grid: { color: 'rgba(148,163,184,0.15)' },
                    border: { display: false },
                },
            },
        },
    });
});
</script>
@endsection
