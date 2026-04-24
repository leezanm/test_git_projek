@extends('layouts.app')

@section('title', 'Dashboard Ketua PMO - SP3-POC PQC')
@section('page_title', 'Dashboard Ketua PMO')

@section('extra_css')
    @include('dashboard.partials.styles')
@endsection

@section('content')
@php
    $requiresKetuaAction = [
        'permohonan_kelulusan' => $stats['permohonan_kelulusan'] > 0,
        'perjanjian_kelulusan' => $stats['perjanjian_kelulusan'] > 0,
        'serahan_kelulusan' => $stats['serahan_kelulusan'] > 0,
    ];
@endphp
<div class="dashboard-shell space-y-8">
    <div class="dashboard-hero rounded-[28px] border border-rose-500/20 bg-gradient-to-r from-rose-700 to-fuchsia-800 p-8 text-white shadow-lg">
        <div class="flex flex-col gap-6 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-rose-100/80">Kelulusan Peringkat PMO</p>
                <h1 class="mt-3 text-3xl font-bold lg:text-4xl">Dashboard Ketua PMO</h1>
                <p class="mt-3 max-w-3xl text-sm leading-7 text-rose-100">Pengesahan keputusan semakan, pemantauan kes menunggu surat tawaran, dan gambaran ringkas outcome perjanjian.</p>
            </div>
            <a href="{{ route('permohonan.index', ['status_group' => 'ketua_pmo_pengesahan']) }}" class="dashboard-hero-action text-rose-900 hover:bg-rose-50">
                Buka Kes Untuk Pengesahan
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

        <div class="rounded-[24px] border-2 p-5 shadow-sm transition {{ $requiresKetuaAction['permohonan_kelulusan'] ? 'border-rose-300 bg-rose-50' : 'border-slate-200 bg-white' }}">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] {{ $requiresKetuaAction['permohonan_kelulusan'] ? 'text-rose-700' : 'text-slate-500' }}">Kelulusan Fasa Permohonan</p>
            <p class="mt-3 text-3xl font-bold {{ $requiresKetuaAction['permohonan_kelulusan'] ? 'text-rose-900' : 'text-slate-900' }}">{{ $stats['permohonan_kelulusan'] }}</p>
            <p class="mt-2 text-sm {{ $requiresKetuaAction['permohonan_kelulusan'] ? 'text-rose-700' : 'text-slate-500' }}">Permohonan peserta telah disemak oleh Sekretariat dan sedang menunggu keputusan anda.</p>
            <p class="mt-3 text-xs font-semibold uppercase tracking-[0.16em] {{ $requiresKetuaAction['permohonan_kelulusan'] ? 'text-rose-700' : 'text-slate-400' }}">{{ $requiresKetuaAction['permohonan_kelulusan'] ? 'Klik untuk semak' : 'Tiada tindakan' }}</p>
            @if ($requiresKetuaAction['permohonan_kelulusan'])
                <a href="{{ route('permohonan.index', ['status_group' => 'permohonan_pengesahan']) }}" class="mt-4 inline-flex items-center justify-center rounded-xl bg-rose-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-rose-800">
                    Buka Kes Permohonan
                </a>
            @endif
        </div>

        <div class="rounded-[24px] border-2 p-5 shadow-sm transition {{ $requiresKetuaAction['perjanjian_kelulusan'] ? 'border-fuchsia-300 bg-fuchsia-50' : 'border-slate-200 bg-white' }}">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] {{ $requiresKetuaAction['perjanjian_kelulusan'] ? 'text-fuchsia-700' : 'text-slate-500' }}">Kelulusan Fasa Perjanjian</p>
            <p class="mt-3 text-3xl font-bold {{ $requiresKetuaAction['perjanjian_kelulusan'] ? 'text-fuchsia-900' : 'text-slate-900' }}">{{ $stats['perjanjian_kelulusan'] }}</p>
            <p class="mt-2 text-sm {{ $requiresKetuaAction['perjanjian_kelulusan'] ? 'text-fuchsia-700' : 'text-slate-500' }}">Dokumen perjanjian peserta telah disahkan oleh Sekretariat dan menunggu kelulusan anda.</p>
            <p class="mt-3 text-xs font-semibold uppercase tracking-[0.16em] {{ $requiresKetuaAction['perjanjian_kelulusan'] ? 'text-fuchsia-700' : 'text-slate-400' }}">{{ $requiresKetuaAction['perjanjian_kelulusan'] ? 'Klik untuk semak' : 'Tiada tindakan' }}</p>
            @if ($requiresKetuaAction['perjanjian_kelulusan'])
                <a href="{{ route('permohonan.index', ['status_group' => 'ketua_pmo_pengesahan']) }}" class="mt-4 inline-flex items-center justify-center rounded-xl bg-fuchsia-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-fuchsia-800">
                    Buka Kes Perjanjian
                </a>
            @endif
        </div>

        <div class="rounded-[24px] border-2 p-5 shadow-sm transition {{ $requiresKetuaAction['serahan_kelulusan'] ? 'border-amber-300 bg-amber-50' : 'border-slate-200 bg-white' }}">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] {{ $requiresKetuaAction['serahan_kelulusan'] ? 'text-amber-700' : 'text-slate-500' }}">Kelulusan Fasa Serahan</p>
            <p class="mt-3 text-3xl font-bold {{ $requiresKetuaAction['serahan_kelulusan'] ? 'text-amber-900' : 'text-slate-900' }}">{{ $stats['serahan_kelulusan'] }}</p>
            <p class="mt-2 text-sm {{ $requiresKetuaAction['serahan_kelulusan'] ? 'text-amber-700' : 'text-slate-500' }}">Dokumen serahan milestone yang telah disahkan oleh Sekretariat dan menunggu kelulusan anda.</p>
            <p class="mt-3 text-xs font-semibold uppercase tracking-[0.16em] {{ $requiresKetuaAction['serahan_kelulusan'] ? 'text-amber-700' : 'text-slate-400' }}">{{ $requiresKetuaAction['serahan_kelulusan'] ? 'Klik untuk semak' : 'Tiada tindakan' }}</p>
            @if ($requiresKetuaAction['serahan_kelulusan'] && isset($pendingSerahanApprovals) && $pendingSerahanApprovals->isNotEmpty())
                @php
                    $firstPendingSerahan = $pendingSerahanApprovals->first();
                    $pendingSerahanMilestone = $firstPendingSerahan->status === 'Semakan Serahan 100%' ? 100 : 50;
                @endphp
                <a href="{{ route('serahan.index', [$firstPendingSerahan->id, 'milestone' => $pendingSerahanMilestone]) }}" class="mt-4 inline-flex items-center justify-center rounded-xl bg-amber-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-amber-700">
                    Buka Kes Serahan
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-5">
        <div class="xl:col-span-2 flex flex-col rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm xl:h-[32rem]">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Taburan Status</p>
            <h3 class="mt-1 text-lg font-bold text-slate-900">Tindakan PMO</h3>
            <div id="donut-chart-view-kpmo" class="mt-6 flex flex-1 min-h-0 flex-col">
                <div class="flex flex-1 min-h-0 items-center justify-center">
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
            <div id="donut-detail-view-kpmo" class="mt-6 hidden flex-1 min-h-0 overflow-y-auto rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                <div id="donut-detail-table-kpmo"></div>
            </div>
        </div>

        <div class="xl:col-span-3 flex flex-col rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm xl:h-[32rem]">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Taburan Permohonan</p>
            <h3 class="mt-1 text-lg font-bold text-slate-900">Permohonan Mengikut Jenis Agensi</h3>
            <div id="agency-chart-view-kpmo" class="mt-6 flex-1 min-h-0">
                <canvas id="chart-agency-kpmo"></canvas>
            </div>
            <div id="agency-detail-view-kpmo" class="mt-6 hidden flex-1 min-h-0 overflow-y-auto rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                <div id="agency-detail-table-kpmo"></div>
            </div>
        </div>
    </div>

    <div class="rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Aliran Kerja</p>
        <h3 class="mt-1 text-lg font-bold text-slate-900">Tahap Keputusan dan Kemajuan</h3>
        <div id="pipeline-chart-view-kpmo" class="mt-6 h-56">
            <canvas id="chart-pipeline-kpmo"></canvas>
        </div>
        <div id="pipeline-detail-view-kpmo" class="mt-6 hidden h-56 overflow-y-auto rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
            <div id="pipeline-detail-table-kpmo"></div>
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
            chartViewId: 'donut-chart-view-kpmo',
            detailViewId: 'donut-detail-view-kpmo',
            tableContainerId: 'donut-detail-table-kpmo',
        },
        agency: {
            chartViewId: 'agency-chart-view-kpmo',
            detailViewId: 'agency-detail-view-kpmo',
            tableContainerId: 'agency-detail-table-kpmo',
        },
        pipeline: {
            chartViewId: 'pipeline-chart-view-kpmo',
            detailViewId: 'pipeline-detail-view-kpmo',
            tableContainerId: 'pipeline-detail-table-kpmo',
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
            return '<tr class="dashboard-inline-row">'
                + '<td class="px-3 py-2 dashboard-inline-cell"><a href="/permohonan/' + encodeURIComponent(row.id) + '" class="dashboard-inline-link">#' + escapeHtml(row.id) + '</a></td>'
                + '<td class="px-3 py-2 dashboard-inline-cell">' + escapeHtml(row.tajuk_cadangan) + '</td>'
                + '<td class="px-3 py-2 dashboard-inline-cell">' + escapeHtml(row.nama_syarikat) + '</td>'
                + '<td class="px-3 py-2 dashboard-inline-cell">' + escapeHtml(row.status) + '</td>'
                + '<td class="px-3 py-2 dashboard-inline-cell-muted">' + escapeHtml(row.updated_at) + '</td>'
                + '</tr>';
        }).join('');

        const bodyContent = safeRows.length > 0
            ? '<div class="mt-3 overflow-x-auto"><table class="dashboard-inline-table min-w-full text-xs"><thead><tr class="dashboard-inline-header text-left"><th class="px-3 py-2 font-semibold">ID</th><th class="px-3 py-2 font-semibold">Tajuk Cadangan</th><th class="px-3 py-2 font-semibold">Syarikat</th><th class="px-3 py-2 font-semibold">Status</th><th class="px-3 py-2 font-semibold">Kemaskini</th></tr></thead><tbody>' + tableRows + '</tbody></table></div>'
            : '<p class="dashboard-inline-empty">Tiada rekod ditemui bagi kategori ini.</p>';

        tableContainer.innerHTML = '<div class="flex items-center justify-between gap-3"><button type="button" class="dashboard-back-button inline-flex h-8 w-8 items-center justify-center rounded-full border text-base font-semibold" data-role="back-to-chart" aria-label="Kembali ke carta">&#8592;</button><p class="text-sm font-semibold text-slate-900">Perincian: ' + escapeHtml(title) + ' <span class="text-slate-500">(' + safeRows.length + ')</span></p></div>' + bodyContent;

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

    const donutChart = new Chart(document.getElementById('chart-donut-kpmo'), {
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

    const legendEl = document.getElementById('donut-legend-kpmo');
    donutData.forEach(function (item) {
        const row = document.createElement('div');
        row.className = 'dashboard-legend-row flex cursor-pointer items-center justify-between rounded-lg px-2 py-1 text-sm';
        row.setAttribute('data-detail-label', item.label);
        row.innerHTML = '<span class="flex items-center gap-2"><span style="background:' + item.color + '" class="inline-block h-2.5 w-2.5 rounded-full shrink-0"></span><span class="dashboard-legend-label">' + item.label + '</span></span><span class="dashboard-legend-value font-semibold">' + item.value + '</span>';
        row.addEventListener('click', function () {
            renderDetailTable('donut', item.label, donutDetails[item.label] || []);
        });
        legendEl.appendChild(row);
    });

    const agencyChart = new Chart(document.getElementById('chart-agency-kpmo'), {
        type: 'bar',
        data: {
            labels: @json($agencyLabels),
            datasets: [{
                label: 'Permohonan',
                data: @json($agencyData),
                backgroundColor: ['#e11d48', '#d946ef', '#a855f7', '#fb923c', '#10b981', '#6366f1'],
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
                            return ' ' + ctx.parsed.y + ' permohonan';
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

    const pipelineChart = new Chart(document.getElementById('chart-pipeline-kpmo'), {
        type: 'bar',
        data: {
            labels: @json(array_keys($pipeline)),
            datasets: [{
                label: 'Permohonan',
                data: @json(array_values($pipeline)),
                backgroundColor: ['#94a3b8', '#e11d48', '#d946ef', '#a855f7', '#fb923c', '#10b981'],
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
