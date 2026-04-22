@extends('layouts.app')

@section('extra_css')
    @include('permohonan._supporting_documents_styles')
    @include('permohonan._form_wizard_styles')
@endsection

@section('content')
@php
    $canEditApplication = $permohonan->status === 'Draf' || $permohonan->is_initial_application_rework;
@endphp
<div class="container mx-auto px-4 py-6 permohonan-form-page">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Edit Permohonan - POC PQC</h1>
    </div>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
            <h3 class="text-red-800 font-semibold mb-2">Sila betulkan kesilapan berikut:</h3>
            <ul class="list-disc list-inside text-red-700 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (! $canEditApplication)
        <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <h3 class="text-yellow-800 font-semibold mb-2">⚠️ Permohonan Terkunci</h3>
            <p class="text-yellow-700 text-sm">Permohonan anda yang berstatus "{{ $permohonan->status === 'Baru' ? 'Telah Dihantar' : ($permohonan->status === 'Sedang Diproses' ? 'Sedang Diproses' : $permohonan->status) }}" tidak boleh diubah. Anda hanya boleh melihat butiran permohonan anda.</p>
        </div>
    @endif

    <form action="{{ route('permohonan.update', $permohonan->id) }}" method="POST" enctype="multipart/form-data" class="permohonan-form-wizard bg-white rounded-lg shadow-lg overflow-hidden">
        @csrf
        @method('PATCH')

        <!-- Progress Bar -->
        <div class="bg-gradient-to-r from-blue-700 to-indigo-900 px-6 py-4">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-white font-semibold">Progres Borang</h2>
                <span class="text-blue-100 text-sm font-medium">Langkah <span id="currentTab">1</span> dari 6</span>
            </div>
            <div class="w-full bg-slate-900/30 rounded-full h-2">
                <div id="progressBar" class="bg-white h-2 rounded-full transition-all duration-300" style="width: 16.67%"></div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="border-b border-gray-200 bg-gray-50 overflow-x-auto">
            <div class="flex gap-2 min-w-min px-4 py-2" role="tablist">
                <button type="button" role="tab" data-tab="maklumat-permohonan" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap bg-blue-700 text-white active" aria-selected="true">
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
                <button type="button" role="tab" data-tab="dokumen" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap bg-gray-200 text-gray-700 hover:bg-gray-300" aria-selected="false">
                    Dokumen Sokongan
                </button>
                <button type="button" role="tab" data-tab="pengesahan" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap bg-gray-200 text-gray-700 hover:bg-gray-300" aria-selected="false">
                    Pengesahan
                </button>
            </div>
        </div>

        <!-- Tab Contents -->
        <div class="p-6">
            <!-- Tab 1: Maklumat Asas -->
            <div id="maklumat-permohonan" class="tab-content">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Maklumat Permohonan</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Syarikat *</label>
                        <input type="text" name="nama_syarikat" value="{{ auth()->user()->company_name }}" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-700 cursor-not-allowed">
                        <p class="text-xs text-gray-500 mt-1">Dari profil syarikat anda</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">No. Pendaftaran Syarikat (SSM) *</label>
                        <input type="text" name="no_pendaftaran_syarikat" value="{{ auth()->user()->no_ssm }}" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-700 cursor-not-allowed">
                        <p class="text-xs text-gray-500 mt-1">Dari profil syarikat anda</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6" {{ ! $canEditApplication ? 'disabled' : '' }}>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Penubuhan Syarikat *</label>
                        <input type="number" name="tahun_penubuhan" value="{{ old('tahun_penubuhan', $permohonan->tahun_penubuhan) }}" min="1900" max="{{ date('Y') }}" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Syarikat *</label>
                        <select name="kategori_syarikat" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach (['Bumiputera', 'GLC', 'Akademik', 'Badan Berkanun', 'Agensi Kerajaan', 'Lain-lain'] as $kategori)
                                <option value="{{ $kategori }}" {{ old('kategori_syarikat', $permohonan->kategori_syarikat) === $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bidang Perniagaan *</label>
                    <input type="text" name="bidang_perniagaan" value="{{ old('bidang_perniagaan', $permohonan->bidang_perniagaan) }}" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Syarikat (Berdaftar) *</label>
                    <textarea name="alamat_syarikat" rows="3" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">{{ old('alamat_syarikat', $permohonan->alamat_syarikat) }}</textarea>
                </div>

                <div class="border-t-2 pt-6 mt-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Maklumat Ketua Projek</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama *</label>
                        <input type="text" name="ketua_nama" value="{{ old('ketua_nama', $permohonan->ketua_nama) }}" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">No. KP *</label>
                        <input type="text" name="ketua_nokp" maxlength="12" value="{{ old('ketua_nokp', $permohonan->ketua_nokp) }}" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jawatan *</label>
                        <input type="text" name="ketua_jawatan" value="{{ old('ketua_jawatan', $permohonan->ketua_jawatan) }}" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">E-mel *</label>
                        <input type="email" name="ketua_emel" value="{{ old('ketua_emel', $permohonan->ketua_emel) }}" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">No. Telefon (Pejabat)*</label>
                        <input type="text" name="ketua_telefon" value="{{ old('ketua_telefon', $permohonan->ketua_telefon) }}" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">No. Telefon (Bimbit)*</label>
                        <input type="text" name="ketua_hp" value="{{ old('ketua_hp', $permohonan->ketua_hp) }}" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                    </div>
                </div>

                <div class="border-t-2 pt-6 mt-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Maklumat Ahli Projek</h3>
                <p class="text-gray-600 mb-6">Sila masukkan maklumat ahli projek. Anda boleh menambah lebih dari satu ahli.</p>

                <div id="ahliContainer" class="space-y-6 mb-6">
                    @php
                        $ahlis = $permohonan->ahliProjek ?? [];
                    @endphp
                    @forelse($ahlis as $index => $ahli)
                        <div class="ahli-item bg-gray-50 p-6 rounded-lg border border-gray-200">
                            <div class="flex justify-between items-center mb-4">
                                <h4 class="text-lg font-semibold text-gray-900">Ahli Projek #{{ $index + 1 }}</h4>
                                <button type="button" class="remove-ahli p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition" {{ ! $canEditApplication ? 'disabled' : '' }} title="Buang">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                                    <input type="text" name="ahli_nama[]" value="{{ $ahli->nama }}" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">No. KP</label>
                                    <input type="text" name="ahli_nokp[]" maxlength="12" value="{{ $ahli->nokp }}" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Jawatan</label>
                                    <input type="text" name="ahli_jawatan[]" value="{{ $ahli->jawatan }}" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">E-mel</label>
                                    <input type="email" name="ahli_emel[]" value="{{ $ahli->emel }}" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">No. H/P</label>
                                    <input type="text" name="ahli_hp[]" value="{{ $ahli->hp }}" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                                </div>
                            </div>

                            {{-- CV field --}}
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">CV (PDF, maks 5MB)</label>
                                @php
                                    $cvFilename = $ahli->cv_path ? basename($ahli->cv_path) : null;
                                @endphp
                                @if($ahli->cv_path)
                                    <div class="mb-2">
                                        <a href="{{ route('permohonan.ahli-cv', [$permohonan, $ahli]) }}" target="_blank"
                                           class="inline-flex items-center gap-1 text-sm text-blue-600 hover:underline">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            Lihat CV Semasa
                                        </a>
                                    </div>
                                @endif
                                <input type="hidden" name="ahli_cv_existing[]" value="{{ $ahli->cv_path }}">
                                @if($canEditApplication)
                                    <div class="cv-file-picker w-full rounded-lg border border-gray-300 px-3 py-2 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-transparent">
                                        <input type="file" name="ahli_cv[]" accept=".pdf" class="sr-only" data-role="cv-file-input">
                                        <label class="cv-file-trigger" data-role="cv-file-trigger">Choose File</label>
                                        <span class="cv-file-name truncate text-sm text-gray-500" data-role="cv-file-name">{{ $cvFilename ?? 'No file chosen' }}</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin tukar CV.</p>
                                @else
                                    <p class="text-xs text-gray-400 mt-1">CV tidak boleh ditukar kerana permohonan sedang terkunci.</p>
                                @endif
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>

                <button type="button" id="tambahAhliBtn" {{ ! $canEditApplication ? 'disabled' : '' }} class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 {{ ! $canEditApplication ? 'opacity-50 cursor-not-allowed' : '' }}">
                    + Tambah Ahli Projek
                </button>
                </div>
            </div>
            </div>

            <!-- Tab 2: Latar Belakang -->
            <div id="latar-belakang" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Latar Belakang & Kepakaran Syarikat</h2>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pengalaman & Latar Belakang</label>
                    <textarea name="pengalaman_teknologi_kuantum" rows="6" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">{{ old('pengalaman_teknologi_kuantum', $permohonan->pengalaman_teknologi_kuantum) }}</textarea>
                </div>

                <label class="block text-sm font-medium text-gray-700 mb-4">Tempoh penglibatan syarikat dalam Kriptografi / Keselamatan Siber</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="tarikh_penglibatan_mula" class="text-sm font-medium text-gray-700 mb-2 block">Tarikh Mula Penglibatan</label>
                        <input type="date" id="tarikh_penglibatan_mula" name="tarikh_penglibatan_mula" value="{{ old('tarikh_penglibatan_mula') }}" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700 mb-2 block">Tempoh Penglibatan</label>
                        <div class="flex gap-2">
                            <div class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg bg-gray-100 flex flex-col items-center justify-center {{ ! $canEditApplication ? 'opacity-60' : '' }}">
                                <span id="tempoh_tahun_display" class="text-2xl font-bold text-gray-800">{{ old('tempoh_tahun_penglibatan', floor($permohonan->tahun_penglibatan)) ?? 0 }}</span>
                                <span class="text-xs font-medium text-gray-600 mt-0.5">Tahun</span>
                            </div>
                            <div class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg bg-gray-100 flex flex-col items-center justify-center {{ ! $canEditApplication ? 'opacity-60' : '' }}">
                                <span id="tempoh_bulan_display" class="text-2xl font-bold text-gray-800">{{ old('tempoh_bulan_penglibatan', floor($permohonan->bulan_penglibatan)) ?? 0 }}</span>
                                <span class="text-xs font-medium text-gray-600 mt-0.5">Bulan</span>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="tempoh_tahun_penglibatan" name="tempoh_tahun_penglibatan" value="{{ old('tempoh_tahun_penglibatan', floor($permohonan->tahun_penglibatan)) }}">
                <input type="hidden" id="tempoh_bulan_penglibatan" name="tempoh_bulan_penglibatan" value="{{ old('tempoh_bulan_penglibatan', floor($permohonan->bulan_penglibatan)) }}">
                <input type="hidden" id="tahun_bulan_penglibatan" name="tahun_bulan_penglibatan" value="{{ old('tahun_bulan_penglibatan', floor($permohonan->tahun_penglibatan) . '/' . floor($permohonan->bulan_penglibatan)) }}">
                
                <script>
                    function calculateTempohPenglibatan() {
                        const tarichMula = document.getElementById('tarikh_penglibatan_mula').value;
                        if (!tarichMula) return;
                        
                        const startDate = new Date(tarichMula);
                        const today = new Date();
                        
                        let tahun = today.getFullYear() - startDate.getFullYear();
                        let bulan = today.getMonth() - startDate.getMonth();
                        
                        if (bulan < 0) {
                            tahun--;
                            bulan += 12;
                        }
                        
                        document.getElementById('tempoh_tahun_display').textContent = tahun;
                        document.getElementById('tempoh_bulan_display').textContent = bulan;
                        document.getElementById('tempoh_tahun_penglibatan').value = tahun;
                        document.getElementById('tempoh_bulan_penglibatan').value = bulan;
                        document.getElementById('tahun_bulan_penglibatan').value = tahun + '/' + bulan;
                    }
                    
                    document.getElementById('tarikh_penglibatan_mula').addEventListener('change', calculateTempohPenglibatan);
                    document.addEventListener('DOMContentLoaded', calculateTempohPenglibatan);
                </script>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pengalaman dalam Bidang Teknologi Kuantum</label>
                    <p class="text-xs text-gray-600 mb-4">Penglibatan Projek berkaitan Kriptografi / Keselamatan Siber</p>
                    @php
                        $oldProjectYears = old('tahun_penglibatan');
                        $oldProjectNames = old('nama_projek');
                        $oldProjectStatuses = old('status_projek');

                        if (is_array($oldProjectYears) || is_array($oldProjectNames) || is_array($oldProjectStatuses)) {
                            $projectRowCount = max(count($oldProjectYears ?? []), count($oldProjectNames ?? []), count($oldProjectStatuses ?? []), 1);
                            $projects = [];

                            for ($i = 0; $i < $projectRowCount; $i++) {
                                $projects[] = [
                                    'tahun' => ($oldProjectYears ?? [])[$i] ?? '',
                                    'nama' => ($oldProjectNames ?? [])[$i] ?? '',
                                    'status' => ($oldProjectStatuses ?? [])[$i] ?? '',
                                ];
                            }
                        } else {
                            $projects = is_array($permohonan->projects_data)
                                ? $permohonan->projects_data
                                : (json_decode($permohonan->projects_data ?? '[]', true) ?? []);
                        }

                        if (empty($projects)) {
                            $projects = [[
                                'tahun' => '',
                                'nama' => '',
                                'status' => '',
                            ]];
                        }
                    @endphp

                    <div class="overflow-x-auto border border-gray-300 rounded-lg">
                        <table class="w-full">
                            <thead class="bg-gray-100 border-b border-gray-300">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 w-28">Tahun</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 flex-1">Nama Projek</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 w-40">Status</th>
                                    <th class="px-4 py-3 text-center text-sm font-medium text-gray-700 w-16"></th>
                                </tr>
                            </thead>
                            <tbody id="projekContainer">
                                @forelse($projects as $project)
                                    <tr class="projek-item border-b border-gray-200 hover:bg-gray-50">
                                        <td class="px-4 py-3"><input type="text" name="tahun_penglibatan[]" placeholder="Tahun" value="{{ $project['tahun'] ?? '' }}" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-24 min-w-[6rem] px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}"></td>
                                        <td class="px-4 py-3"><input type="text" name="nama_projek[]" placeholder="Nama Projek" value="{{ $project['nama'] ?? '' }}" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}"></td>
                                        <td class="px-4 py-3"><select name="status_projek[]" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                                            <option value="">Pilih Status</option>
                                            <option value="Aktif" {{ ($project['status'] ?? '') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="Tidak Aktif" {{ ($project['status'] ?? '') === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                            <option value="Selesai" {{ ($project['status'] ?? '') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select></td>
                                        <td class="px-4 py-3 text-center"><button type="button" class="remove-projek px-3 py-1 text-red-600 hover:text-red-800 font-medium text-sm {{ ! $canEditApplication ? 'opacity-50 cursor-not-allowed' : '' }}" {{ count($projects) <= 1 ? 'style=display:none' : '' }} {{ ! $canEditApplication ? 'disabled' : '' }}>Buang</button></td>
                                    </tr>
                                @empty
                                    <tr class="projek-item border-b border-gray-200 hover:bg-gray-50">
                                        <td class="px-4 py-3"><input type="text" name="tahun_penglibatan[]" placeholder="Tahun" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-24 min-w-[6rem] px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}"></td>
                                        <td class="px-4 py-3"><input type="text" name="nama_projek[]" placeholder="Nama Projek" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}"></td>
                                        <td class="px-4 py-3"><select name="status_projek[]" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                                            <option value="">Pilih Status</option>
                                            <option value="Aktif">Aktif</option>
                                            <option value="Tidak Aktif">Tidak Aktif</option>
                                            <option value="Selesai">Selesai</option>
                                        </select></td>
                                        <td class="px-4 py-3 text-center"><button type="button" class="remove-projek px-3 py-1 text-red-600 hover:text-red-800 font-medium text-sm {{ ! $canEditApplication ? 'opacity-50 cursor-not-allowed' : '' }}" style="display: none;" {{ ! $canEditApplication ? 'disabled' : '' }}>Buang</button></td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <button type="button" id="tambahProjekBtn" {{ ! $canEditApplication ? 'disabled' : '' }} class="mt-3 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium text-sm {{ ! $canEditApplication ? 'opacity-50 cursor-not-allowed' : '' }}">
                        + Tambah Baris Projek
                    </button>
                </div>
            </div>

            <!-- Tab 3: Cadangan Teknologi -->
            <div id="cadangan-teknologi" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Maklumat Umum Cadangan Teknologi POC PQC</h2>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tajuk Cadangan POC PQC *</label>
                    <input type="text" name="tajuk_cadangan" value="{{ old('tajuk_cadangan', $permohonan->tajuk_cadangan) }}" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tahap TRL *</label>
                        <select name="tahap_trl" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                            <option value="">-- Pilih Tahap TRL --</option>
                            @foreach ($tahapTRL as $trlValue => $trlLabel)
                                <option value="{{ $trlValue }}" {{ old('tahap_trl', $permohonan->tahap_trl) === $trlValue ? 'selected' : '' }}>{{ $trlLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Skop Projek *</label>
                        @php
                            $selectedSkop = old('skop_projek', $permohonan->skop_projek ?? []);
                            $legacySkop = array_values(array_diff($selectedSkop, $skopProjek));
                        @endphp
                        @if (!empty($legacySkop))
                            <div class="mb-3 rounded-lg border border-yellow-200 bg-yellow-50 p-3 text-sm text-yellow-800">
                                Rekod ini menggunakan skop projek lama. Sila pilih semula skop projek berdasarkan templat borang terkini.
                            </div>
                        @endif
                        <div class="space-y-3 rounded-lg border border-gray-300 p-4 {{ ! $canEditApplication ? 'bg-gray-50' : '' }}">
                            @foreach ($skopProjek as $skop)
                                <label class="flex items-start gap-3 text-sm text-gray-800 {{ ! $canEditApplication ? 'cursor-not-allowed opacity-80' : '' }}">
                                    <input type="checkbox" name="skop_projek[]" value="{{ $skop }}" {{ in_array($skop, $selectedSkop, true) ? 'checked' : '' }} {{ ! $canEditApplication ? 'disabled' : '' }} class="mt-1 h-4 w-4 rounded border-gray-300 text-blue-700 focus:ring-blue-500 {{ ! $canEditApplication ? 'cursor-not-allowed' : '' }}">
                                    <span>{{ $skop }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('skop_projek')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        @error('skop_projek.*')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Objektif Projek *</label>
                    <textarea name="objektif_projek" rows="4" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">{{ old('objektif_projek', $permohonan->objektif_projek) }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hasil Yang Dijangka *</label>
                    <textarea name="hasil_dijangka" rows="4" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">{{ old('hasil_dijangka', $permohonan->hasil_dijangka) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Cadangan *</label>
                    <select name="kategori_cadangan" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                        <option value="">-- Pilih Kategori Cadangan --</option>
                        @foreach ($kategoriCadangan as $kategori)
                            <option value="{{ $kategori }}" {{ old('kategori_cadangan', $permohonan->kategori_cadangan) === $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Tab 4: Sumber & Keperluan -->
            <div id="sumber-keperluan" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Sumber dan Keperluan Projek</h2>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Perlukan Geran? *</label>
                    <div class="flex gap-6">
                        <label class="flex items-center">
                            <input type="radio" name="perlukan_geran" value="1" {{ old('perlukan_geran', $permohonan->perlukan_geran) == 1 ? 'checked' : '' }} {{ ! $canEditApplication ? 'disabled' : '' }} class="w-4 h-4">
                            <span class="ml-3">Ya</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="perlukan_geran" value="0" {{ old('perlukan_geran', $permohonan->perlukan_geran) == 0 ? 'checked' : '' }} {{ ! $canEditApplication ? 'disabled' : '' }} class="w-4 h-4">
                            <span class="ml-3">Tidak</span>
                        </label>
                    </div>
                </div>

                <div id="jumlah_geran_div" class="mb-6" style="display: {{ $permohonan->perlukan_geran ? 'block' : 'none' }};">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Geran Yang Dipohon (RM)</label>
                    <input type="number" name="jumlah_geran" step="0.01" min="0" value="{{ old('jumlah_geran', $permohonan->jumlah_geran) }}" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sumber Tambahan / Sokongan</label>
                    <p class="text-xs text-gray-600 mb-2">Sumber kewangan atau teknikal lain seperti rakan kongsi, geran lain, dsb</p>
                    <textarea name="sumber_sokongan" rows="3" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">{{ old('sumber_sokongan', $permohonan->sumber_sokongan) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keperluan Khas</label>
                    <p class="text-xs text-gray-600 mb-2">Peralatan / Kemudahan Makmal / Akses Khusus / dll</p>
                    <textarea name="keperluan_khas" rows="3" {{ ! $canEditApplication ? 'disabled' : '' }} class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">{{ old('keperluan_khas', $permohonan->keperluan_khas) }}</textarea>
                </div>
            </div>

            <!-- Tab 5: Dokumen Sokongan -->
            <div id="dokumen" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Dokumen Sokongan</h2>
                <p class="text-gray-600 mb-6">Lihat dokumen semasa atau muat naik semula fail PDF jika permohonan masih boleh dikemaskini.</p>

                @php
                    $supportingDocuments = [
                        ['field' => 'dokumen_profil_syarikat', 'label' => 'Profil Syarikat', 'required' => false, 'current_path' => $permohonan->dokumen_profil_syarikat],
                        ['field' => 'dokumen_ssm', 'label' => 'Salinan Pendaftaran Syarikat SSM', 'required' => false, 'current_path' => $permohonan->dokumen_ssm],
                        ['field' => 'dokumen_cadangan_penuh', 'label' => 'Kertas Cadangan Penuh', 'required' => false, 'current_path' => $permohonan->dokumen_cadangan_penuh],
                        ['field' => 'dokumen_garis_masa', 'label' => 'Garis Masa Pelaksanaan Projek', 'required' => false, 'current_path' => $permohonan->dokumen_garis_masa],
                        ['field' => 'dokumen_jadual_perancangan', 'label' => 'Jadual Perancangan Projek', 'required' => true, 'current_path' => $permohonan->dokumen_jadual_perancangan],
                    ];
                @endphp

                @include('permohonan._supporting_documents_cards', [
                    'supportingDocuments' => $supportingDocuments,
                    'permohonan' => $permohonan,
                    'isEditable' => $canEditApplication,
                    'themeStart' => '#1e3a8a',
                    'themeEnd' => '#172554',
                    'themeAccent' => '#1d4ed8',
                    'themeSoft' => '#dbeafe',
                    'themeSoftBorder' => '#93c5fd',
                    'themeAccentRgb' => '29, 78, 216',
                ])
            </div>

            <!-- Tab 6: Pengesahan -->
            <div id="pengesahan" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Perakuan dan Pengesahan</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Penandatangan *</label>
                        <input type="text" name="nama_penandatangan" value="{{ old('nama_penandatangan', $permohonan->nama_penandatangan) }}" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jawatan Penandatangan *</label>
                        <input type="text" name="jawatan_penandatangan" value="{{ old('jawatan_penandatangan', $permohonan->jawatan_penandatangan) }}" {{ ! $canEditApplication ? 'disabled' : '' }} required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                    </div>
                </div>

                <div class="mb-6">
                    <label for="tandatangan_digital" class="block text-sm font-medium text-gray-700 mb-2">Imej Cop Syarikat</label>
                    @php
                        $copFilename = $permohonan->tandatangan_digital ? basename($permohonan->tandatangan_digital) : null;
                    @endphp
                    @if ($permohonan->tandatangan_digital)
                        <div class="mb-4 rounded-lg border border-gray-200 bg-gray-50 p-4">
                            <p class="text-xs font-medium text-gray-500 mb-3">Cop syarikat semasa</p>
                            <img
                                src="{{ route('permohonan.dokumen.preview', [$permohonan, 'tandatangan_digital']) }}"
                                alt="Cop syarikat {{ $permohonan->nama_syarikat }}"
                                class="max-h-40 w-auto rounded-md border border-gray-200 bg-white object-contain"
                            >
                            <div class="mt-3 flex flex-wrap gap-2">
                                <a href="{{ route('permohonan.dokumen.preview', [$permohonan, 'tandatangan_digital']) }}" target="_blank" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    Lihat Cop Syarikat
                                </a>
                                <a href="{{ route('permohonan.dokumen.download', [$permohonan, 'tandatangan_digital']) }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                    Muat Turun
                                </a>
                            </div>
                        </div>
                    @else
                        <p class="text-sm text-gray-500 mb-3">Tiada cop syarikat dimuat naik lagi.</p>
                    @endif

                    <div class="cv-file-picker w-full rounded-lg border border-gray-300 px-3 py-2 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-transparent {{ ! $canEditApplication ? 'bg-gray-100 cursor-not-allowed' : '' }}">
                        <input type="file" id="tandatangan_digital" name="tandatangan_digital" accept="image/*" {{ ! $canEditApplication ? 'disabled' : '' }} class="sr-only" data-role="cop-file-input">
                        <label class="cv-file-trigger {{ ! $canEditApplication ? 'opacity-50 pointer-events-none' : '' }}" data-role="cop-file-trigger" for="tandatangan_digital">Choose File</label>
                        <span class="cv-file-name truncate text-sm text-gray-500" data-role="cop-file-name">{{ $copFilename ?? 'No file chosen' }}</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Pilih fail baharu jika anda ingin menggantikan cop syarikat sedia ada.</p>
                </div>

                <label class="block bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 cursor-pointer hover:bg-blue-100 transition">
                    <div class="flex items-start">
                        <input type="checkbox" name="pernyataan_kebenaran" value="1" required {{ ! $canEditApplication ? 'disabled' : '' }} class="w-4 h-4 text-blue-600 mt-1 flex-shrink-0">
                        <p class="text-sm text-blue-900 ml-3">
                            <strong>Pernyataan Kebenaran:</strong> Saya mengakui mengesahkan bahawa semua maklumat yang diberikan adalah benar. Saya bersetuju untuk mematuhi semua syarat dan peraturan yang ditetapkan oleh pihak PTPKM ke atas penerima geran ini.
                        </p>
                    </div>
                </label>



                <p class="text-xs text-gray-600">Kami akan memastikan semua data yang dikemukakan disimpan dengan selamat dan dilindungi.</p>
            </div>
        </div>

        <!-- Form Navigation Buttons -->
        <div class="border-t border-gray-200 px-6 py-4 bg-gray-50 flex justify-end items-center gap-3">
                <button type="button" id="prevBtn" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 hidden">
                    ← Sebelumnya
                </button>
                <button type="button" id="nextBtn" class="px-4 py-2 bg-gradient-to-r from-blue-700 to-indigo-900 text-white rounded-lg hover:from-blue-800 hover:to-indigo-950 shadow-sm transition-colors">
                    Seterusnya →
                </button>
            <div id="finalActions" class="hidden flex items-center gap-3">
                <button type="submit" id="saveBtn" name="submit_action" value="simpan" formnovalidate class="px-6 py-2 bg-gradient-to-r from-blue-700 to-indigo-900 text-white rounded-lg hover:from-blue-800 hover:to-indigo-950 font-medium shadow-sm transition-colors" {{ ! $canEditApplication ? 'disabled' : '' }}>
                    Simpan
                </button>
                <button type="submit" id="submitBtn" name="submit_action" value="hantar" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium" onclick="return confirm('Anda pasti ingin menghantar permohonan ini? Selepas dihantar, maklumat tidak boleh diubah.');" {{ ! $canEditApplication ? 'disabled' : '' }}>
                    Hantar
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const finalActions = document.getElementById('finalActions');
    const deleteBtn = document.getElementById('deleteBtn');
    const progressBar = document.getElementById('progressBar');
    const currentTabSpan = document.getElementById('currentTab');
    const supportingDocCards = document.querySelectorAll('[data-supporting-doc-card]');
    const form = document.querySelector('form[action="{{ route('permohonan.update', $permohonan->id) }}"]');
    const submitBtn = document.getElementById('submitBtn');
    const tempohTahunInput = document.getElementById('tempoh_tahun_penglibatan');
    const tempohBulanInput = document.getElementById('tempoh_bulan_penglibatan');
    const tahunBulanCombinedInput = document.getElementById('tahun_bulan_penglibatan');
    let currentTab = 0;

    function bindCvFileInput(input) {
        if (!input) {
            return;
        }

        const picker = input.closest('.cv-file-picker');
        const fileName = picker?.querySelector('[data-role="cv-file-name"]');
        const trigger = picker?.querySelector('[data-role="cv-file-trigger"]');

        if (trigger) {
            const inputId = input.id || `cv-file-${Math.random().toString(36).slice(2, 10)}`;
            input.id = inputId;
            trigger.setAttribute('for', inputId);
        }

        input.addEventListener('change', function() {
            const file = input.files && input.files[0] ? input.files[0] : null;

            if (fileName) {
                fileName.textContent = file ? file.name : 'No file chosen';
            }
        });
    }

    function bindCopFileInput(input) {
        if (!input) {
            return;
        }

        const picker = input.closest('.cv-file-picker');
        const fileName = picker?.querySelector('[data-role="cop-file-name"]');
        const trigger = picker?.querySelector('[data-role="cop-file-trigger"]');

        if (trigger) {
            const inputId = input.id || `cop-file-${Math.random().toString(36).slice(2, 10)}`;
            input.id = inputId;
            trigger.setAttribute('for', inputId);
        }

        input.addEventListener('change', function() {
            const file = input.files && input.files[0] ? input.files[0] : null;

            if (fileName) {
                fileName.textContent = file ? file.name : 'No file chosen';
            }
        });
    }

    function syncTempohPenglibatan() {
        const tahun = (tempohTahunInput?.value || '').trim();
        const bulan = (tempohBulanInput?.value || '').trim();

        if (tahun && bulan) {
            tahunBulanCombinedInput.value = `${tahun}/${bulan}`;
        } else {
            tahunBulanCombinedInput.value = '';
        }
    }

    function updateSupportingDocumentsProgress() {
        const summary = document.getElementById('supporting-documents-summary');
        const percent = document.getElementById('supporting-documents-percent');
        const progress = document.getElementById('supporting-documents-progress-bar');

        if (!summary || !percent || !progress || supportingDocCards.length === 0) {
            return;
        }

        let completeCount = 0;
        supportingDocCards.forEach(function(card) {
            if (card.dataset.hasCurrent === '1') {
                completeCount += 1;
            }
        });

        const total = supportingDocCards.length;
        const progressPercent = total > 0 ? Math.round((completeCount / total) * 100) : 0;

        summary.textContent = completeCount + '/' + total + ' dokumen lengkap';
        percent.textContent = progressPercent + '%';
        progress.style.width = progressPercent + '%';
    }

    function bindSupportingDocumentCard(card) {
        const input = card.querySelector('[data-role="file-input"]');
        const fileName = card.querySelector('[data-role="file-name"]');
        const previewLink = card.querySelector('[data-role="preview-link"]');
        const statusBadge = card.querySelector('[data-role="status-badge"]');
        const statusPill = card.querySelector('[data-role="file-status-pill"]');
        const uploadPanel = card.querySelector('[data-role="upload-panel"]');

        if (!input) {
            return;
        }

        input.addEventListener('change', function () {
            const file = input.files && input.files[0] ? input.files[0] : null;

            if (!file) {
                return;
            }

            card.dataset.hasCurrent = '1';

            if (fileName) {
                fileName.textContent = file.name;
            }

            if (uploadPanel) {
                uploadPanel.classList.add('supporting-doc-upload-panel-active');
            }

            if (previewLink) {
                previewLink.href = URL.createObjectURL(file);
                previewLink.classList.remove('hidden');
            }

            if (statusBadge) {
                statusBadge.innerHTML = '<span class="inline-flex rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Sedia Dilihat</span>';
            }

            if (statusPill) {
                const now = new Date();
                const day = String(now.getDate()).padStart(2, '0');
                const month = String(now.getMonth() + 1).padStart(2, '0');
                const year = now.getFullYear();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');

                statusPill.textContent = 'Dimuat naik: ' + day + '/' + month + '/' + year + ' ' + hours + ':' + minutes;
                statusPill.className = 'mt-1 text-sm text-slate-500';
            }

            updateSupportingDocumentsProgress();
        });
    }

    function updateProgress() {
        const progress = ((currentTab + 1) / tabContents.length) * 100;
        progressBar.style.width = progress + '%';
        currentTabSpan.textContent = currentTab + 1;
    }

    function showTab(index) {
        if (index < 0 || index >= tabContents.length) return;

        tabContents.forEach(content => content.classList.add('hidden'));
        tabs.forEach(tab => {
            tab.classList.remove('bg-blue-700', 'text-white');
            tab.classList.add('bg-gray-200', 'text-gray-700');
        });

        tabContents[index].classList.remove('hidden');
        tabs[index].classList.add('bg-blue-700', 'text-white');
        tabs[index].classList.remove('bg-gray-200', 'text-gray-700');

        currentTab = index;
        updateProgress();

        prevBtn.classList.toggle('hidden', index === 0);
        nextBtn.classList.toggle('hidden', index === tabContents.length - 1);
        finalActions.classList.toggle('hidden', index !== tabContents.length - 1);

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', function() {
            showTab(index);
        });
    });

    prevBtn.addEventListener('click', function() {
        showTab(currentTab - 1);
    });

    nextBtn.addEventListener('click', function() {
        showTab(currentTab + 1);
    });

    submitBtn?.addEventListener('click', function(event) {
        syncTempohPenglibatan();

        if (form.checkValidity()) {
            return;
        }

        const firstInvalidField = form.querySelector(':invalid');
        if (!firstInvalidField) {
            return;
        }

        const invalidTab = firstInvalidField.closest('.tab-content');
        const invalidTabIndex = invalidTab ? Array.from(tabContents).indexOf(invalidTab) : -1;
        if (invalidTabIndex >= 0) {
            showTab(invalidTabIndex);
        }

        event.preventDefault();
        requestAnimationFrame(() => {
            firstInvalidField.reportValidity();
            firstInvalidField.focus({ preventScroll: true });
        });
    });

    deleteBtn?.addEventListener('click', function() {
        const confirmed = confirm('Anda pasti ingin memadam permohonan ini? Tindakan ini tidak boleh dibatalkan.');
        if (!confirmed) {
            return;
        }

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('permohonan.destroy', $permohonan->id) }}';

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';

        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';

        form.appendChild(csrf);
        form.appendChild(method);
        document.body.appendChild(form);
        form.submit();
    });

    // Add ahli projek
    const tambahAhliBtn = document.getElementById('tambahAhliBtn');
    const ahliContainer = document.getElementById('ahliContainer');

    tambahAhliBtn?.addEventListener('click', function(e) {
        e.preventDefault();
        const count = ahliContainer.children.length + 1;
        const html = `
            <div class="ahli-item bg-gray-50 p-6 rounded-lg border border-gray-200">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="text-lg font-semibold text-gray-900">Ahli Projek #${count}</h4>
                    <button type="button" class="remove-ahli p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition" title="Buang">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                        <input type="text" name="ahli_nama[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">No. KP</label>
                        <input type="text" name="ahli_nokp[]" maxlength="12" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jawatan</label>
                        <input type="text" name="ahli_jawatan[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">E-mel</label>
                        <input type="email" name="ahli_emel[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">No. H/P</label>
                        <input type="text" name="ahli_hp[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">CV (PDF, maks 5MB)</label>
                    <input type="hidden" name="ahli_cv_existing[]" value="">
                    <div class="cv-file-picker w-full rounded-lg border border-gray-300 px-3 py-2 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-transparent">
                        <input type="file" name="ahli_cv[]" accept=".pdf" class="sr-only" data-role="cv-file-input">
                        <label class="cv-file-trigger" data-role="cv-file-trigger">Choose File</label>
                        <span class="cv-file-name truncate text-sm text-gray-500" data-role="cv-file-name">No file chosen</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Muat naik CV ahli projek dalam format PDF.</p>
                </div>
            </div>
        `;
        ahliContainer.insertAdjacentHTML('beforeend', html);
        bindCvFileInput(ahliContainer.lastElementChild.querySelector('[data-role="cv-file-input"]'));
        ahliContainer.lastElementChild.querySelector('.remove-ahli').addEventListener('click', function(e) {
            e.preventDefault();
            this.closest('.ahli-item').remove();
        });
    });

    // Remove ahli
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-ahli')) {
            e.preventDefault();
            e.target.closest('.ahli-item').remove();
        }
    });

    // Add projek
    const tambahProjekBtn = document.getElementById('tambahProjekBtn');
    const projekContainer = document.getElementById('projekContainer');

    function updateProjekRemoveButtons() {
        const rows = projekContainer.querySelectorAll('.projek-item');
        const removeButtons = projekContainer.querySelectorAll('.remove-projek');
        removeButtons.forEach(btn => {
            btn.style.display = rows.length > 1 ? 'inline-block' : 'none';
        });
    }

    tambahProjekBtn?.addEventListener('click', function(e) {
        e.preventDefault();
        const newRow = document.createElement('tr');
        newRow.className = 'projek-item border-b border-gray-200 hover:bg-gray-50';
        newRow.innerHTML = `
            <td class="px-4 py-3"><input type="text" name="tahun_penglibatan[]" placeholder="Tahun" class="w-24 min-w-[6rem] px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"></td>
            <td class="px-4 py-3"><input type="text" name="nama_projek[]" placeholder="Nama Projek" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"></td>
            <td class="px-4 py-3"><select name="status_projek[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                <option value="">Pilih Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
                <option value="Selesai">Selesai</option>
            </select></td>
            <td class="px-4 py-3 text-center"><button type="button" class="remove-projek px-3 py-1 text-red-600 hover:text-red-800 font-medium text-sm">Buang</button></td>
        `;
        newRow.querySelector('.remove-projek').addEventListener('click', function(e) {
            e.preventDefault();
            newRow.remove();
            updateProjekRemoveButtons();
        });
        projekContainer.appendChild(newRow);
        updateProjekRemoveButtons();
    });

    // Remove projek
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-projek')) {
            e.preventDefault();
            e.target.closest('tr').remove();
            updateProjekRemoveButtons();
        }
    });

    updateProjekRemoveButtons();

    // Geran radio
    const geranRadios = document.querySelectorAll('input[name="perlukan_geran"]');
    const jumlahGeranDiv = document.getElementById('jumlah_geran_div');
    geranRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            jumlahGeranDiv.style.display = this.value === '1' ? 'block' : 'none';
        });
    });

    tempohTahunInput?.addEventListener('input', syncTempohPenglibatan);
    tempohBulanInput?.addEventListener('input', syncTempohPenglibatan);
    form?.addEventListener('submit', syncTempohPenglibatan);

    syncTempohPenglibatan();

    supportingDocCards.forEach(bindSupportingDocumentCard);
    document.querySelectorAll('[data-role="cv-file-input"]').forEach(bindCvFileInput);
    document.querySelectorAll('[data-role="cop-file-input"]').forEach(bindCopFileInput);
    updateSupportingDocumentsProgress();

    showTab(0);
});
</script>
@endsection



