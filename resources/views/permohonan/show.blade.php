@extends('layouts.app')

@section('content')
@php
    $currentUser = auth()->user();
    $detailTheme = match ($currentUser->role) {
        'admin' => [
            'header' => 'from-slate-700 to-slate-900',
            'subText' => 'text-slate-100',
            'tabActive' => 'bg-slate-600',
            'link' => 'text-slate-700 hover:text-slate-900',
            'primaryButton' => 'bg-slate-600 hover:bg-slate-700',
        ],
        'sekretariat' => [
            'header' => 'from-teal-700 to-cyan-800',
            'subText' => 'text-teal-100',
            'tabActive' => 'bg-teal-600',
            'link' => 'text-teal-700 hover:text-teal-900',
            'primaryButton' => 'bg-teal-600 hover:bg-teal-700',
        ],
        'ketua_pmo' => [
            'header' => 'from-rose-700 to-fuchsia-800',
            'subText' => 'text-rose-100',
            'tabActive' => 'bg-rose-600',
            'link' => 'text-rose-700 hover:text-rose-900',
            'primaryButton' => 'bg-rose-600 hover:bg-rose-700',
        ],
        'pengarah' => [
            'header' => 'from-emerald-700 to-green-900',
            'subText' => 'text-emerald-100',
            'tabActive' => 'bg-emerald-600',
            'link' => 'text-emerald-700 hover:text-emerald-900',
            'primaryButton' => 'bg-emerald-600 hover:bg-emerald-700',
        ],
        'panel_penilai' => [
            'header' => 'from-violet-700 to-purple-900',
            'subText' => 'text-violet-100',
            'tabActive' => 'bg-violet-600',
            'link' => 'text-violet-700 hover:text-violet-900',
            'primaryButton' => 'bg-violet-600 hover:bg-violet-700',
        ],
        default => [
            'header' => 'from-blue-700 to-indigo-900',
            'subText' => 'text-blue-100',
            'tabActive' => 'bg-blue-700',
            'link' => 'text-blue-800 hover:text-blue-950',
            'primaryButton' => 'bg-blue-700 hover:bg-blue-800',
        ],
    };
