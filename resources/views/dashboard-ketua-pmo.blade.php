@extends('layouts.app')

@section('title', 'Dashboard Ketua PMO - SP3-POC PQC')
@section('page_title', 'Dashboard Ketua PMO')

@section('extra_css')
    @include('dashboard.partials.styles')
@endsection

@section('content')
@php
    $statusClasses = [
        'Sedang Diproses' => 'bg-rose-100 text-rose-800',
        'Semakan Perjanjian' => 'bg-pink-100 text-pink-800',
        'Menunggu Surat Tawaran' => 'bg-fuchsia-100 text-fuchsia-800',
        'Menunggu Surat Tawaran MKN' => 'bg-fuchsia-100 text-fuchsia-800',
        'Menunggu Pengesahan' => 'bg-rose-100 text-rose-800',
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
    <div class="dashboard-hero rounded-[28px] border border-rose-500/20 bg-gradient-to-r from-rose-700 to-fuchsia-800 p-8 text-white shadow-lg">
        <div class="flex flex-col gap-6 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-rose-100/80">Kelulusan Peringkat PMO</p>
                <h1 class="mt-3 text-3xl font-bold lg:text-4xl">Dashboard Ketua PMO</h1>
                <p class="mt-3 max-w-3xl text-sm leading-7 text-rose-100">Pengesahan keputusan semakan, pemantauan kes menunggu surat tawaran, dan gambaran ringkas outcome perjanjian.</p>
            </div>
            <a href="{{ route('permohonan.index') }}" class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-rose-900 transition hover:bg-rose-50">
                Buka Senarai Permohonan
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="dashboard-stat-card rounded-[24px] border border-rose-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-700">Menunggu Keputusan</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['untuk_disahkan'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Permohonan dan perjanjian yang sedang menunggu keputusan peringkat anda.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-fuchsia-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-fuchsia-700">Surat Tawaran</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['menunggu_surat'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Kes yang telah sampai ke peringkat menunggu surat tawaran.</p>
        </div>
        <div class="dashboard-stat-card rounded-[24px] border border-emerald-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700">Selesai Perjanjian</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['selesai'] }}</p>
            <p class="mt-2 text-sm text-slate-500">Kes yang telah lengkap sehingga fasa perjanjian selesai.</p>
        </div>
    </div>

    <div class="dashboard-surface-card overflow-hidden rounded-[26px] border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Keutamaan Semasa</p>
                <h3 class="mt-1 text-xl font-bold text-slate-900">Permohonan Terkini</h3>
            </div>
            <a href="{{ route('permohonan.index') }}" class="text-sm font-semibold text-rose-700 hover:text-rose-800">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($latestPermohonan as $item)
                <div class="flex flex-col gap-4 px-6 py-5 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <p class="text-base font-semibold text-slate-900">{{ $item->tajuk_cadangan }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $item->nama_syarikat }}</p>
                        <div class="mt-3 flex flex-wrap items-center gap-4 text-xs font-semibold">
                            <a href="{{ route('permohonan.show', $item->id) }}" class="text-rose-700 transition hover:text-rose-800">Lihat Butiran</a>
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
