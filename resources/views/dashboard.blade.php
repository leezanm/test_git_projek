@extends('layouts.app')

@section('title', 'Dashboard - SP3-POC PQC')
@section('page_title', 'Dashboard')

@section('content')
<!-- Welcome Section -->
<div class="mb-8">
    <div class="bg-gradient-to-r from-blue-700 to-indigo-900 rounded-lg shadow-lg p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ auth()->user()->company_name }}!</h1>
        <p class="text-blue-100">Sistem Pengurusan dan Pemantauan Program POC PQC</p>
        <p class="text-blue-100 text-sm mt-4">Tarikh hari ini: <strong>{{ now()->format('d/m/Y') }}</strong></p>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Total Permohonan -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Jumlah Permohonan</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ auth()->user()->permohonan()->count() }}</p>
            </div>
            <div class="bg-blue-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Draf -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Dalam Draf</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ auth()->user()->permohonan()->where('status', 'Draf')->count() }}</p>
            </div>
            <div class="bg-gray-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Baru -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Telah Dikemukakan (Baru)</p>
                <p class="text-3xl font-bold text-blue-600 mt-2">{{ auth()->user()->permohonan()->where('status', 'Baru')->count() }}</p>
            </div>
            <div class="bg-blue-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Sedang Diproses -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Sedang Diproses</p>
                <p class="text-3xl font-bold text-yellow-600 mt-2">{{ auth()->user()->permohonan()->where('status', 'Sedang Diproses')->count() }}</p>
            </div>
            <div class="bg-yellow-100 rounded-lg p-3">
                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Latest Applications -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Permohonan Terbaru</h3>
                <a href="{{ route('permohonan.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                    Lihat Semua →
                </a>
            </div>

            <div class="divide-y divide-gray-200">
                @forelse (auth()->user()->permohonan()->latest()->take(5)->get() as $item)
                    <div class="px-6 py-4 hover:bg-gray-50 transition">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="font-semibold text-gray-900">{{ $item->tajuk_cadangan }}</h4>
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                @if($item->status === 'Draf') bg-gray-100 text-gray-800
                                @elseif($item->status === 'Baru') bg-blue-100 text-blue-800
                                @elseif($item->status === 'Sedang Diproses') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif
                            ">
                                {{ in_array($item->status, ['Menunggu Surat Tawaran', 'Menunggu Surat Tawaran MKN'], true) ? 'Menunggu Surat Tawaran' : $item->status }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mb-3">{{ $item->nama_syarikat }}</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">{{ $item->tahap_trl_label }} • {{ $item->created_at->format('d/m/Y') }}</span>
                            <a href="{{ route('permohonan.show', $item->id) }}" class="text-blue-600 hover:text-blue-700 font-medium">
                                Lihat →
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="text-gray-600 mb-4">Tiada permohonan ditemui</p>
                        <a href="{{ route('permohonan.create') }}" class="inline-block px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 text-sm font-medium">
                            Buat Permohonan Baru
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="space-y-6">
        <!-- Action Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Tindakan Pantas</h3>
            <div class="space-y-3">
                <a href="{{ route('permohonan.create') }}" class="flex items-center p-3 rounded-lg bg-blue-100 hover:bg-blue-200 transition text-blue-800 hover:text-blue-900">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span class="font-medium">Permohonan Baru</span>
                </a>
                <a href="{{ route('permohonan.index') }}" class="flex items-center p-3 rounded-lg bg-green-50 hover:bg-green-100 transition text-green-600 hover:text-green-700">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <span class="font-medium">Lihat Senaraian</span>
                </a>
            </div>
        </div>

        <!-- Info Card -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h3 class="font-semibold text-blue-900 mb-3">Maklumat Penting</h3>
            <div class="space-y-3 text-sm text-blue-800">
                <div>
                    <p class="font-medium">Tempoh Penyerahan Permohonan:</p>
                    <p>1 Januari - 31 Disember 2026</p>
                </div>
                <div>
                    <p class="font-medium">Hubungi Kami:</p>
                    <p>support@ptpkm.gov.my</p>
                </div>
            </div>
        </div>

        <!-- Support Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-semibold text-gray-900 mb-3">Perlukan Bantuan?</h3>
            <p class="text-sm text-gray-600 mb-4">Hubungi bahagian pengurusan projek untuk soalan atau bantuan teknikal.</p>
            <button class="w-full px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-sm font-medium transition">
                Hubungi Sokongan
            </button>
        </div>
    </div>
</div>

<!-- Status Overview -->
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Ringkasan Status Permohonan</h3>
    </div>
    <div class="p-6">
        <div class="flex items-center justify-center">
            <div class="w-full max-w-2xl">
                <div class="space-y-4">
                    @php
                        $statuses = ['Draf', 'Dikemukakan', 'Semakan', 'Diluluskan', 'Ditolak'];
                        $colors = [
                            'Draf' => 'bg-gray-300',
                            'Dikemukakan' => 'bg-blue-300',
                            'Semakan' => 'bg-yellow-300',
                            'Diluluskan' => 'bg-green-300',
                            'Ditolak' => 'bg-red-300'
                        ];
                        $total = auth()->user()->permohonan()->count();
                    @endphp

                    @foreach ($statuses as $status)
                        @php
                            $count = auth()->user()->permohonan()->where('status', $status)->count();
                            $percentage = $total > 0 ? ($count / $total) * 100 : 0;
                        @endphp
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium text-gray-700">{{ $status }}</span>
                                <span class="text-sm font-medium text-gray-900">{{ $count }} / {{ $total }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="{{ $colors[$status] }} h-2 rounded-full transition-all" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
