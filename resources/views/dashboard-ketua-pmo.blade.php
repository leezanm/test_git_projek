@extends('layouts.app')

@section('title', 'Dashboard Ketua PMO - SP3-POC PQC')
@section('page_title', 'Dashboard Ketua PMO')

@section('content')
<div class="mb-8">
    <div class="bg-gradient-to-r from-amber-700 to-orange-700 rounded-lg shadow-lg p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Dashboard Ketua PMO</h1>
        <p class="text-amber-100">Pengesahan keputusan semakan dan pemantauan peringkat kelulusan.</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Menunggu Pengesahan Saya</p>
        <p class="text-3xl font-bold text-orange-700 mt-2">{{ $stats['untuk_disahkan'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Menunggu Surat Tawaran MKN</p>
        <p class="text-3xl font-bold text-fuchsia-700 mt-2">{{ $stats['menunggu_surat'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Selesai Perjanjian</p>
        <p class="text-3xl font-bold text-green-700 mt-2">{{ $stats['selesai'] }}</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h3 class="font-semibold text-gray-900">Permohonan Terkini</h3>
        <a href="{{ route('permohonan.index') }}" class="text-sm text-amber-700 hover:text-amber-800 font-medium">Lihat semua</a>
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
                        @if($item->status === 'Sedang Diproses') bg-yellow-100 text-yellow-800
                        @elseif($item->status === 'Semakan Perjanjian') bg-amber-100 text-amber-800
                        @elseif($item->status === 'Menunggu Surat Tawaran MKN') bg-purple-100 text-purple-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ $item->status }}
                    </span>
                    <a href="{{ route('permohonan.show', $item->id) }}" class="text-xs text-amber-700 hover:text-amber-900 font-medium">Lihat Butiran →</a>
                </div>
            </div>
        @empty
            <div class="px-6 py-8 text-gray-500 text-sm">Tiada permohonan memerlukan tindakan buat masa ini.</div>
        @endforelse
    </div>
</div>
@endsection
