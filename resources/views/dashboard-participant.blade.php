@extends('layouts.app')

@section('title', 'Dashboard - SP3-POC PQC')
@section('page_title', 'Dashboard')

@section('content')
<!-- Welcome Section -->
<div class="mb-8">
    <div class="bg-gradient-to-r from-blue-700 to-indigo-900 rounded-lg shadow-lg p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ auth()->user()->company_name }}!</h1>
        <p class="text-blue-100">Pantau Status Permohonan POC PQC Anda</p>
        <p class="text-blue-100 text-sm mt-4">Tarikh hari ini: <strong>{{ now()->format('d/m/Y') }}</strong></p>
    </div>
</div>

{{-- @if ($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
        <h3 class="text-red-800 font-semibold mb-2">Ralat:</h3>
        <ul class="list-disc list-inside text-red-700 text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif --}}

{{-- @if (session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
        <p class="text-green-800 font-semibold">{{ session('success') }}</p>
    </div>
@endif

@if (session('warning'))
    <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <p class="text-yellow-800 font-semibold">{{ session('warning') }}</p>
    </div>
@endif --}}

@if ($application)
    <!-- Application Found -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Main Application Card -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4 text-white">
                    <h2 class="text-2xl font-bold">{{ $application->tajuk_cadangan }}</h2>
                    <p class="text-blue-100 text-sm mt-2">Syarikat: {{ $application->nama_syarikat }}</p>
                </div>

                <!-- Status Timeline -->
                <div class="px-6 py-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Status Permohonan</h3>

                    <div class="space-y-6">
                        <!-- Draf Stage -->
                        <div class="flex items-start">
                            <div class="flex flex-col items-center">
                                @if($application->status === 'Draf' || in_array($application->status, ['Baru', 'Sedang Diproses']))
                                    <div class="flex items-center justify-center w-10 h-10 bg-green-500 rounded-full text-white font-bold">✓</div>
                                @else
                                    <div class="flex items-center justify-center w-10 h-10 bg-green-500 rounded-full text-white font-bold">✓</div>
                                @endif
                                <div class="w-1 h-16 bg-gray-300 my-2"></div>
                            </div>
                            <div class="ml-4 pt-1">
                                <h4 class="font-semibold text-gray-900">Draf (Draft)</h4>
                                <p class="text-sm text-gray-600">Permohonan dibuat dan dalam bentuk draf</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $application->created_at->format('d/m/Y \p\u\k\u\l H:i') }}</p>
                            </div>
                        </div>

                        <!-- Telah Dihantar Stage -->
                        <div class="flex items-start">
                            <div class="flex flex-col items-center">
                                @if($application->status !== 'Draf')
                                    <div class="flex items-center justify-center w-10 h-10 bg-green-500 rounded-full text-white font-bold">✓</div>
                                @else
                                    <div class="flex items-center justify-center w-10 h-10 {{ $application->status === 'Draf' ? 'bg-gray-300' : 'bg-gray-400' }} rounded-full text-white font-bold">
                                        {{ $application->status === 'Draf' ? '○' : '✓' }}
                                    </div>
                                @endif
                                <div class="w-1 h-16 bg-gray-300 my-2"></div>
                            </div>
                            <div class="ml-4 pt-1">
                                <h4 class="font-semibold text-gray-900">Telah Dihantar (Submitted)</h4>
                                <p class="text-sm text-gray-600">Permohonan telah berjaya dihantar</p>
                                @if($application->status !== 'Draf')
                                    <p class="text-xs text-gray-500 mt-1">{{ $application->updated_at->format('d/m/Y \p\u\k\u\l H:i') }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Sedang Diproses Stage -->
                        <div class="flex items-start">
                            <div class="flex flex-col items-center">
                                <div class="flex items-center justify-center w-10 h-10 {{ in_array($application->status, ['Sedang Diproses', 'Menunggu Pengesahan', 'Diluluskan', 'Ditolak', 'Menunggu Dokumen Perjanjian', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian', 'Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen']) ? 'bg-green-500' : 'bg-gray-300' }} rounded-full text-white font-bold">
                                    {{ in_array($application->status, ['Sedang Diproses', 'Menunggu Pengesahan', 'Diluluskan', 'Ditolak', 'Menunggu Dokumen Perjanjian', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian', 'Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen']) ? '✓' : '○' }}
                                </div>
                                <div class="w-1 h-16 bg-gray-300 my-2"></div>
                            </div>
                            <div class="ml-4 pt-1">
                                <h4 class="font-semibold text-gray-900">Sedang Diproses (In Progress)</h4>
                                <p class="text-sm text-gray-600">Permohonan sedang dalam proses semakan dan penilaian</p>
                                @if($application->status === 'Sedang Diproses')
                                @endif
                            </div>
                        </div>

                        <!-- Keputusan Ketua PMO Stage -->
                        <div class="flex items-start">
                            <div class="flex flex-col items-center">
                                @if($application->status === 'Menunggu Pengesahan')
                                    <div class="flex items-center justify-center w-10 h-10 bg-orange-500 rounded-full text-white font-bold animate-pulse">⏳</div>
                                @elseif($application->status === 'Diluluskan' || in_array($application->status, ['Menunggu Dokumen Perjanjian', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian', 'Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen']))
                                    <div class="flex items-center justify-center w-10 h-10 bg-green-500 rounded-full text-white font-bold">✓</div>
                                @elseif($application->status === 'Ditolak')
                                    <div class="flex items-center justify-center w-10 h-10 bg-red-500 rounded-full text-white font-bold">✕</div>
                                @else
                                    <div class="flex items-center justify-center w-10 h-10 bg-gray-300 rounded-full text-white font-bold">○</div>
                                @endif
                            </div>
                            <div class="ml-4 pt-1">
                                <h4 class="font-semibold text-gray-900">Keputusan Permohonan</h4>
                                <p class="text-sm text-gray-600">Permohonan diluluskan atau ditolak</p>
                                @if($application->status === 'Menunggu Pengesahan')
                                    <p class="text-xs text-orange-600 mt-1 font-medium">Menunggu keputusan...</p>
                                @elseif($application->status === 'Diluluskan' || in_array($application->status, ['Menunggu Dokumen Perjanjian', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian', 'Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen']))
                                    <p class="text-xs text-green-600 mt-1 font-medium">Permohonan anda telah diluluskan.</p>
                                @elseif($application->status === 'Ditolak')
                                    <p class="text-xs text-red-600 mt-1 font-medium">Permohonan anda tidak diluluskan.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Current Status Badge -->
                <div class="border-t border-gray-200 px-6 py-4 bg-gray-50">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-600">Status Semasa:</span>
                        <span class="px-4 py-2 rounded-full text-sm font-semibold
                            @if($application->status === 'Draf') bg-gray-200 text-gray-800
                            @elseif($application->status === 'Baru') bg-blue-200 text-blue-800
                            @elseif($application->status === 'Sedang Diproses') bg-yellow-200 text-yellow-800
                            @elseif($application->status === 'Menunggu Pengesahan') bg-orange-200 text-orange-800
                            @elseif($application->status === 'Diluluskan') bg-green-200 text-green-800
                            @elseif($application->status === 'Ditolak') bg-red-200 text-red-800
                            @elseif($application->status === 'Menunggu Dokumen Perjanjian') bg-indigo-200 text-indigo-800
                            @elseif($application->status === 'Menunggu Surat Tawaran MKN') bg-purple-200 text-purple-800
                            @elseif($application->status === 'Semakan Perjanjian') bg-amber-200 text-amber-800
                            @elseif($application->status === 'Ditolak (Pembetulan)') bg-red-200 text-red-800
                            @elseif($application->status === 'Selesai Perjanjian') bg-green-200 text-green-800
                            @elseif($application->status === 'Menunggu Dokumen Serahan 50%') bg-indigo-200 text-indigo-800
                            @elseif($application->status === 'Semakan Serahan 50%') bg-amber-200 text-amber-800
                            @elseif($application->status === 'Ditolak (Pembetulan Serahan 50%)') bg-red-200 text-red-800
                            @elseif($application->status === 'Menunggu Dokumen Serahan 100%') bg-indigo-200 text-indigo-800
                            @elseif($application->status === 'Semakan Serahan 100%') bg-amber-200 text-amber-800
                            @elseif($application->status === 'Ditolak (Pembetulan Serahan 100%)') bg-red-200 text-red-800
                            @elseif($application->status === 'Selesai Serahan Dokumen') bg-green-200 text-green-800
                            @else bg-gray-200 text-gray-800
                            @endif
                        ">
                            @switch($application->status)
                                @case('Draf') Draf (Draft) @break
                                @case('Baru') Telah Dihantar (Submitted) @break
                                @case('Sedang Diproses') Sedang Diproses (In Progress) @break
                                @case('Menunggu Pengesahan') Menunggu Kelulusan @break
                                @case('Diluluskan') Lulus @break
                                @case('Ditolak') Tidak Lulus @break
                                @case('Menunggu Dokumen Perjanjian') Menunggu Dokumen Perjanjian @break
                                @case('Menunggu Surat Tawaran MKN') Menunggu Surat Tawaran MKN @break
                                @case('Semakan Perjanjian') Semakan Perjanjian @break
                                @case('Ditolak (Pembetulan)') Ditolak (Pembetulan) @break
                                @case('Selesai Perjanjian') Selesai Perjanjian @break
                                @case('Menunggu Dokumen Serahan 50%') Menunggu Dokumen Serahan 50% @break
                                @case('Semakan Serahan 50%') Semakan Serahan 50% @break
                                @case('Ditolak (Pembetulan Serahan 50%)') Ditolak (Pembetulan Serahan 50%) @break
                                @case('Menunggu Dokumen Serahan 100%') Menunggu Dokumen Serahan 100% @break
                                @case('Semakan Serahan 100%') Semakan Serahan 100% @break
                                @case('Ditolak (Pembetulan Serahan 100%)') Ditolak (Pembetulan Serahan 100%) @break
                                @case('Selesai Serahan Dokumen') Selesai Serahan Dokumen @break
                                @default {{ $application->status }}
                            @endswitch
                        </span>
                    </div>
                </div>

                <!-- Status History -->
                <div class="border-t border-gray-200 px-6 py-4">
                    <h3 class="font-semibold text-gray-900 mb-4 text-sm">Sejarah Perubahan Status</h3>
                    @if($application->statusHistories->count() > 0)
                    <div class="space-y-3">
                        @foreach($application->statusHistories as $history)
                        <div class="flex items-start border-l-4 border-blue-500 pl-4 py-2">
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-sm font-semibold text-gray-900">
                                        @if($history->old_status)
                                            {{ $history->old_status }} → {{ $history->new_status }}
                                        @else
                                            Status Awal: {{ $history->new_status }}
                                        @endif
                                    </span>
                                </div>
                                <div class="flex items-center text-xs text-gray-500 space-x-3">
                                    <span>📅 {{ $history->created_at->format('d/m/Y H:i') }}</span>
                                    @if($history->changedBy)
                                    <span>👤 {{ $history->changedBy->name }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-sm text-gray-500">Tiada sejarah perubahan status tersedia.</p>
                    @endif

                </div>
            </div>
        </div>

        <!-- Side Panel -->
        <div class="space-y-6">
            <!-- Application Info Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Maklumat Permohonan</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-600 font-medium">Tarikh Permohonan :</p>
                        <p class="text-gray-900 font-semibold">{{ $application->created_at->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 font-medium">Tahap TRL:</p>
                        <p class="text-gray-900 font-semibold">{{ $application->tahap_trl_label }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 font-medium">Skop Projek:</p>
                        <div class="mt-2 space-y-2">
                            @foreach ($application->skop_projek as $skop)
                                <p class="text-gray-900 font-semibold">• {{ $skop }}</p>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <p class="text-gray-600 font-medium">Perlukan Geran:</p>
                        <p class="text-gray-900 font-semibold">{{ $application->perlukan_geran ? 'Ya' : 'Tidak' }}</p>
                    </div>
                    @if($application->perlukan_geran && $application->jumlah_geran)
                    <div>
                        <p class="text-gray-600 font-medium">Jumlah Geran:</p>
                        <p class="text-gray-900 font-semibold">RM {{ number_format($application->jumlah_geran, 2) }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Tindakan</h3>
                <div class="space-y-3">
                    <a href="{{ route('permohonan.show', $application->id) }}" class="flex items-center justify-center w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        Lihat Permohonan
                    </a>

                    @if($application->status === 'Draf')
                    <a href="{{ route('permohonan.edit', $application->id) }}" class="flex items-center justify-center w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Kemaskini Permohonan
                    </a>

                    <form action="{{ route('permohonan.submit', $application->id) }}" method="POST" onsubmit="return confirm('Anda pasti ingin menghantar permohonan ini? Setelah dihantar, anda tidak boleh membuat perubahan utama.');">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="flex items-center justify-center w-full px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium text-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            Hantar Permohonan
                        </button>
                    </form>
                    @else
                    @endif
                </div>
            </div>

            <!-- Info Card -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                <h3 class="font-semibold text-blue-900 mb-3">Catatan Penting</h3>
                <ul class="space-y-2 text-sm text-blue-800 list-disc list-outside pl-5 leading-relaxed">
                    <li>Anda hanya boleh membuat satu permohonan.</li>
                    <li>Setelah dihantar, anda boleh melihat tetapi tidak boleh mengubah permohonan.</li>
                    <li>Status akan dikemas kini secara berkala.</li>
                </ul>
            </div>
        </div>
    </div>
@else
    <!-- No Application Found -->
    <div class="bg-white rounded-lg shadow-lg p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Tiada Permohonan</h2>
        <p class="text-gray-600 mb-6 max-w-md mx-auto">Anda belum membuat sebarang permohonan. Mulakan dengan membuat permohonan baru untuk program POC PQC.</p>
        <a href="{{ route('permohonan.create') }}" class="inline-block px-6 py-3 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition font-semibold">
            Buat Permohonan Baru
        </a>
    </div>
@endif

@endsection
