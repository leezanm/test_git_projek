@extends('layouts.app')

@section('title', 'Dashboard Admin - SP3-POC PQC')
@section('page_title', 'Dashboard Admin')

@section('extra_css')
    @include('dashboard.partials.styles')
@endsection

@section('content')
@php
    $perjanjianViewableStatuses = [
        'Menunggu Dokumen Perjanjian',
        'Menunggu Surat Tawaran',
        'Menunggu Surat Tawaran MKN',
        'Semakan Perjanjian',
        'Ditolak (Pembetulan)',
        'Selesai Perjanjian',
        'Menunggu Dokumen Serahan 50%',
        'Semakan Serahan 50%',
        'Ditolak (Pembetulan Serahan 50%)',
        'Menunggu Dokumen Serahan 100%',
        'Semakan Serahan 100%',
        'Ditolak (Pembetulan Serahan 100%)',
        'Selesai Serahan Dokumen',
    ];
    $serahanViewableStatuses = [
        'Diluluskan',
        'Menunggu Dokumen Perjanjian',
        'Semakan Perjanjian',
        'Ditolak (Pembetulan)',
        'Selesai Perjanjian',
        'Menunggu Dokumen Serahan 50%',
        'Semakan Serahan 50%',
        'Ditolak (Pembetulan Serahan 50%)',
        'Menunggu Dokumen Serahan 100%',
        'Semakan Serahan 100%',
        'Ditolak (Pembetulan Serahan 100%)',
        'Selesai Serahan Dokumen',
    ];
@endphp

