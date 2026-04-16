@extends('layouts.app')

@section('title', 'Dashboard Kakitangan - SP3-POC PQC')
@section('page_title', 'Dashboard ' . $roleLabel)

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

<div class="mb-8">
    <div class="bg-gradient-to-r {{ $roleTheme['header'] }} rounded-lg shadow-lg p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}</h1>
        <p class="{{ $roleTheme['subText'] }}">Peranan: {{ $roleLabel }}</p>
        <p class="{{ $roleTheme['mutedText'] }} text-sm mt-3">Gunakan menu untuk semak permohonan dan tindakan fasa berkaitan.</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Jumlah Permohonan</p>
        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Sedang Diproses</p>
        <p class="text-3xl font-bold text-amber-600 mt-2">{{ $stats['processing'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Selesai/Lulus</p>
        <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['completed'] }}</p>
    </div>
</div>

<div class="mt-8 bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h3 class="font-semibold text-gray-900">Permohonan Terkini</h3>
        <a href="{{ route('permohonan.index') }}" class="text-sm {{ $roleTheme['accentText'] }} {{ $roleTheme['accentHover'] }} font-medium">Lihat semua</a>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse($latestPermohonan as $item)
            <div class="px-6 py-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="font-medium text-gray-900">{{ $item->tajuk_cadangan }}</p>
                    <p class="text-sm text-gray-500">{{ $item->nama_syarikat }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-sm font-medium text-gray-700">{{ in_array($item->status, ['Menunggu Surat Tawaran', 'Menunggu Surat Tawaran MKN'], true) ? 'Menunggu Surat Tawaran' : $item->status }}</span>
                    <a href="{{ route('permohonan.show', $item->id) }}" class="inline-flex items-center rounded-full bg-slate-100 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-200">Lihat Butiran</a>
                    @if(in_array($item->status, $serahanViewableStatuses, true))
                        <a href="{{ route('serahan.index', $item->id) }}" class="inline-flex items-center rounded-full bg-indigo-50 px-4 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100">Lihat Serahan</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="px-6 py-8 text-gray-500 text-sm">Tiada rekod permohonan buat masa ini.</div>
        @endforelse
    </div>
</div>
@endsection
