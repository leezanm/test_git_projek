@extends('layouts.app')

@section('title', 'Dashboard Pengarah - SP3-POC PQC')
@section('page_title', 'Dashboard Pengarah')

@section('content')
<div class="mb-8">
    <div class="bg-gradient-to-r from-emerald-700 to-green-800 rounded-lg shadow-lg p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Dashboard Pengarah</h1>
        <p class="text-emerald-100">Pemantauan keseluruhan kemajuan permohonan dan outcome program.</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Jumlah Permohonan</p>
        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['jumlah'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Permohonan Aktif</p>
        <p class="text-3xl font-bold text-blue-700 mt-2">{{ $stats['aktif'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Diluluskan</p>
        <p class="text-3xl font-bold text-rose-600 mt-2">{{ $stats['diluluskan'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Selesai Perjanjian</p>
        <p class="text-3xl font-bold text-emerald-700 mt-2">{{ $stats['selesai'] }}</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h3 class="font-semibold text-gray-900">Permohonan Terkini</h3>
        <a href="{{ route('permohonan.index') }}" class="text-sm text-emerald-700 hover:text-emerald-800 font-medium">Lihat semua</a>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse($latestPermohonan as $item)
            <div class="px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900">{{ $item->tajuk_cadangan }}</p>
                    <p class="text-sm text-gray-500">{{ $item->nama_syarikat }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs font-medium px-2 py-1 rounded-full
                        @if($item->status === 'Baru') bg-blue-100 text-blue-800
                        @elseif($item->status === 'Sedang Diproses') bg-yellow-100 text-yellow-800
                        @elseif($item->status === 'Menunggu Dokumen Perjanjian') bg-indigo-100 text-indigo-800
                        @elseif($item->status === 'Menunggu Surat Tawaran MKN') bg-purple-100 text-purple-800
                        @elseif($item->status === 'Semakan Perjanjian') bg-amber-100 text-amber-800
                        @elseif($item->status === 'Ditolak (Pembetulan)') bg-red-100 text-red-800
                        @elseif($item->status === 'Selesai Perjanjian') bg-green-100 text-green-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ $item->status }}
                    </span>
                    <a href="{{ route('permohonan.show', $item->id) }}" class="text-xs text-emerald-700 hover:text-emerald-900 font-medium">Lihat Butiran →</a>
                </div>
            </div>
        @empty
            <div class="px-6 py-8 text-gray-500 text-sm">Tiada rekod permohonan buat masa ini.</div>
        @endforelse
    </div>
</div>
@endsection
