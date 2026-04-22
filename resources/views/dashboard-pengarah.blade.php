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
            <a href="{{ route('permohonan.index', ['status_group' => 'fasa_permohonan']) }}" class="dashboard-hero-action text-emerald-900 hover:bg-emerald-50">
                Buka Senarai Permohonan
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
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
        <div class="xl:col-span-2 flex flex-col rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm xl:h-[32rem]">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Taburan Status</p>
            <h3 class="mt-1 text-lg font-bold text-slate-900">Keadaan Permohonan</h3>
            <div id="donut-chart-view-pengarah" class="mt-6 flex flex-1 min-h-0 flex-col">
                <div class="flex flex-1 min-h-0 items-center justify-center">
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
            <div id="donut-detail-view-pengarah" class="mt-6 hidden flex-1 min-h-0 overflow-y-auto rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                <div id="donut-detail-table-pengarah"></div>
            </div>
        </div>

        {{-- Bar: Agency Distribution --}}
        <div class="xl:col-span-3 flex flex-col rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm xl:h-[32rem]">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Taburan Permohonan</p>
            <h3 class="mt-1 text-lg font-bold text-slate-900">Permohonan Mengikut Jenis Agensi</h3>
            <div id="agency-chart-view-pengarah" class="mt-6 flex-1 min-h-0">
                <canvas id="chart-agency"></canvas>
            </div>
            <div id="agency-detail-view-pengarah" class="mt-6 hidden flex-1 min-h-0 overflow-y-auto rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                <div id="agency-detail-table-pengarah"></div>
            </div>
        </div>

    </div>

    {{-- Pipeline Bar Chart --}}
    <div class="flex flex-col rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm xl:h-[28rem]">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Aliran Proses</p>
        <h3 class="mt-1 text-lg font-bold text-slate-900">Bilangan Permohonan Mengikut Fasa</h3>
        <div id="pipeline-chart-view-pengarah" class="mt-6 flex-1 min-h-0">
            <canvas id="chart-pipeline"></canvas>
        </div>
        <div id="pipeline-detail-view-pengarah" class="mt-6 hidden flex-1 min-h-0 overflow-y-auto rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
            <div id="pipeline-detail-table-pengarah"></div>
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
    const donutDetails = @json($donutDetails);
    const agencyDetails = @json($agencyDetails);
    const pipelineDetails = @json($pipelineDetails);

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
            chartViewId: 'donut-chart-view-pengarah',
            detailViewId: 'donut-detail-view-pengarah',
            tableContainerId: 'donut-detail-table-pengarah',
        },
        agency: {
            chartViewId: 'agency-chart-view-pengarah',
            detailViewId: 'agency-detail-view-pengarah',
            tableContainerId: 'agency-detail-table-pengarah',
        },
        pipeline: {
            chartViewId: 'pipeline-chart-view-pengarah',
            detailViewId: 'pipeline-detail-view-pengarah',
            tableContainerId: 'pipeline-detail-table-pengarah',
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

    const donutChart = new Chart(document.getElementById('chart-donut'), {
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
            onClick: function (_event, elements, chart) {
                if (!elements.length) {
                    return;
                }

                const label = chart.data.labels[elements[0].index];
                renderDetailTable('donut', label, donutDetails[label] || []);
            },
        },
    });

    // Donut legend
    const legendEl = document.getElementById('donut-legend');
    donutData.forEach(d => {
        const row = document.createElement('div');
        row.className = 'flex cursor-pointer items-center justify-between rounded-lg px-2 py-1 text-sm hover:bg-slate-50';
        row.innerHTML = `<span class="flex items-center gap-2"><span style="background:${d.color}" class="inline-block h-2.5 w-2.5 rounded-full shrink-0"></span><span class="text-slate-600">${d.label}</span></span><span class="font-semibold text-slate-900">${d.value}</span>`;
        row.addEventListener('click', function () {
            renderDetailTable('donut', d.label, donutDetails[d.label] || []);
        });
        legendEl.appendChild(row);
    });

    // ── Bar: Agency Distribution ────────────────────────────────────
    const agencyChart = new Chart(document.getElementById('chart-agency'), {
        type: 'bar',
        data: {
            labels: @json($agencyLabels),
            datasets: [{
                label: 'Permohonan',
                data: @json($agencyData),
                backgroundColor: ['#6366f1', '#14b8a6', '#8b5cf6', '#f59e0b', '#059669', '#f43f5e'],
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
                        label: ctx => ' ' + ctx.parsed.x + ' permohonan',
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

    // ── Bar: Pipeline ───────────────────────────────────────────────
    const pipelineLabels = @json(array_keys($pipeline));
    const pipelineData   = @json(array_values($pipeline));
    const pipelineColors = ['#6366f1', '#14b8a6', '#8b5cf6', '#f59e0b', '#059669'];

    const pipelineChart = new Chart(document.getElementById('chart-pipeline'), {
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