<div class="dashboard-shell space-y-8">
    <div class="dashboard-hero rounded-[28px] border border-slate-500/20 bg-gradient-to-r from-slate-700 to-slate-900 p-8 text-white shadow-lg">
        <div class="flex flex-col gap-6 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-300/80">Pentadbiran Sistem</p>
                <h1 class="mt-3 text-3xl font-bold lg:text-4xl">Panel Pentadbir Sistem</h1>
                <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-200">Pantau pengagihan pengguna, keadaan permohonan, dan rekod terkini dari satu dashboard pentadbiran yang lebih tersusun.</p>
            </div>
            <div class="rounded-[24px] border border-white/10 bg-white/10 px-5 py-4 backdrop-blur-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-300">Tarikh</p>
                <p class="mt-2 text-2xl font-bold">{{ now()->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">
        <button type="button" id="toggle-user-table-admin" class="dashboard-stat-card rounded-[24px] border border-slate-200 bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-600">Jumlah Pengguna</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ array_sum($userCounts->toArray()) }}</p>
            <p class="mt-2 text-sm text-slate-500">Semua akaun aktif merentas peranan sistem.</p>
        </button>
        <div class="dashboard-stat-card rounded-[24px] border border-indigo-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-700">Admin</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $userCounts['admin'] ?? 0 }}</p>
            <p class="mt-2 text-sm text-slate-500">Pentadbir sistem dengan capaian penuh.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-blue-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-700">Sekretariat</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $userCounts['sekretariat'] ?? 0 }}</p>
            <p class="mt-2 text-sm text-slate-500">Akaun operasi semakan dan pengurusan permohonan.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-rose-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-700">Ketua PMO</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $userCounts['ketua_pmo'] ?? 0 }}</p>
            <p class="mt-2 text-sm text-slate-500">Akaun pengesahan dan pemantauan kelulusan.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-emerald-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700">Pengarah</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $userCounts['pengarah'] ?? 0 }}</p>
            <p class="mt-2 text-sm text-slate-500">Pemerhatian strategik dan outcome program.</p>
        </div>
    </div>

    <div id="admin-user-table-panel" class="hidden overflow-hidden rounded-[26px] border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Akaun Sistem</p>
                <h3 class="mt-1 text-xl font-bold text-slate-900">Semua Pengguna</h3>
            </div>
            <button type="button" id="close-user-table-admin" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-300 text-base font-semibold text-slate-700 transition hover:bg-slate-100" aria-label="Tutup jadual pengguna">
                &#8592;
            </button>
        </div>
        <div class="dashboard-record-table-wrap">
            <table class="dashboard-record-table text-sm">
                <thead class="dashboard-table-head bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold">Nama</th>
                        <th class="px-6 py-3 text-left font-semibold">Emel</th>
                        <th class="px-6 py-3 text-left font-semibold">Peranan</th>
                        <th class="px-6 py-3 text-left font-semibold">Syarikat</th>
                        <th class="px-6 py-3 text-left font-semibold">Tarikh</th>
                        <th class="px-6 py-3 text-left font-semibold">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($dashboardUsers as $user)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="dashboard-record-title">{{ $user->name }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="dashboard-record-title">{{ $user->email }}</div>
                            </td>
                            <td class="px-6 py-4"><span class="dashboard-record-chip">{{ $user->role_label }}</span></td>
                            <td class="px-6 py-4">
                                <div class="dashboard-record-title">{{ $user->company_name ?: '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="dashboard-record-title">{{ $user->created_at?->format('d/m/Y') }}</div>
                                <div class="dashboard-record-meta">{{ $user->created_at?->diffForHumans() }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($user->role === 'participant')
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Padam akaun peserta ini? Tindakan ini tidak boleh dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="redirect_to" value="{{ route('admin.dashboard') }}">
                                        <button type="submit" class="dashboard-record-button bg-rose-100 text-rose-700 hover:bg-rose-200">Padam Peserta</button>
                                    </form>
                                @else
                                    <span class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Tiada</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="border-t border-slate-200 pt-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="dashboard-stat-card rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-600">Jumlah Permohonan</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $permohonanCounts['total'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Semua rekod permohonan yang direkodkan dalam sistem.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-amber-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-700">Dalam Semakan</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $permohonanCounts['dalam_semakan'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Permohonan yang aktif dalam mana-mana peringkat semakan.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-emerald-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700">Lulus</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $permohonanCounts['lulus'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Permohonan yang telah berjaya ke peringkat akhir atau selesai.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-rose-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-700">Gagal</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $permohonanCounts['gagal'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Kes yang ditolak atau dipulangkan untuk pembetulan.</p>
        </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-5">
        <div class="xl:col-span-2 flex flex-col rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm xl:h-[32rem]">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Taburan Pengguna</p>
            <h3 class="mt-1 text-lg font-bold text-slate-900">Akaun Mengikut Peranan</h3>
            <div id="donut-chart-view-admin" class="mt-6 flex flex-1 min-h-0 flex-col">
                <div class="flex flex-1 min-h-0 items-center justify-center">
                    <div class="relative h-52 w-52">
                        <canvas id="chart-donut-admin"></canvas>
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-3xl font-bold text-slate-900">{{ array_sum($userCounts->toArray()) }}</span>
                            <span class="text-xs text-slate-500 mt-1">Jumlah Akaun</span>
                        </div>
                    </div>
                </div>
                <div id="donut-legend-admin" class="mt-5 space-y-2"></div>
            </div>
            <div id="donut-detail-view-admin" class="mt-6 hidden flex-1 min-h-0 overflow-y-auto rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                <div id="donut-detail-table-admin"></div>
            </div>
        </div>

        <div class="xl:col-span-3 flex flex-col rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm xl:h-[32rem]">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Taburan Permohonan</p>
            <h3 class="mt-1 text-lg font-bold text-slate-900">Permohonan Mengikut Jenis Agensi</h3>
            <div id="agency-chart-view-admin" class="mt-6 flex-1 min-h-0">
                <canvas id="chart-agency-admin"></canvas>
            </div>
            <div id="agency-detail-view-admin" class="mt-6 hidden flex-1 min-h-0 overflow-y-auto rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                <div id="agency-detail-table-admin"></div>
            </div>
        </div>
    </div>

    <div class="flex flex-col rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm xl:h-[28rem]">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Aliran Proses</p>
        <h3 class="mt-1 text-lg font-bold text-slate-900">Permohonan Mengikut Fasa</h3>
        <div id="pipeline-chart-view-admin" class="mt-6 flex-1 min-h-0">
            <canvas id="chart-pipeline-admin"></canvas>
        </div>
        <div id="pipeline-detail-view-admin" class="mt-6 hidden flex-1 min-h-0 overflow-y-auto rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
            <div id="pipeline-detail-table-admin"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="dashboard-surface-card overflow-hidden rounded-[26px] border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Akaun Sistem</p>
                    <h3 class="mt-1 text-xl font-bold text-slate-900">Akaun Terbaru</h3>
                </div>
                <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-slate-700 hover:text-slate-900">Urus Akaun</a>
            </div>
            <div class="dashboard-record-table-wrap">
                <table class="dashboard-record-table text-sm">
                    <thead class="dashboard-table-head bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold">Nama</th>
                            <th class="px-6 py-3 text-left font-semibold">Peranan</th>
                            <th class="px-6 py-3 text-left font-semibold">Tarikh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($latestUsers as $user)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="dashboard-record-title">{{ $user->name }}</div>
                                </td>
                                <td class="px-6 py-4"><span class="dashboard-record-chip">{{ $user->role_label }}</span></td>
                                <td class="px-6 py-4">
                                    <div class="dashboard-record-title">{{ $user->created_at?->format('d/m/Y') }}</div>
                                    <div class="dashboard-record-meta">{{ $user->created_at?->diffForHumans() }}</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="dashboard-surface-card overflow-hidden rounded-[26px] border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Permohonan</p>
                <h3 class="mt-1 text-xl font-bold text-slate-900">Permohonan Terbaru</h3>
            </div>
            <div class="dashboard-record-table-wrap">
                <table class="dashboard-record-table text-sm">
                    <thead class="dashboard-table-head bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold">Syarikat</th>
                            <th class="px-6 py-3 text-left font-semibold">Status</th>
                            <th class="px-6 py-3 text-left font-semibold">Tarikh</th>
                            <th class="px-6 py-3 text-left font-semibold">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($latestPermohonan as $item)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="dashboard-record-title">{{ $item->nama_syarikat }}</div>
                                    <div class="dashboard-record-meta">{{ $item->tajuk_cadangan }}</div>
                                </td>
                                <td class="px-6 py-4"><span class="dashboard-record-chip">{{ in_array($item->status, ['Menunggu Surat Tawaran', 'Menunggu Surat Tawaran MKN'], true) ? 'Menunggu Surat Tawaran' : $item->status }}</span></td>
                                <td class="px-6 py-4">
                                    <div class="dashboard-record-title">{{ $item->created_at?->format('d/m/Y') }}</div>
                                    <div class="dashboard-record-meta">{{ $item->created_at?->diffForHumans() }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('permohonan.show', $item->id) }}" class="dashboard-record-button bg-slate-100 text-slate-700 hover:bg-slate-200">Butiran</a>

                                        @php
                                            $moduleActions = [
                                                ['label' => 'Permohonan', 'url' => route('permohonan.show', $item->id)],
                                            ];

                                            if (in_array($item->status, $perjanjianViewableStatuses, true)) {
                                                $moduleActions[] = ['label' => 'Perjanjian', 'url' => route('perjanjian.index', $item->id)];
                                            }

                                            if (in_array($item->status, $serahanViewableStatuses, true)) {
                                                $moduleActions[] = ['label' => 'Serahan', 'url' => route('serahan.index', $item->id)];
                                            }
                                        @endphp

                                        <details class="dashboard-module-menu">
                                            <summary class="dashboard-module-summary">
                                                Modul
                                                <span class="dashboard-module-count">{{ count($moduleActions) }}</span>
                                            </summary>
                                            <div class="dashboard-module-list">
                                                @foreach($moduleActions as $moduleAction)
                                                    <a href="{{ $moduleAction['url'] }}" class="dashboard-module-link">
                                                        {{ $moduleAction['label'] }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        </details>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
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

    const roleCounts = @json($userCounts);
    const donutDetails = @json($donutDetails);
    const agencyDetails = @json($agencyDetails);
    const pipelineDetails = @json($pipelineDetails);
    const roleMap = [
        { key: 'admin', label: 'Admin', color: '#334155' },
        { key: 'sekretariat', label: 'Sekretariat', color: '#2563eb' },
        { key: 'ketua_pmo', label: 'Ketua PMO', color: '#e11d48' },
        { key: 'pengarah', label: 'Pengarah', color: '#059669' },
        { key: 'panel_penilai', label: 'Panel Penilai', color: '#f59e0b' },
        { key: 'participant', label: 'Peserta', color: '#7c3aed' },
    ];

    const donutData = roleMap
        .map(function (item) {
            return {
                label: item.label,
                value: roleCounts[item.key] || 0,
                color: item.color,
            };
        })
        .filter(function (item) {
            return item.value > 0;
        });

    const toggleUserTableButton = document.getElementById('toggle-user-table-admin');
    const closeUserTableButton = document.getElementById('close-user-table-admin');
    const userTablePanel = document.getElementById('admin-user-table-panel');

    function showUserTablePanel() {
        if (!userTablePanel) {
            return;
        }

        userTablePanel.classList.remove('hidden');
        userTablePanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function hideUserTablePanel() {
        if (!userTablePanel) {
            return;
        }

        userTablePanel.classList.add('hidden');
    }

    if (toggleUserTableButton) {
        toggleUserTableButton.addEventListener('click', function () {
            if (!userTablePanel || userTablePanel.classList.contains('hidden')) {
                showUserTablePanel();
                return;
            }

            hideUserTablePanel();
        });
    }

    if (closeUserTableButton) {
        closeUserTableButton.addEventListener('click', hideUserTablePanel);
    }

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
            chartViewId: 'donut-chart-view-admin',
            detailViewId: 'donut-detail-view-admin',
            tableContainerId: 'donut-detail-table-admin',
        },
        agency: {
            chartViewId: 'agency-chart-view-admin',
            detailViewId: 'agency-detail-view-admin',
            tableContainerId: 'agency-detail-table-admin',
        },
        pipeline: {
            chartViewId: 'pipeline-chart-view-admin',
            detailViewId: 'pipeline-detail-view-admin',
            tableContainerId: 'pipeline-detail-table-admin',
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

    function renderUserRows(rows) {
        return rows.map(function (row) {
            return '<tr class="border-t border-slate-200">'
                + '<td class="px-3 py-2 text-slate-700">#' + escapeHtml(row.id) + '</td>'
                + '<td class="px-3 py-2 text-slate-700">' + escapeHtml(row.name) + '</td>'
                + '<td class="px-3 py-2 text-slate-700">' + escapeHtml(row.email) + '</td>'
                + '<td class="px-3 py-2 text-slate-700">' + escapeHtml(row.role_label) + '</td>'
                + '<td class="px-3 py-2 text-slate-500">' + escapeHtml(row.created_at) + '</td>'
                + '</tr>';
        }).join('');
    }

    function renderPermohonanRows(rows) {
        return rows.map(function (row) {
            return '<tr class="border-t border-slate-200">'
                + '<td class="px-3 py-2 text-slate-700"><a href="/permohonan/' + encodeURIComponent(row.id) + '" class="font-semibold text-blue-700 hover:underline">#' + escapeHtml(row.id) + '</a></td>'
                + '<td class="px-3 py-2 text-slate-700">' + escapeHtml(row.tajuk_cadangan) + '</td>'
                + '<td class="px-3 py-2 text-slate-700">' + escapeHtml(row.nama_syarikat) + '</td>'
                + '<td class="px-3 py-2 text-slate-700">' + escapeHtml(row.status) + '</td>'
                + '<td class="px-3 py-2 text-slate-500">' + escapeHtml(row.updated_at) + '</td>'
                + '</tr>';
        }).join('');
    }

    function renderDetailTable(key, title, rows, tableType) {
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
        const userTable = '<div class="mt-3 overflow-x-auto"><table class="min-w-full text-xs"><thead><tr class="bg-slate-100 text-left text-slate-600"><th class="px-3 py-2 font-semibold">ID</th><th class="px-3 py-2 font-semibold">Nama</th><th class="px-3 py-2 font-semibold">Emel</th><th class="px-3 py-2 font-semibold">Peranan</th><th class="px-3 py-2 font-semibold">Dicipta</th></tr></thead><tbody>' + renderUserRows(safeRows) + '</tbody></table></div>';
        const permohonanTable = '<div class="mt-3 overflow-x-auto"><table class="min-w-full text-xs"><thead><tr class="bg-slate-100 text-left text-slate-600"><th class="px-3 py-2 font-semibold">ID</th><th class="px-3 py-2 font-semibold">Tajuk Cadangan</th><th class="px-3 py-2 font-semibold">Syarikat</th><th class="px-3 py-2 font-semibold">Status</th><th class="px-3 py-2 font-semibold">Kemaskini</th></tr></thead><tbody>' + renderPermohonanRows(safeRows) + '</tbody></table></div>';
        const bodyContent = safeRows.length > 0
            ? (tableType === 'users' ? userTable : permohonanTable)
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

    const donutChart = new Chart(document.getElementById('chart-donut-admin'), {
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
                            return ' ' + ctx.label + ': ' + ctx.parsed + ' akaun';
                        },
                    },
                },
            },
            onClick: function (_event, elements, chart) {
                if (!elements.length) {
                    return;
                }

                const label = chart.data.labels[elements[0].index];
                renderDetailTable('donut', label, donutDetails[label] || [], 'users');
            },
        },
    });

    const legendEl = document.getElementById('donut-legend-admin');
    donutData.forEach(function (item) {
        const row = document.createElement('div');
        row.className = 'flex cursor-pointer items-center justify-between rounded-lg px-2 py-1 text-sm hover:bg-slate-50';
        row.innerHTML = '<span class="flex items-center gap-2"><span style="background:' + item.color + '" class="inline-block h-2.5 w-2.5 rounded-full shrink-0"></span><span class="text-slate-600">' + item.label + '</span></span><span class="font-semibold text-slate-900">' + item.value + '</span>';
        row.addEventListener('click', function () {
            renderDetailTable('donut', item.label, donutDetails[item.label] || [], 'users');
        });
        legendEl.appendChild(row);
    });

    const agencyChart = new Chart(document.getElementById('chart-agency-admin'), {
        type: 'bar',
        data: {
            labels: @json($agencyLabels),
            datasets: [{
                label: 'Permohonan',
                data: @json($agencyData),
                backgroundColor: ['#2563eb', '#0ea5e9', '#14b8a6', '#6366f1', '#f59e0b', '#f43f5e'],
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
                renderDetailTable('agency', label, agencyDetails[label] || [], 'permohonan');
            },
        },
    });

    const pipelineChart = new Chart(document.getElementById('chart-pipeline-admin'), {
        type: 'bar',
        data: {
            labels: @json(array_keys($pipeline)),
            datasets: [{
                label: 'Permohonan',
                data: @json(array_values($pipeline)),
                backgroundColor: ['#f59e0b', '#10b981', '#f43f5e'],
                borderRadius: 10,
                borderSkipped: false,
                barThickness: 44,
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
                renderDetailTable('pipeline', label, pipelineDetails[label] || [], 'permohonan');
            },
        },
    });

    void donutChart;
    void agencyChart;
    void pipelineChart;
});
</script>
@endsection
