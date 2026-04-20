@extends('layouts.app')

@section('title', 'Dashboard Ketua PMO - SP3-POC PQC')
@section('page_title', 'Dashboard Ketua PMO')

@section('extra_css')
    @include('dashboard.partials.styles')
@endsection

@section('content')
<div class="dashboard-shell space-y-8">
    <div class="dashboard-hero rounded-[28px] border border-rose-500/20 bg-gradient-to-r from-rose-700 to-fuchsia-800 p-8 text-white shadow-lg">
        <div class="flex flex-col gap-6 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-rose-100/80">Kelulusan Peringkat PMO</p>
                <h1 class="mt-3 text-3xl font-bold lg:text-4xl">Dashboard Ketua PMO</h1>
                <p class="mt-3 max-w-3xl text-sm leading-7 text-rose-100">Pengesahan keputusan semakan, pemantauan kes menunggu surat tawaran, dan gambaran ringkas outcome perjanjian.</p>
            </div>
            <a href="{{ route('permohonan.index', ['status_group' => 'fasa_permohonan']) }}" class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-rose-900 transition hover:bg-rose-50">
                Buka Kes Untuk Pengesahan
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <a href="{{ route('permohonan.index', ['status_group' => 'fasa_permohonan']) }}" class="dashboard-stat-card block rounded-[24px] border-2 border-rose-300 bg-rose-50 p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-700">Menunggu Keputusan</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['untuk_disahkan'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Permohonan dan perjanjian yang sedang menunggu keputusan peringkat anda.</p>
        </a>
        <a href="{{ route('permohonan.index', ['status_group' => 'fasa_perjanjian']) }}" class="dashboard-stat-card block rounded-[24px] border border-fuchsia-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-fuchsia-700">Surat Tawaran</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['menunggu_surat'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Kes yang telah sampai ke peringkat menunggu surat tawaran.</p>
        </a>
        <a href="{{ route('permohonan.index', ['status_group' => 'fasa_serahan_100']) }}" class="dashboard-stat-card block rounded-[24px] border border-emerald-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700">Selesai Perjanjian</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['selesai'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Kes yang telah lengkap sehingga fasa perjanjian selesai.</p>
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-5">
        <div class="xl:col-span-2 rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Taburan Status</p>
            <h3 class="mt-1 text-lg font-bold text-slate-900">Fokus Tindakan PMO</h3>
            <div class="mt-6 flex items-center justify-center">
                <div class="relative h-52 w-52">
                    <canvas id="chart-donut-kpmo"></canvas>
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-3xl font-bold text-slate-900">{{ $stats['untuk_disahkan'] }}</span>
                        <span class="text-xs text-slate-500 mt-1">Menunggu Keputusan</span>
                    </div>
                </div>
            </div>
            <div id="donut-legend-kpmo" class="mt-5 space-y-2"></div>
        </div>

        <div class="xl:col-span-3 rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Trend Bulanan</p>
            <h3 class="mt-1 text-lg font-bold text-slate-900">Permohonan Diterima (12 Bulan)</h3>
            <div class="mt-6 h-56">
                <canvas id="chart-trend-kpmo"></canvas>
            </div>
        </div>
    </div>

    <div class="rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Aliran Kerja</p>
        <h3 class="mt-1 text-lg font-bold text-slate-900">Tahap Keputusan dan Kemajuan</h3>
        <div class="mt-6 h-56">
            <canvas id="chart-pipeline-kpmo"></canvas>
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

    const statusBreakdown = @json($statusBreakdown);
    const statusGroups = [
        { label: 'Menunggu Keputusan', color: '#e11d48', statuses: ['Menunggu Pengesahan', 'Menunggu Surat Tawaran MKN', 'Semakan Serahan 50%', 'Semakan Serahan 100%'] },
        { label: 'Surat Tawaran', color: '#d946ef', statuses: ['Menunggu Surat Tawaran'] },
        { label: 'Fasa Perjanjian', color: '#a855f7', statuses: ['Menunggu Dokumen Perjanjian', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'] },
        { label: 'Fasa Serahan', color: '#fb923c', statuses: ['Menunggu Dokumen Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'] },
        { label: 'Selesai', color: '#10b981', statuses: ['Selesai Perjanjian', 'Selesai Serahan Dokumen'] },
    ];

    const donutData = statusGroups.map(function (group) {
        return {
            label: group.label,
            value: group.statuses.reduce(function (sum, status) {
                return sum + (statusBreakdown[status] || 0);
            }, 0),
            color: group.color,
        };
    }).filter(function (item) {
        return item.value > 0;
    });

    new Chart(document.getElementById('chart-donut-kpmo'), {
        type: 'doughnut',
        data: {
            labels: donutData.map(function (item) { return item.label; }),
            datasets: [{
                data: donutData.map(function (item) { return item.value; }),
                backgroundColor: donutData.map(function (item) { return item.color; }),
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
                        label: function (ctx) {
                            return ' ' + ctx.label + ': ' + ctx.parsed + ' permohonan';
                        },
                    },
                },
            },
        },
    });

    const legendEl = document.getElementById('donut-legend-kpmo');
    donutData.forEach(function (item) {
        const row = document.createElement('div');
        row.className = 'flex items-center justify-between text-sm';
        row.innerHTML = '<span class="flex items-center gap-2"><span style="background:' + item.color + '" class="inline-block h-2.5 w-2.5 rounded-full shrink-0"></span><span class="text-slate-600">' + item.label + '</span></span><span class="font-semibold text-slate-900">' + item.value + '</span>';
        legendEl.appendChild(row);
    });

    new Chart(document.getElementById('chart-trend-kpmo'), {
        type: 'line',
        data: {
            labels: @json($trendLabels),
            datasets: [{
                label: 'Permohonan',
                data: @json($trendData),
                borderColor: '#e11d48',
                backgroundColor: 'rgba(225, 29, 72, 0.08)',
                borderWidth: 2.5,
                pointRadius: 4,
                pointBackgroundColor: '#e11d48',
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
                        label: function (ctx) {
                            return ' ' + ctx.parsed.y + ' permohonan';
                        },
                    },
                },
            },
            scales: {
                x: { grid: { display: false }, border: { display: false }, ticks: { font: { size: 11 } } },
                y: { beginAtZero: true, ticks: { precision: 0, font: { size: 11 } }, grid: { color: 'rgba(148,163,184,0.15)' }, border: { display: false } },
            },
        },
    });

    new Chart(document.getElementById('chart-pipeline-kpmo'), {
        type: 'bar',
        data: {
            labels: @json(array_keys($pipeline)),
            datasets: [{
                label: 'Permohonan',
                data: @json(array_values($pipeline)),
                backgroundColor: ['#e11d48', '#d946ef', '#a855f7', '#fb923c', '#10b981'],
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
                        label: function (ctx) {
                            return ' ' + ctx.parsed.y + ' permohonan';
                        },
                    },
                },
            },
            scales: {
                x: { grid: { display: false }, border: { display: false }, ticks: { font: { size: 12, weight: '500' } } },
                y: { beginAtZero: true, ticks: { precision: 0, font: { size: 11 } }, grid: { color: 'rgba(148,163,184,0.15)' }, border: { display: false } },
            },
        },
    });
});
</script>
@endsection
