@extends('layouts.app')

@section('title', 'Dashboard Sekretariat - SP3-POC PQC')
@section('page_title', 'Dashboard Sekretariat')

@section('extra_css')
    @include('dashboard.partials.styles')
@endsection

@section('content')
@php
    $statusClasses = [
        'Baru' => 'bg-blue-100 text-blue-800',
        'Sedang Diproses' => 'bg-amber-100 text-amber-800',
        'Diluluskan' => 'bg-green-100 text-green-800',
        'Menunggu Dokumen Perjanjian' => 'bg-indigo-100 text-indigo-800',
        'Semakan Perjanjian' => 'bg-orange-100 text-orange-800',
        'Ditolak (Pembetulan)' => 'bg-rose-100 text-rose-800',
        'Selesai Perjanjian' => 'bg-emerald-100 text-emerald-800',
        'Menunggu Dokumen Serahan 50%' => 'bg-indigo-100 text-indigo-800',
        'Semakan Serahan 50%' => 'bg-orange-100 text-orange-800',
        'Ditolak (Pembetulan Serahan 50%)' => 'bg-rose-100 text-rose-800',
        'Menunggu Dokumen Serahan 100%' => 'bg-indigo-100 text-indigo-800',
        'Semakan Serahan 100%' => 'bg-orange-100 text-orange-800',
        'Ditolak (Pembetulan Serahan 100%)' => 'bg-rose-100 text-rose-800',
        'Selesai Serahan Dokumen' => 'bg-emerald-100 text-emerald-800',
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
    <div class="dashboard-hero rounded-[28px] border border-teal-500/20 bg-gradient-to-r from-teal-700 to-cyan-800 p-8 text-white shadow-lg">
        <div class="flex flex-col gap-6 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-teal-100/80">Peranan Operasi</p>
                <h1 class="mt-3 text-3xl font-bold lg:text-4xl">Dashboard Sekretariat</h1>
                <p class="mt-3 max-w-3xl text-sm leading-7 text-teal-100">Semakan awal, pengurusan dokumen, dan tindakan pembetulan permohonan dikumpulkan dalam satu paparan kerja yang lebih jelas.</p>
            </div>
            <a href="{{ route('permohonan.index') }}" class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-teal-900 transition hover:bg-teal-50">
                Buka Senarai Permohonan
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 2xl:grid-cols-5">
        @if($stats['menunggu_tawaran'] > 0)
        <div class="dashboard-stat-card rounded-[24px] border-2 border-green-400 bg-green-50 p-5 shadow-sm col-span-full md:col-span-2 2xl:col-span-1">
            <div class="flex items-start justify-between">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-green-700">Perlu Upload Surat Tawaran</p>
                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-green-600 text-xs font-bold text-white">{{ $stats['menunggu_tawaran'] }}</span>
            </div>
            <p class="mt-3 text-3xl font-bold text-green-900">{{ $stats['menunggu_tawaran'] }}</p>
            <p class="mt-2 text-sm text-green-700">Permohonan diluluskan Ketua PMO — muat naik surat tawaran untuk aktifkan fasa perjanjian.</p>
        </div>
        @endif
        <div class="dashboard-stat-card rounded-[24px] border border-cyan-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-cyan-700">Permohonan Baru</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['baru'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Rekod yang baru masuk dan perlukan semakan awal.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-amber-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-700">Sedang Diproses</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['diproses'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Permohonan yang sedang bergerak dalam aliran semakan.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-indigo-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-700">Dokumen Perjanjian</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['perjanjian'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Permohonan menunggu tindakan dokumen perjanjian daripada peserta.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-rose-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-700">Perlu Pembetulan</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['pembetulan'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Kes yang telah dipulangkan untuk pembetulan dan susulan.</p>
        </div>
    </div>

    <div class="dashboard-surface-card overflow-hidden rounded-[26px] border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Tindakan Semasa</p>
                <h3 class="mt-1 text-xl font-bold text-slate-900">Permohonan Terkini</h3>
            </div>
            <a href="{{ route('permohonan.index') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-800">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($latestPermohonan as $item)
                <div class="flex flex-col gap-4 px-6 py-5 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <p class="text-base font-semibold text-slate-900">{{ $item->tajuk_cadangan }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $item->nama_syarikat }}</p>
                        <div class="mt-3 flex flex-wrap items-center gap-4 text-xs font-semibold">
                            <a href="{{ route('permohonan.show', $item->id) }}" class="text-teal-700 transition hover:text-teal-800">
                                @if($item->status === 'Diluluskan') Muat Naik Surat Tawaran @else Lihat Butiran @endif
                            </a>
                            @if(in_array($item->status, $serahanViewableStatuses, true))
                                <a href="{{ route('serahan.index', $item->id) }}" class="text-indigo-700 transition hover:text-indigo-800">Lihat Serahan</a>
                            @endif
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 lg:justify-end">
                        <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusClasses[$item->status] ?? 'bg-slate-100 text-slate-700' }}">{{ in_array($item->status, ['Menunggu Surat Tawaran', 'Menunggu Surat Tawaran MKN'], true) ? 'Menunggu Surat Tawaran' : $item->status }}</span>
                    </div>
                </div>
            @empty
                <div class="px-6 py-10 text-sm text-slate-500">Tiada permohonan memerlukan tindakan buat masa ini.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
