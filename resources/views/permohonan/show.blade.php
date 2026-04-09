@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Butiran Permohonan</h1>
        <a href="{{ route('permohonan.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
            ← Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
            <p class="text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 text-white">
            <h2 class="text-2xl font-bold">{{ $permohonan->tajuk_cadangan }}</h2>
            <p class="text-blue-100 text-sm mt-2">Syarikat: {{ $permohonan->nama_syarikat }}</p>
            <span class="inline-block mt-3 px-4 py-2 rounded-full text-sm font-medium
                @if($permohonan->status === 'Draf') bg-gray-200 text-gray-800
                @elseif($permohonan->status === 'Baru') bg-blue-200 text-blue-800
                @elseif($permohonan->status === 'Sedang Diproses') bg-yellow-200 text-yellow-800
                @elseif($permohonan->status === 'Menunggu Dokumen Perjanjian') bg-indigo-200 text-indigo-800
                @elseif($permohonan->status === 'Menunggu Surat Tawaran MKN') bg-purple-200 text-purple-800
                @elseif($permohonan->status === 'Semakan Perjanjian') bg-amber-200 text-amber-800
                @elseif($permohonan->status === 'Ditolak (Pembetulan)') bg-red-200 text-red-800
                @elseif($permohonan->status === 'Selesai Perjanjian') bg-green-200 text-green-800
                @else bg-gray-200 text-gray-800
                @endif
            ">
                {{ $permohonan->status }}
            </span>
        </div>

        <!-- Tab Navigation -->
        <div class="border-b border-gray-200 bg-gray-50 overflow-x-auto">
            <div class="flex gap-2 min-w-min px-4 py-2" role="tablist">
                <button type="button" role="tab" data-tab="maklumat-asas" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap bg-blue-600 text-white active" aria-selected="true">
                    Maklumat Asas
                </button>
                <button type="button" role="tab" data-tab="maklumat-ahli" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap bg-gray-200 text-gray-700 hover:bg-gray-300" aria-selected="false">
                    Senarai Ahli
                </button>
                <button type="button" role="tab" data-tab="latar-belakang" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap bg-gray-200 text-gray-700 hover:bg-gray-300" aria-selected="false">
                    Latar Belakang
                </button>
                <button type="button" role="tab" data-tab="cadangan-teknologi" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap bg-gray-200 text-gray-700 hover:bg-gray-300" aria-selected="false">
                    Cadangan Teknologi
                </button>
                <button type="button" role="tab" data-tab="sumber-keperluan" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap bg-gray-200 text-gray-700 hover:bg-gray-300" aria-selected="false">
                    Sumber & Keperluan
                </button>
                <button type="button" role="tab" data-tab="projek-portfolio" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap bg-gray-200 text-gray-700 hover:bg-gray-300" aria-selected="false">
                    Portfolio Projek
                </button>
                <button type="button" role="tab" data-tab="pengesahan" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap bg-gray-200 text-gray-700 hover:bg-gray-300" aria-selected="false">
                    Pengesahan
                </button>
            </div>
        </div>

        <!-- Tab Contents -->
        <div class="p-6">
            <!-- Tab 1: Maklumat Asas -->
            <div id="maklumat-asas" class="tab-content">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Maklumat Asas Syarikat</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-600">Nama Syarikat</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->nama_syarikat }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">No. Pendaftaran</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->no_pendaftaran_syarikat }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tahun Penubuhan</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->tahun_penubuhan }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Kategori Syarikat</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->kategori_syarikat }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-600">Bidang Perniagaan</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->bidang_perniagaan }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-600">Alamat Syarikat</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->alamat_syarikat }}</p>
                    </div>
                </div>

                <hr class="my-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Maklumat Ketua Projek</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-600">Nama</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->ketua_nama }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">No. KP</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->ketua_nokp }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Jawatan</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->ketua_jawatan }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">E-mel</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->ketua_emel }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">No. Telefon</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->ketua_telefon }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">No. H/P</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->ketua_hp }}</p>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Senarai Ahli -->
            <div id="maklumat-ahli" class="tab-content hidden">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Maklumat Ahli Projek</h3>
                @if ($permohonan->ahliProjek->count() > 0)
                    <div class="space-y-4">
                        @foreach ($permohonan->ahliProjek as $ahli)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600">Nama</p>
                                        <p class="font-semibold text-gray-900">{{ $ahli->nama }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">No. KP</p>
                                        <p class="font-semibold text-gray-900">{{ $ahli->nokp }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Jawatan</p>
                                        <p class="font-semibold text-gray-900">{{ $ahli->jawatan }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">E-mel</p>
                                        <p class="font-semibold text-gray-900">{{ $ahli->emel }}</p>
                                    </div>
                                    <div class="md:col-span-2">
                                        <p class="text-sm text-gray-600">No. H/P</p>
                                        <p class="font-semibold text-gray-900">{{ $ahli->hp }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">Tiada ahli projek ditambahkan</p>
                @endif
            </div>

            <!-- Tab 3: Latar Belakang -->
            <div id="latar-belakang" class="tab-content hidden">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Pengalaman Teknologi Kuantum</h3>
                @if ($permohonan->pengalaman_teknologi_kuantum)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-900 whitespace-pre-line">{{ $permohonan->pengalaman_teknologi_kuantum }}</p>
                    </div>
                @else
                    <p class="text-gray-500">Tiada maklumat latar belakang</p>
                @endif
            </div>

            <!-- Tab 4: Cadangan Teknologi -->
            <div id="cadangan-teknologi" class="tab-content hidden">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Cadangan Teknologi POC PQC</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">Tajuk Cadangan</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->tajuk_cadangan }}</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Tahap TRL</p>
                            <p class="font-semibold text-gray-900">{{ $permohonan->tahap_trl_label }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Skop Projek</p>
                            <p class="font-semibold text-gray-900">{{ $permohonan->skop_projek }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Objektif Projek</p>
                        <p class="font-semibold text-gray-900 whitespace-pre-line">{{ $permohonan->objektif_projek }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Hasil Yang Dijangka</p>
                        <p class="font-semibold text-gray-900 whitespace-pre-line">{{ $permohonan->hasil_dijangka }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Kategori Cadangan</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->kategori_cadangan }}</p>
                    </div>
                </div>
            </div>

            <!-- Tab 5: Sumber & Keperluan -->
            <div id="sumber-keperluan" class="tab-content hidden">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Sumber dan Keperluan Projek</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">Perlukan Geran</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->perlukan_geran ? 'Ya' : 'Tidak' }}</p>
                    </div>
                    @if ($permohonan->perlukan_geran && $permohonan->jumlah_geran)
                        <div>
                            <p class="text-sm text-gray-600">Jumlah Geran</p>
                            <p class="font-semibold text-gray-900">RM {{ number_format($permohonan->jumlah_geran, 2) }}</p>
                        </div>
                    @endif
                    @if ($permohonan->sumber_sokongan)
                        <div>
                            <p class="text-sm text-gray-600">Sumber Sokongan</p>
                            <p class="font-semibold text-gray-900 whitespace-pre-line">{{ $permohonan->sumber_sokongan }}</p>
                        </div>
                    @endif
                    @if ($permohonan->keperluan_khas)
                        <div>
                            <p class="text-sm text-gray-600">Keperluan Khas</p>
                            <p class="font-semibold text-gray-900 whitespace-pre-line">{{ $permohonan->keperluan_khas }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tab 6: Portfolio Projek -->
            <div id="projek-portfolio" class="tab-content hidden">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Portfolio Projek Terdahulu</h3>
                @php
                    $projects = json_decode($permohonan->projects_data, true) ?? [];
                @endphp
                @if (count($projects) > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-300 bg-gray-100">
                                    <th class="px-4 py-2 text-left font-semibold text-gray-900">Tahun</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-900">Nama Projek</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-900">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($projects as $project)
                                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                                        <td class="px-4 py-2">{{ $project['tahun'] ?? '-' }}</td>
                                        <td class="px-4 py-2">{{ $project['nama'] ?? '-' }}</td>
                                        <td class="px-4 py-2">{{ $project['status'] ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500">Tiada projek terdahulu ditambahkan</p>
                @endif
            </div>

            <!-- Tab 7: Pengesahan -->
            <div id="pengesahan" class="tab-content hidden">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Pengesahan</h3>
                <div class="space-y-4 mb-6">
                    <div>
                        <p class="text-sm text-gray-600">Nama Penandatangan</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->nama_penandatangan }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Jawatan Penandatangan</p>
                        <p class="font-semibold text-gray-900">{{ $permohonan->jawatan_penandatangan }}</p>
                    </div>
                    @if ($permohonan->tarikh_pengesahan)
                        <div>
                            <p class="text-sm text-gray-600">Tarikh Pengesahan</p>
                            <p class="font-semibold text-gray-900">{{ $permohonan->tarikh_pengesahan->format('d/m/Y') }}</p>
                        </div>
                    @endif
                </div>

                <hr class="my-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Sejarah Perubahan Status</h3>
                @if($permohonan->statusHistories->count() > 0)
                    <div class="space-y-3">
                        @foreach($permohonan->statusHistories as $history)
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

        <!-- Action Buttons -->
        <div class="border-t border-gray-200 px-6 py-4 bg-gray-50 flex justify-between items-center">
            <div class="space-x-3">
                @if ($permohonan->status === 'Draf')
                    <form action="{{ route('permohonan.submit', $permohonan->id) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                            Hantar Permohonan
                        </button>
                    </form>
                    <a href="{{ route('permohonan.edit', $permohonan->id) }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium inline-block">
                        Kemaskini Permohonan
                    </a>
                @endif

                @if (
                    auth()->user()->role !== 'participant'
                    || in_array($permohonan->status, ['Menunggu Dokumen Perjanjian', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'])
                )
                    <a href="{{ route('perjanjian.index', $permohonan->id) }}" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium inline-block">
                        Modul Perjanjian
                    </a>
                @endif
            </div>
            <a href="{{ route('permohonan.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 font-medium">
                Kembali ke Senaraian
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    function showTab(index) {
        tabContents.forEach(content => content.classList.add('hidden'));
        tabs.forEach(tab => {
            tab.classList.remove('bg-blue-600', 'text-white');
            tab.classList.add('bg-gray-200', 'text-gray-700');
        });

        tabContents[index].classList.remove('hidden');
        tabs[index].classList.add('bg-blue-600', 'text-white');
        tabs[index].classList.remove('bg-gray-200', 'text-gray-700');

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', function() {
            showTab(index);
        });
    });

    showTab(0);
});
</script>
@endsection
