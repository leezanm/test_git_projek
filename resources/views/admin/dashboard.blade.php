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

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 2xl:grid-cols-5">
        <div class="dashboard-stat-card rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-600">Jumlah Pengguna</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ array_sum($userCounts->toArray()) }}</p>
            <p class="mt-2 text-sm text-slate-500">Semua akaun aktif merentas peranan sistem.</p>
        </div>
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

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 2xl:grid-cols-5">
        <div class="dashboard-stat-card rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-600">Jumlah Permohonan</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $permohonanCounts['total'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Semua rekod permohonan yang direkodkan dalam sistem.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-700">Draf</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $permohonanCounts['draf'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Permohonan yang belum dihantar secara rasmi.</p>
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

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-5">
        <div class="xl:col-span-2 rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Taburan Pengguna</p>
            <h3 class="mt-1 text-lg font-bold text-slate-900">Akaun Mengikut Peranan</h3>
            <div class="mt-6 flex items-center justify-center">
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

        <div class="xl:col-span-3 rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Taburan Permohonan</p>
            <h3 class="mt-1 text-lg font-bold text-slate-900">Permohonan Mengikut Jenis Agensi</h3>
            <div class="mt-6 h-56">
                <canvas id="chart-agency-admin"></canvas>
            </div>
        </div>
    </div>

    <div class="rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Aliran Proses</p>
        <h3 class="mt-1 text-lg font-bold text-slate-900">Permohonan Mengikut Fasa</h3>
        <div class="mt-6 h-56">
            <canvas id="chart-pipeline-admin"></canvas>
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

    new Chart(document.getElementById('chart-donut-admin'), {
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
        },
    });

    const legendEl = document.getElementById('donut-legend-admin');
    donutData.forEach(function (item) {
        const row = document.createElement('div');
        row.className = 'flex items-center justify-between text-sm';
        row.innerHTML = '<span class="flex items-center gap-2"><span style="background:' + item.color + '" class="inline-block h-2.5 w-2.5 rounded-full shrink-0"></span><span class="text-slate-600">' + item.label + '</span></span><span class="font-semibold text-slate-900">' + item.value + '</span>';
        legendEl.appendChild(row);
    });

    new Chart(document.getElementById('chart-agency-admin'), {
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
        },
    });

    new Chart(document.getElementById('chart-pipeline-admin'), {
        type: 'bar',
        data: {
            labels: @json(array_keys($pipeline)),
            datasets: [{
                label: 'Permohonan',
                data: @json(array_values($pipeline)),
                backgroundColor: ['#94a3b8', '#f59e0b', '#10b981', '#f43f5e'],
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
        },
    });
});
</script>
@endsection