@endphp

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

    @if (session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
            <p class="text-red-800">{{ session('error') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r {{ $detailTheme['header'] }} px-6 py-4 text-white">
            <h2 class="text-2xl font-bold">{{ $permohonan->tajuk_cadangan }}</h2>
            <p class="{{ $detailTheme['subText'] }} text-sm mt-2">Syarikat: {{ $permohonan->nama_syarikat }}</p>
            <span class="inline-block mt-3 px-4 py-2 rounded-full text-sm font-medium
                @if($permohonan->status === 'Draf') bg-gray-200 text-gray-800
                @elseif($permohonan->status === 'Baru') bg-blue-200 text-blue-800
                @elseif($permohonan->status === 'Sedang Diproses') bg-yellow-200 text-yellow-800
                @elseif($permohonan->status === 'Menunggu Pengesahan') bg-orange-200 text-orange-800
                @elseif($permohonan->status === 'Menunggu Kelulusan') bg-purple-200 text-purple-800
                @elseif($permohonan->status === 'Diluluskan') bg-green-200 text-green-800
                @elseif($permohonan->status === 'Ditolak') bg-red-200 text-red-800
                @elseif($permohonan->status === 'Ditolak (Pembetulan)') bg-red-200 text-red-800
                @elseif($permohonan->status === 'Menunggu Dokumen Perjanjian') bg-indigo-200 text-indigo-800
                @elseif($permohonan->status === 'Menunggu Surat Tawaran MKN') bg-purple-200 text-purple-800
                @elseif($permohonan->status === 'Semakan Perjanjian') bg-amber-200 text-amber-800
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
                <button type="button" role="tab" data-tab="maklumat-asas" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap {{ $detailTheme['tabActive'] }} text-white active" aria-selected="true">
                    Maklumat Asas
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
                <button type="button" role="tab" data-tab="dokumen-sokongan" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap bg-gray-200 text-gray-700 hover:bg-gray-300" aria-selected="false">
                    Dokumen Sokongan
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

                <hr class="my-6">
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
                                    <div class="md:col-span-2">
                                        <p class="text-sm text-gray-600">CV</p>
                                        @if ($ahli->cv_path)
                                            <a href="{{ route('permohonan.ahli-cv', [$permohonan, $ahli]) }}" class="inline-flex items-center rounded-xl px-4 py-2 text-sm font-semibold text-white transition {{ $detailTheme['primaryButton'] }}">
                                                Muat Turun CV
                                            </a>
                                        @else
                                            <p class="font-semibold text-gray-500">Tiada CV dimuat naik</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">Tiada ahli projek ditambahkan</p>
                @endif
            </div>

            <!-- Tab 2: Latar Belakang -->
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

            <!-- Tab 3: Cadangan Teknologi -->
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
                            <div class="mt-2 space-y-2">
                                @foreach ($permohonan->skop_projek as $skop)
                                    <div class="flex items-start gap-2">
                                        <span class="mt-1 inline-block h-2.5 w-2.5 rounded-full bg-blue-600"></span>
                                        <p class="font-semibold text-gray-900">{{ $skop }}</p>
                                    </div>
                                @endforeach
                            </div>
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

            <!-- Tab 4: Sumber & Keperluan -->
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

            <!-- Tab 5: Dokumen Sokongan -->
            <div id="dokumen-sokongan" class="tab-content hidden">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Dokumen Sokongan</h3>
                <div class="space-y-3">
                    @php
                        $dokumenSokongan = [
                            'dokumen_profil_syarikat' => 'Profil Syarikat',
                            'dokumen_ssm' => 'Salinan Pendaftaran SSM',
                            'dokumen_cadangan_penuh' => 'Kertas Cadangan Penuh',
                            'dokumen_garis_masa' => 'Garis Masa Pelaksanaan Projek',
                            'dokumen_jadual_perancangan' => 'Jadual Perancangan Projek',
                            'tandatangan_digital' => 'Imej Cop Syarikat',
                        ];
                    @endphp

                    @foreach ($dokumenSokongan as $field => $label)
                        <div class="flex items-center justify-between border border-gray-200 rounded-lg px-4 py-3">
                            <p class="text-sm font-medium text-gray-800">{{ $label }}</p>
                            @if ($permohonan->{$field})
                                <a href="{{ route('permohonan.dokumen.download', [$permohonan, $field]) }}" class="inline-flex items-center rounded-xl px-4 py-2 text-sm font-semibold text-white transition {{ $detailTheme['primaryButton'] }}">
                                    Muat Turun
                                </a>
                            @else
                                <span class="text-sm text-gray-500">Tiada fail</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Tab 6: Portfolio Projek -->
            <div id="projek-portfolio" class="tab-content hidden">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Portfolio Projek Terdahulu</h3>
                @php
                    $projects = is_array($permohonan->projects_data)
                        ? $permohonan->projects_data
                        : (json_decode($permohonan->projects_data ?? '[]', true) ?? []);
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
                                        @if($history->notes)
                                            <p class="text-xs text-gray-600 mt-1 italic">💬 {{ $history->notes }}</p>
                                        @endif
                                    </div>
                                </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">Tiada sejarah perubahan status tersedia.</p>
                @endif
            </div>
        </div>

        <!-- Action Section -->
        <div class="border-t border-gray-200 px-6 py-5 bg-gray-50">

            {{-- Pengarah ulasan for final decisions --}}
            @if(in_array($permohonan->status, ['Diluluskan', 'Ditolak']) && $permohonan->ulasan_pengarah)
                <div class="mb-4 px-4 py-3 rounded-lg {{ $permohonan->status === 'Diluluskan' ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }}">
                    <p class="text-xs font-semibold {{ $permohonan->status === 'Diluluskan' ? 'text-green-700' : 'text-red-700' }} mb-1">Ulasan Pengarah:</p>
                    <p class="text-sm {{ $permohonan->status === 'Diluluskan' ? 'text-green-800' : 'text-red-800' }}">{{ $permohonan->ulasan_pengarah }}</p>
                </div>
            @endif

            {{-- Rejection note for pembetulan --}}
            @if($permohonan->status === 'Ditolak (Pembetulan)' && $permohonan->catatan_penolakan)
                <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200">
                    <p class="text-xs font-semibold text-red-700 mb-1">Sebab Dikembalikan:</p>
                    <p class="text-sm text-red-800">{{ $permohonan->catatan_penolakan }}</p>
                </div>
            @endif

            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap gap-3">

                    {{-- PESERTA: Hantar / Kemaskini --}}
                    @if(auth()->user()->isParticipant() && $permohonan->status === 'Draf')
                        <form action="{{ route('permohonan.submit', $permohonan->id) }}" method="POST" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium text-sm">
                                Hantar Permohonan
                            </button>
                        </form>
                        <a href="{{ route('permohonan.edit', $permohonan->id) }}" class="px-5 py-2 {{ $detailTheme['primaryButton'] }} text-white rounded-lg font-medium text-sm inline-block">
                            Kemaskini Permohonan
                        </a>
                    @endif

                    {{-- PESERTA: Kemaskini & Hantar Semula selepas dikembalikan --}}
                    @if(auth()->user()->isParticipant() && $permohonan->status === 'Ditolak (Pembetulan)')
                        <a href="{{ route('permohonan.edit', $permohonan->id) }}" class="px-5 py-2 {{ $detailTheme['primaryButton'] }} text-white rounded-lg font-medium text-sm inline-block">
                            Kemaskini & Hantar Semula
                        </a>
                    @endif

                    {{-- SEKRETARIAT: Baru — Mula Semakan or Hantar Balik --}}
                    @if(auth()->user()->role === 'sekretariat' && $permohonan->status === 'Baru')
                        <form action="{{ route('permohonan.semak', $permohonan->id) }}" method="POST" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="px-5 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 font-medium text-sm">
                                Mula Semakan
                            </button>
                        </form>
                        <button onclick="document.getElementById('modal-hantar-balik').classList.remove('hidden')" class="px-5 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium text-sm">
                            Hantar Balik
                        </button>
                    @endif

                    {{-- SEKRETARIAT: Sedang Diproses — Sahkan or Hantar Balik --}}
                    @if(auth()->user()->role === 'sekretariat' && $permohonan->status === 'Sedang Diproses')
                        <button onclick="document.getElementById('modal-sahkan').classList.remove('hidden')" class="px-5 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 font-medium text-sm">
                            Sahkan Permohonan
                        </button>
                        <button onclick="document.getElementById('modal-hantar-balik').classList.remove('hidden')" class="px-5 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium text-sm">
                            Hantar Balik
                        </button>
                    @endif

                    @if(auth()->user()->role === 'sekretariat' && $permohonan->status === 'Menunggu Pengesahan')
                        <form action="{{ route('permohonan.revert', $permohonan->id) }}" method="POST" class="inline" onsubmit="return confirm('Kembalikan status permohonan ke Sedang Diproses?')">
                            @csrf @method('PATCH')
                            <button type="submit" class="px-5 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 font-medium text-sm">
                                Kembali ke Semakan
                            </button>
                        </form>
                    @endif

                    {{-- SEKRETARIAT: Diluluskan — Aktifkan Fasa Perjanjian --}}
                    @if(auth()->user()->role === 'sekretariat' && $permohonan->status === 'Diluluskan')
                        <form action="{{ route('permohonan.aktif-perjanjian', $permohonan->id) }}" method="POST" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium text-sm">
                                Aktifkan Fasa Perjanjian
                            </button>
                        </form>
                    @endif

                    @if(auth()->user()->role === 'sekretariat' && $permohonan->status === 'Menunggu Dokumen Perjanjian')
                        <form action="{{ route('permohonan.revert', $permohonan->id) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan fasa perjanjian dan kembalikan status ke Diluluskan?')">
                            @csrf @method('PATCH')
                            <button type="submit" class="px-5 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 font-medium text-sm">
                                Batal Fasa Perjanjian
                            </button>
                        </form>
                    @endif

                    @if(auth()->user()->role === 'sekretariat' && $permohonan->status === 'Selesai Perjanjian')
                        <form action="{{ route('permohonan.aktif-serahan', $permohonan->id) }}" method="POST" class="inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium text-sm">
                                Aktifkan Fasa Serahan Dokumen
                            </button>
                        </form>
                    @endif

                    @if(auth()->user()->role === 'sekretariat' && $permohonan->status === 'Menunggu Dokumen Serahan 50%')
                        <form action="{{ route('permohonan.revert', $permohonan->id) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan fasa serahan dokumen dan kembalikan status ke Selesai Perjanjian?')">
                            @csrf @method('PATCH')
                            <button type="submit" class="px-5 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 font-medium text-sm">
                                Batal Fasa Serahan Dokumen
                            </button>
                        </form>
                    @endif

                    {{-- KETUA PMO: Menunggu Pengesahan — Lulus atau Tolak --}}
                    @if(auth()->user()->role === 'ketua_pmo' && $permohonan->status === 'Menunggu Pengesahan')
                        <button onclick="document.getElementById('modal-pengesahan').classList.remove('hidden')" class="px-5 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 font-medium text-sm">
                            Kemaskini Kelulusan
                        </button>
                    @endif

                    {{-- PENGARAH: tiada tindakan, pemantauan sahaja --}}

                    {{-- Fasa Perjanjian (staff always, participant only in perjanjian states) --}}
                    @if(
                        in_array(auth()->user()->role, ['sekretariat','ketua_pmo','pengarah','panel_penilai'])
                        || in_array($permohonan->status, ['Menunggu Dokumen Perjanjian', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian'])
                    )
                        <a href="{{ route('perjanjian.index', $permohonan->id) }}" class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium text-sm inline-block">
                            Fasa Perjanjian
                        </a>
                    @endif

                    @if(
                        in_array(auth()->user()->role, ['sekretariat','ketua_pmo','pengarah','panel_penilai'])
                        || in_array($permohonan->status, ['Diluluskan', 'Menunggu Dokumen Perjanjian', 'Semakan Perjanjian', 'Ditolak (Pembetulan)', 'Selesai Perjanjian', 'Menunggu Dokumen Serahan 50%', 'Semakan Serahan 50%', 'Ditolak (Pembetulan Serahan 50%)', 'Menunggu Dokumen Serahan 100%', 'Semakan Serahan 100%', 'Ditolak (Pembetulan Serahan 100%)', 'Selesai Serahan Dokumen'])
                    )
                        <a href="{{ route('serahan.index', $permohonan->id) }}" class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium text-sm inline-block">
                            Fasa Serahan Dokumen
                        </a>
                    @endif

                </div>
                <a href="{{ route('permohonan.index') }}" class="px-5 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 font-medium text-sm">
                    Kembali ke Senaraian
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Hantar Balik (Sekretariat) --}}
<div id="modal-hantar-balik" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-1">Hantar Balik untuk Pembetulan</h3>
        <p class="text-sm text-gray-500 mb-4">Nyatakan dokumen atau maklumat yang perlu diperbetulkan oleh peserta.</p>
        <form action="{{ route('permohonan.hantar-balik', $permohonan->id) }}" method="POST">
            @csrf @method('PATCH')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Sebab Pembetulan <span class="text-red-500">*</span></label>
                <textarea name="catatan" rows="4" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-red-400 outline-none" placeholder="Cth: Dokumen SSM tidak lengkap, maklumat penandatangan tidak tepat..."></textarea>
            </div>
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="document.getElementById('modal-hantar-balik').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm">Hantar Balik</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Sahkan (Sekretariat) --}}
<div id="modal-sahkan" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-1">Sahkan Permohonan Lengkap</h3>
        <p class="text-sm text-gray-500 mb-4">Permohonan akan disahkan lengkap dan dihantar ke Ketua PMO untuk pengesahan akhir.</p>
        <form action="{{ route('permohonan.sahkan', $permohonan->id) }}" method="POST">
            @csrf @method('PATCH')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (pilihan)</label>
                <textarea name="catatan" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-teal-400 outline-none" placeholder="Catatan tambahan kepada Ketua PMO (jika ada)..."></textarea>
            </div>
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="document.getElementById('modal-sahkan').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 text-sm">Sahkan Permohonan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Pengesahan & Kelulusan Ketua PMO --}}
<div id="modal-pengesahan" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-1">Kelulusan Permohonan — Ketua PMO</h3>
        <p class="text-sm text-gray-500 mb-4">Keputusan dan ulasan akan direkodkan dan dimaklumkan kepada peserta.</p>
        <form action="{{ route('permohonan.pengesahan', $permohonan->id) }}" method="POST">
            @csrf @method('PATCH')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Keputusan <span class="text-red-500">*</span></label>
                <div class="flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="keputusan" value="Diluluskan" class="w-4 h-4 text-green-600" required>
                        <span class="text-green-700 font-semibold">Lulus</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="keputusan" value="Ditolak" class="w-4 h-4 text-red-600">
                        <span class="text-red-700 font-semibold">Tidak Lulus</span>
                    </label>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ulasan</label>
                <textarea name="ulasan" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-amber-400 outline-none" placeholder="Masukkan ulasan atau sebab keputusan..."></textarea>
                <p class="text-xs text-gray-400 mt-1">Wajib diisi jika memilih Tidak Lulus.</p>
            </div>
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="document.getElementById('modal-pengesahan').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 text-sm">Simpan Keputusan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');
    const activeTabClasses = @json(explode(' ', $detailTheme['tabActive']));

    function showTab(index) {
        tabContents.forEach(content => content.classList.add('hidden'));
        tabs.forEach(tab => {
            activeTabClasses.forEach(className => tab.classList.remove(className));
            tab.classList.remove('text-white');
            tab.classList.add('bg-gray-200', 'text-gray-700');
        });

        tabContents[index].classList.remove('hidden');
        activeTabClasses.forEach(className => tabs[index].classList.add(className));
        tabs[index].classList.add('text-white');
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
