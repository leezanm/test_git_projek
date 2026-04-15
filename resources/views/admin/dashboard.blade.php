@extends('layouts.app')

@section('title', 'Dashboard Admin - SP3-POC PQC')
@section('page_title', 'Dashboard Admin')

@section('extra_css')
    @include('dashboard.partials.styles')
@endsection

@section('content')
@php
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

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="dashboard-surface-card overflow-hidden rounded-[26px] border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Akaun Sistem</p>
                    <h3 class="mt-1 text-xl font-bold text-slate-900">Akaun Terbaru</h3>
                </div>
                <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-slate-700 hover:text-slate-900">Urus Akaun</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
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
                                <td class="px-6 py-4 text-slate-900">{{ $user->name }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $user->role_label }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $user->created_at?->format('d/m/Y') }}</td>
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
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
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
                                <td class="px-6 py-4 text-slate-900">{{ $item->nama_syarikat }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $item->status }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $item->created_at?->format('d/m/Y') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('permohonan.show', $item->id) }}" class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-200">Butiran</a>
                                        @if(in_array($item->status, $serahanViewableStatuses, true))
                                            <a href="{{ route('serahan.index', $item->id) }}" class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100">Serahan</a>
                                        @endif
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
