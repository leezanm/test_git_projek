@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Status Permohonan</h1>
        <a href="{{ route('permohonan.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
            ← Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Status Timeline -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">Alur Status Permohonan</h2>

                <div class="space-y-8">
                    <!-- Draf -->
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-white
                                {{ in_array($permohonan->status, ['Draf', 'Baru', 'Sedang Diproses']) ? 'bg-green-600' : 'bg-gray-300' }}
                            ">
                                ✓
                            </div>
                            <div class="w-1 h-16 bg-gray-300 mt-2"></div>
                        </div>
                        <div class="pt-2">
                            <h3 class="text-lg font-semibold text-gray-900">Draf</h3>
                            <p class="text-gray-600 text-sm">Permohonan telah dibuat dalam bentuk draf</p>
                            <p class="text-gray-500 text-xs mt-2">{{ $permohonan->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    <!-- Baru (Telah Dikemukakan) -->
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-white
                                {{ in_array($permohonan->status, ['Baru', 'Sedang Diproses']) ? 'bg-green-600' : 'bg-gray-300' }}
                            ">
                                {{ in_array($permohonan->status, ['Baru', 'Sedang Diproses']) ? '✓' : '2' }}
                            </div>
                            <div class="w-1 h-16 bg-gray-300 mt-2"></div>
                        </div>
                        <div class="pt-2">
                            <h3 class="text-lg font-semibold text-gray-900">Telah Dikemukakan (Baru)</h3>
                            <p class="text-gray-600 text-sm">Permohonan telah dikemukakan dan masuk dalam sistem</p>
                            @if (in_array($permohonan->status, ['Baru', 'Sedang Diproses']))
                                <p class="text-gray-500 text-xs mt-2">{{ $permohonan->updated_at->format('d/m/Y H:i') }}</p>
                            @else
                                <p class="text-gray-400 text-xs mt-2">Menunggu...</p>
                            @endif
                        </div>
                    </div>

                    <!-- Sedang Diproses -->
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-white
                                {{ $permohonan->status === 'Sedang Diproses' ? 'bg-green-600' : 'bg-gray-300' }}
                            ">
                                {{ $permohonan->status === 'Sedang Diproses' ? '✓' : '3' }}
                            </div>
                        </div>
                        <div class="pt-2">
                            <h3 class="text-lg font-semibold text-gray-900">Sedang Diproses</h3>
                            <p class="text-gray-600 text-sm">Permohonan sedang dalam proses pemeriksaan dan pemprosesan</p>
                            @if ($permohonan->status === 'Sedang Diproses')
                                <p class="text-gray-500 text-xs mt-2">Dimulai pada {{ $permohonan->updated_at->format('d/m/Y H:i') }}</p>
                            @else
                                <p class="text-gray-400 text-xs mt-2">Belum dimulai</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Panel -->
        <div class="space-y-6">
            <!-- Current Status Card -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Status Semasa</h3>
                <span class="inline-block px-4 py-2 rounded-full text-sm font-medium
                    @if($permohonan->status === 'Draf') bg-gray-100 text-gray-800
                    @elseif($permohonan->status === 'Baru') bg-blue-100 text-blue-800
                    @elseif($permohonan->status === 'Sedang Diproses') bg-yellow-100 text-yellow-800
                    @elseif($permohonan->status === 'Menunggu Dokumen Perjanjian') bg-indigo-100 text-indigo-800
                    @elseif($permohonan->status === 'Menunggu Surat Tawaran MKN') bg-purple-100 text-purple-800
                    @elseif($permohonan->status === 'Semakan Perjanjian') bg-amber-100 text-amber-800
                    @elseif($permohonan->status === 'Selesai Perjanjian') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800
                    @endif
                ">
                    {{ $permohonan->status }}
                </span>
            </div>

            <!-- Permohonan Details -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Butiran Permohonan</h3>
                <div class="space-y-4 text-sm">
                    <div>
                        <p class="text-gray-600">Tajuk Cadangan</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->tajuk_cadangan }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Nama Syarikat</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->nama_syarikat }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Tahap TRL</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->tahap_trl_label }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Skop Projek</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->skop_projek }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Perlukan Geran</p>
                        <p class="font-semibold text-gray-900">
                            {{ $permohonan->perlukan_geran ? 'Ya' : 'Tidak' }}
                            @if ($permohonan->perlukan_geran)
                                (RM {{ number_format($permohonan->jumlah_geran ?? 0, 2) }})
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Timeline Info -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                <h3 class="text-lg font-bold text-blue-900 mb-4">Maklumat Penting</h3>
                <div class="space-y-3 text-sm text-blue-900">
                    <p>
                        <strong>Tarikh Dibuat:</strong><br>
                        {{ $permohonan->created_at->format('d/m/Y H:i') }}
                    </p>
                    <p>
                        <strong>Tarikh Dikemaskini:</strong><br>
                        {{ $permohonan->updated_at->format('d/m/Y H:i') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Action -->
    <div class="mt-8 bg-white rounded-lg shadow-lg p-6 flex justify-between items-center">
        <div>
            <p class="text-gray-600">Bagi sebarang pertanyaan, sila hubungi:</p>
            <p class="font-semibold text-gray-900">Bahagian Pengurusan Projek | PTPKM@CSCDC</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('permohonan.show', $permohonan->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                Lihat Butiran Lengkap
            </a>
            <a href="{{ route('permohonan.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 font-medium">
                Kembali ke Senaraian
            </a>
        </div>
    </div>
</div>
@endsection
