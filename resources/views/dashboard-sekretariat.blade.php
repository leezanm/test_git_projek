@extends('layouts.app')

@section('title', 'Dashboard Sekretariat - SP3-POC PQC')
@section('page_title', 'Dashboard Sekretariat')

@section('extra_css')
    @include('dashboard.partials.styles')
@endsection

@section('content')
@php
    $requiresSekretariatAction = [
        'menunggu_tawaran' => $stats['menunggu_tawaran'] > 0,
        'baru' => $stats['baru'] > 0,
        'diproses' => $stats['diproses'] > 0,
        'semakan_perjanjian' => $stats['semakan_perjanjian'] > 0,
        'semakan_serahan' => $stats['semakan_serahan'] > 0,
    ];
@endphp

<div class="dashboard-shell space-y-8">
    <div class="dashboard-hero rounded-[28px] border border-teal-500/20 bg-gradient-to-r from-teal-700 to-cyan-800 p-8 text-white shadow-lg">
        <div class="flex flex-col gap-6 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-teal-100/80">Peranan Operasi</p>
                <h1 class="mt-3 text-3xl font-bold lg:text-4xl">Dashboard Sekretariat</h1>
                <p class="mt-3 max-w-3xl text-sm leading-7 text-teal-100">Semakan awal, pengurusan dokumen, dan tindakan pembetulan permohonan dikumpulkan dalam satu paparan kerja yang lebih jelas.</p>
            </div>
            <a href="{{ route('permohonan.index', ['status_group' => 'fasa_permohonan']) }}" class="dashboard-hero-action text-teal-900 hover:bg-teal-50">
                Buka Kes Untuk Tindakan
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3 xl:grid-cols-3">
        <a href="{{ $requiresSekretariatAction['baru'] ? route('permohonan.index', ['status_group' => 'baru']) : '#' }}" aria-disabled="{{ $requiresSekretariatAction['baru'] ? 'false' : 'true' }}" data-action-state="{{ $requiresSekretariatAction['baru'] ? 'active' : 'idle' }}" data-action-tone="amber" class="dashboard-stat-card sek-action-card block rounded-[24px] border p-5 shadow-sm transition {{ $requiresSekretariatAction['baru'] ? 'hover:-translate-y-0.5 hover:shadow-md cursor-pointer' : 'cursor-not-allowed opacity-80' }} {{ $requiresSekretariatAction['baru'] ? 'border-amber-300 bg-amber-50' : 'border-slate-200 bg-white' }}">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] {{ $requiresSekretariatAction['baru'] ? 'text-amber-700' : 'text-slate-500' }}">Permohonan Baru</p>
            <p class="mt-3 text-3xl font-bold {{ $requiresSekretariatAction['baru'] ? 'text-amber-900' : 'text-slate-900' }}">{{ $stats['baru'] }}</p>
            <p class="mt-2 text-sm {{ $requiresSekretariatAction['baru'] ? 'text-amber-700' : 'text-slate-500' }}">Rekod yang baru masuk dan perlukan semakan awal.</p>
            <p class="mt-3 text-xs font-semibold uppercase tracking-[0.16em] {{ $requiresSekretariatAction['baru'] ? 'text-amber-700' : 'text-slate-400' }}">{{ $requiresSekretariatAction['baru'] ? 'Klik untuk tindakan' : 'Tiada tindakan' }}</p>
        </a>
        <a href="{{ $requiresSekretariatAction['menunggu_tawaran'] ? route('permohonan.index', ['status_group' => 'surat_tawaran']) : '#' }}" aria-disabled="{{ $requiresSekretariatAction['menunggu_tawaran'] ? 'false' : 'true' }}" data-action-state="{{ $requiresSekretariatAction['menunggu_tawaran'] ? 'active' : 'idle' }}" data-action-tone="rose" class="dashboard-stat-card sek-action-card block rounded-[24px] border-2 p-5 shadow-sm transition {{ $requiresSekretariatAction['menunggu_tawaran'] ? 'hover:-translate-y-0.5 hover:shadow-md cursor-pointer' : 'cursor-not-allowed opacity-80' }} {{ $requiresSekretariatAction['menunggu_tawaran'] ? 'border-rose-300 bg-rose-50' : 'border-slate-200 bg-white' }}">
            <div class="flex items-start justify-between">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] {{ $requiresSekretariatAction['menunggu_tawaran'] ? 'text-rose-700' : 'text-slate-500' }}">Perlu Upload Surat Tawaran</p>
                <span class="flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold {{ $requiresSekretariatAction['menunggu_tawaran'] ? 'bg-rose-600 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $stats['menunggu_tawaran'] }}</span>
            </div>
            <p class="mt-3 text-3xl font-bold {{ $requiresSekretariatAction['menunggu_tawaran'] ? 'text-rose-900' : 'text-slate-900' }}">{{ $stats['menunggu_tawaran'] }}</p>
            <p class="mt-2 text-sm {{ $requiresSekretariatAction['menunggu_tawaran'] ? 'text-rose-700' : 'text-slate-500' }}">Permohonan diluluskan Ketua PMO — muat naik surat tawaran untuk aktifkan fasa perjanjian.</p>
            <p class="mt-3 text-xs font-semibold uppercase tracking-[0.16em] {{ $requiresSekretariatAction['menunggu_tawaran'] ? 'text-rose-700' : 'text-slate-400' }}">{{ $requiresSekretariatAction['menunggu_tawaran'] ? 'Klik untuk tindakan' : 'Tiada tindakan' }}</p>
        </a>
        <a href="{{ $requiresSekretariatAction['diproses'] ? route('permohonan.index', ['status_group' => 'sedang_diproses']) : '#' }}" aria-disabled="{{ $requiresSekretariatAction['diproses'] ? 'false' : 'true' }}" data-action-state="{{ $requiresSekretariatAction['diproses'] ? 'active' : 'idle' }}" data-action-tone="amber" class="dashboard-stat-card sek-action-card block rounded-[24px] border p-5 shadow-sm transition {{ $requiresSekretariatAction['diproses'] ? 'hover:-translate-y-0.5 hover:shadow-md cursor-pointer' : 'cursor-not-allowed opacity-80' }} {{ $requiresSekretariatAction['diproses'] ? 'border-amber-300 bg-amber-50' : 'border-slate-200 bg-white' }}">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] {{ $requiresSekretariatAction['diproses'] ? 'text-amber-700' : 'text-slate-500' }}">Sedang Diproses</p>
            <p class="mt-3 text-3xl font-bold {{ $requiresSekretariatAction['diproses'] ? 'text-amber-900' : 'text-slate-900' }}">{{ $stats['diproses'] }}</p>
            <p class="mt-2 text-sm {{ $requiresSekretariatAction['diproses'] ? 'text-amber-700' : 'text-slate-500' }}">Permohonan yang sedang bergerak dalam aliran semakan.</p>
            <p class="mt-3 text-xs font-semibold uppercase tracking-[0.16em] {{ $requiresSekretariatAction['diproses'] ? 'text-amber-700' : 'text-slate-400' }}">{{ $requiresSekretariatAction['diproses'] ? 'Klik untuk tindakan' : 'Tiada tindakan' }}</p>
        </a>
        <a href="{{ $requiresSekretariatAction['semakan_perjanjian'] ? route('permohonan.index', ['status_group' => 'perjanjian_semakan']) : '#' }}" aria-disabled="{{ $requiresSekretariatAction['semakan_perjanjian'] ? 'false' : 'true' }}" data-action-state="{{ $requiresSekretariatAction['semakan_perjanjian'] ? 'active' : 'idle' }}" data-action-tone="violet" class="dashboard-stat-card sek-action-card block rounded-[24px] border-2 p-5 shadow-sm transition {{ $requiresSekretariatAction['semakan_perjanjian'] ? 'hover:-translate-y-0.5 hover:shadow-md cursor-pointer' : 'cursor-not-allowed opacity-80' }} {{ $requiresSekretariatAction['semakan_perjanjian'] ? 'border-violet-300 bg-violet-50' : 'border-slate-200 bg-white' }}">
            <div class="flex items-start justify-between">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] {{ $requiresSekretariatAction['semakan_perjanjian'] ? 'text-violet-700' : 'text-slate-500' }}">Semakan Dokumen Perjanjian</p>
                <span class="flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold {{ $requiresSekretariatAction['semakan_perjanjian'] ? 'bg-violet-600 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $stats['semakan_perjanjian'] }}</span>
            </div>
            <p class="mt-3 text-3xl font-bold {{ $requiresSekretariatAction['semakan_perjanjian'] ? 'text-violet-900' : 'text-slate-900' }}">{{ $stats['semakan_perjanjian'] }}</p>
            <p class="mt-2 text-sm {{ $requiresSekretariatAction['semakan_perjanjian'] ? 'text-violet-700' : 'text-slate-500' }}">Peserta telah menghantar dokumen perjanjian — perlu semakan sekretariat.</p>
            <p class="mt-3 text-xs font-semibold uppercase tracking-[0.16em] {{ $requiresSekretariatAction['semakan_perjanjian'] ? 'text-violet-700' : 'text-slate-400' }}">{{ $requiresSekretariatAction['semakan_perjanjian'] ? 'Klik untuk tindakan' : 'Tiada tindakan' }}</p>
        </a>
        <a href="{{ $requiresSekretariatAction['semakan_serahan'] ? route('permohonan.index', ['status_group' => 'serahan_semakan']) : '#' }}" aria-disabled="{{ $requiresSekretariatAction['semakan_serahan'] ? 'false' : 'true' }}" data-action-state="{{ $requiresSekretariatAction['semakan_serahan'] ? 'active' : 'idle' }}" data-action-tone="indigo" class="dashboard-stat-card sek-action-card block rounded-[24px] border-2 p-5 shadow-sm transition {{ $requiresSekretariatAction['semakan_serahan'] ? 'hover:-translate-y-0.5 hover:shadow-md cursor-pointer' : 'cursor-not-allowed opacity-80' }} {{ $requiresSekretariatAction['semakan_serahan'] ? 'border-indigo-300 bg-indigo-50' : 'border-slate-200 bg-white' }}">
            <div class="flex items-start justify-between">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] {{ $requiresSekretariatAction['semakan_serahan'] ? 'text-indigo-700' : 'text-slate-500' }}">Semakan Dokumen Serahan</p>
                <span class="flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold {{ $requiresSekretariatAction['semakan_serahan'] ? 'bg-indigo-600 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $stats['semakan_serahan'] }}</span>
            </div>
            <p class="mt-3 text-3xl font-bold {{ $requiresSekretariatAction['semakan_serahan'] ? 'text-indigo-900' : 'text-slate-900' }}">{{ $stats['semakan_serahan'] }}</p>
            <p class="mt-2 text-sm {{ $requiresSekretariatAction['semakan_serahan'] ? 'text-indigo-700' : 'text-slate-500' }}">Peserta telah menghantar dokumen serahan milestone — perlu semakan sekretariat.</p>
            <p class="mt-3 text-xs font-semibold uppercase tracking-[0.16em] {{ $requiresSekretariatAction['semakan_serahan'] ? 'text-indigo-700' : 'text-slate-400' }}">{{ $requiresSekretariatAction['semakan_serahan'] ? 'Klik untuk tindakan' : 'Tiada tindakan' }}</p>
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-5">
        <div class="xl:col-span-2 flex flex-col rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm xl:h-[32rem]">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Taburan Status</p>
            <h3 class="mt-1 text-lg font-bold text-slate-900">Kerja Semasa</h3>
            <div id="donut-chart-view-sek" class="mt-6 flex flex-1 min-h-0 flex-col">
                <div class="flex flex-1 min-h-0 items-center justify-center">
                    <div class="relative h-52 w-52">
                        <canvas id="chart-donut-sek"></canvas>
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-3xl font-bold text-slate-900">{{ $stats['baru'] + $stats['diproses'] }}</span>
                            <span class="text-xs text-slate-500 mt-1">Kes Aktif</span>
                        </div>
                    </div>
                </div>
                <div id="donut-legend-sek" class="mt-5 space-y-2"></div>
            </div>
            <div id="donut-detail-view-sek" class="mt-6 hidden flex-1 min-h-0 overflow-y-auto rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                <div id="donut-detail-table-sek"></div>
            </div>
        </div>

        <div class="xl:col-span-3 flex flex-col rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm xl:h-[32rem]">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Taburan Permohonan</p>
            <h3 class="mt-1 text-lg font-bold text-slate-900">Permohonan Mengikut Jenis Agensi</h3>
            <div id="agency-chart-view-sek" class="mt-6 flex-1 min-h-0">
                <canvas id="chart-agency-sek"></canvas>
            </div>
            <div id="agency-detail-view-sek" class="mt-6 hidden flex-1 min-h-0 overflow-y-auto rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                <div id="agency-detail-table-sek"></div>
            </div>
        </div>
    </div>

    <div class="flex flex-col rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm xl:h-[28rem]">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Aliran Kerja</p>
        <h3 class="mt-1 text-lg font-bold text-slate-900">Status Operasi Sekretariat</h3>
        <div id="pipeline-chart-view-sek" class="mt-6 flex-1 min-h-0">
            <canvas id="chart-pipeline-sek"></canvas>
        </div>
        <div id="pipeline-detail-view-sek" class="mt-6 hidden flex-1 min-h-0 overflow-y-auto rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
            <div id="pipeline-detail-table-sek"></div>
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
    const donutDetails = @json($donutDetails);
    const agencyDetails = @json($agencyDetails);
    const pipelineDetails = @json($pipelineDetails);
    const statusGroups = [
        { label: 'Draf Peserta', color: '#94a3b8', statuses: ['Draf'] },
        { label: 'Permohonan Baru', color: '#0ea5e9', statuses: ['Baru'] },
        { label: 'Sedang Diproses', color: '#f59e0b', statuses: ['Sedang Diproses', 'Menunggu Pengesahan', 'Menunggu Kelulusan'] },
        { label: 'Dokumen Perjanjian', color: '#6366f1', statuses: ['Menunggu Dokumen Perjanjian', 'Menunggu Surat Tawaran MKN', 'Menunggu Surat Tawaran', 'Semakan Perjanjian', 'Selesai Perjanjian'] },
        { label: 'Fasa Serahan', color: '#14b8a6', statuses: ['Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Selesai Serahan Dokumen'] },
        { label: 'Perlu Pembetulan', color: '#f43f5e', statuses: ['Ditolak', 'Ditolak (Pembetulan)', 'Ditolak (Pembetulan Serahan 50%)', 'Ditolak (Pembetulan Serahan 100%)'] },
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

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    const detailViews = {
        donut: {
            chartViewId: 'donut-chart-view-sek',
            detailViewId: 'donut-detail-view-sek',
            tableContainerId: 'donut-detail-table-sek',
        },
        agency: {
            chartViewId: 'agency-chart-view-sek',
            detailViewId: 'agency-detail-view-sek',
            tableContainerId: 'agency-detail-table-sek',
        },
        pipeline: {
            chartViewId: 'pipeline-chart-view-sek',
            detailViewId: 'pipeline-detail-view-sek',
            tableContainerId: 'pipeline-detail-table-sek',
        },
    };

    function showChartView(key) {
        const config = detailViews[key];
        if (!config) {
            return;
        }

        const chartView = document.getElementById(config.chartViewId);
        const detailView = document.getElementById(config.detailViewId);
        const tableContainer = document.getElementById(config.tableContainerId);

        if (chartView) {
            chartView.classList.remove('hidden');
        }
        if (detailView) {
            detailView.classList.add('hidden');
        }
        if (tableContainer) {
            tableContainer.innerHTML = '';
        }
    }

    function renderDetailTable(key, title, rows) {
        const config = detailViews[key];
        if (!config) {
            return;
        }

        const chartView = document.getElementById(config.chartViewId);
        const detailView = document.getElementById(config.detailViewId);
        const tableContainer = document.getElementById(config.tableContainerId);

        if (!detailView || !tableContainer) {
            return;
        }

        const safeRows = Array.isArray(rows) ? rows : [];
        const tableRows = safeRows.map(function (row) {
            return '<tr class="border-t border-slate-200">'
                + '<td class="px-3 py-2 text-slate-700"><a href="/permohonan/' + encodeURIComponent(row.id) + '" class="font-semibold text-blue-700 hover:underline">#' + escapeHtml(row.id) + '</a></td>'
                + '<td class="px-3 py-2 text-slate-700">' + escapeHtml(row.tajuk_cadangan) + '</td>'
                + '<td class="px-3 py-2 text-slate-700">' + escapeHtml(row.nama_syarikat) + '</td>'
                + '<td class="px-3 py-2 text-slate-700">' + escapeHtml(row.status) + '</td>'
                + '<td class="px-3 py-2 text-slate-500">' + escapeHtml(row.updated_at) + '</td>'
                + '</tr>';
        }).join('');

        const bodyContent = safeRows.length > 0
            ? '<div class="mt-3 overflow-x-auto"><table class="min-w-full text-xs"><thead><tr class="bg-slate-100 text-left text-slate-600"><th class="px-3 py-2 font-semibold">ID</th><th class="px-3 py-2 font-semibold">Tajuk Cadangan</th><th class="px-3 py-2 font-semibold">Syarikat</th><th class="px-3 py-2 font-semibold">Status</th><th class="px-3 py-2 font-semibold">Kemaskini</th></tr></thead><tbody>' + tableRows + '</tbody></table></div>'
            : '<p class="mt-3 text-sm text-slate-500">Tiada rekod ditemui bagi kategori ini.</p>';

        tableContainer.innerHTML = '<div class="flex items-center justify-between gap-3"><button type="button" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-300 text-base font-semibold text-slate-700 hover:bg-slate-100" data-role="back-to-chart" aria-label="Kembali ke carta">&#8592;</button><p class="text-sm font-semibold text-slate-900">Perincian: ' + escapeHtml(title) + ' <span class="text-slate-500">(' + safeRows.length + ')</span></p></div>' + bodyContent;

        if (chartView) {
            chartView.classList.add('hidden');
        }
        detailView.classList.remove('hidden');

        const backButton = tableContainer.querySelector('[data-role="back-to-chart"]');
        if (backButton) {
            backButton.addEventListener('click', function () {
                showChartView(key);
            });
        }
    }

    const donutChart = new Chart(document.getElementById('chart-donut-sek'), {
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
            onClick: function (_event, elements, chart) {
                if (!elements.length) {
                    return;
                }

                const label = chart.data.labels[elements[0].index];
                renderDetailTable('donut', label, donutDetails[label] || []);
            },
        },
    });

    const legendEl = document.getElementById('donut-legend-sek');
    donutData.forEach(function (item) {
        const row = document.createElement('div');
        row.className = 'flex cursor-pointer items-center justify-between rounded-lg px-2 py-1 text-sm hover:bg-slate-50';
        row.innerHTML = '<span class="flex items-center gap-2"><span style="background:' + item.color + '" class="inline-block h-2.5 w-2.5 rounded-full shrink-0"></span><span class="text-slate-600">' + item.label + '</span></span><span class="font-semibold text-slate-900">' + item.value + '</span>';
        row.addEventListener('click', function () {
            renderDetailTable('donut', item.label, donutDetails[item.label] || []);
        });
        legendEl.appendChild(row);
    });

    const agencyChart = new Chart(document.getElementById('chart-agency-sek'), {
        type: 'bar',
        data: {
            labels: @json($agencyLabels),
            datasets: [{
                label: 'Permohonan',
                data: @json($agencyData),
                backgroundColor: ['#0ea5e9', '#22d3ee', '#14b8a6', '#6366f1', '#f59e0b', '#f43f5e'],
                borderRadius: 10,
                borderSkipped: false,
                barThickness: 22,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (ctx) {
                            return ' ' + ctx.parsed.x + ' permohonan';
                        },
                    },
                },
            },
            scales: {
                x: { beginAtZero: true, ticks: { precision: 0, font: { size: 11 } }, grid: { color: 'rgba(148,163,184,0.15)' }, border: { display: false } },
                y: { grid: { display: false }, border: { display: false }, ticks: { font: { size: 11, weight: '500' } } },
            },
            onClick: function (_event, elements, chart) {
                if (!elements.length) {
                    return;
                }

                const label = chart.data.labels[elements[0].index];
                renderDetailTable('agency', label, agencyDetails[label] || []);
            },
        },
    });

    const pipelineChart = new Chart(document.getElementById('chart-pipeline-sek'), {
        type: 'bar',
        data: {
            labels: @json(array_keys($pipeline)),
            datasets: [{
                label: 'Permohonan',
                data: @json(array_values($pipeline)),
                backgroundColor: ['#94a3b8', '#0ea5e9', '#f59e0b', '#6366f1', '#14b8a6', '#f43f5e'],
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
            onClick: function (_event, elements, chart) {
                if (!elements.length) {
                    return;
                }

                const label = chart.data.labels[elements[0].index];
                renderDetailTable('pipeline', label, pipelineDetails[label] || []);
            },
        },
    });

    void donutChart;
    void agencyChart;
    void pipelineChart;
});
</script>
@endsection
