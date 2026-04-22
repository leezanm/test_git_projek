@extends('layouts.app')

@section('extra_css')
    @include('permohonan._supporting_documents_styles')
    @include('permohonan._form_wizard_styles')
@endsection

@section('content')
<div class="container mx-auto px-4 py-6 permohonan-form-page">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Borang Permohonan - POC PQC</h1>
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

    <form action="{{ route('permohonan.store') }}" method="POST" enctype="multipart/form-data" class="permohonan-form-wizard bg-white rounded-lg shadow-lg overflow-hidden">
        @csrf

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

        <!-- Tab Navigation - Horizontal Scrollable -->
        <div class="border-b border-gray-200 bg-gray-50 overflow-x-auto">
            <div class="flex gap-2 min-w-min px-4 py-2" role="tablist">
                <!-- Tab 1 -->
                <button type="button" role="tab" data-tab="maklumat-permohonan" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap
                    bg-blue-700 text-white active" aria-selected="true">
                    Maklumat Asas
                </button>

                <!-- Tab 2 -->
                <button type="button" role="tab" data-tab="latar-belakang" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap
                    bg-gray-200 text-gray-700 hover:bg-gray-300" aria-selected="false">
                    Latar Belakang
                </button>

                <!-- Tab 3 -->
                <button type="button" role="tab" data-tab="cadangan-teknologi" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap
                    bg-gray-200 text-gray-700 hover:bg-gray-300" aria-selected="false">
                    Cadangan Teknologi
                </button>

                <!-- Tab 4 -->
                <button type="button" role="tab" data-tab="sumber-keperluan" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap
                    bg-gray-200 text-gray-700 hover:bg-gray-300" aria-selected="false">
                    Sumber & Keperluan
                </button>

                <!-- Tab 5 -->
                <button type="button" role="tab" data-tab="dokumen" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap
                    bg-gray-200 text-gray-700 hover:bg-gray-300" aria-selected="false">
                    Dokumen Sokongan
                </button>

                <!-- Tab 6 -->
                <button type="button" role="tab" data-tab="pengesahan" class="tab-button px-4 py-3 rounded-t-lg font-medium transition-all duration-200 whitespace-nowrap
                    bg-gray-200 text-gray-700 hover:bg-gray-300" aria-selected="false">
                    Pengesahan
                </button>
            </div>
        </div>

        <!-- Tab Content -->
        <div class="p-8">
            <!-- Tab 1: Maklumat Permohonan -->
            <div id="maklumat-permohonan" class="tab-content block">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Maklumat Permohonan</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="nama_syarikat" class="block text-sm font-medium text-gray-700 mb-2">Nama Syarikat</label>
                        <input type="text" id="nama_syarikat" name="nama_syarikat" value="{{ auth()->user()->company_name }}" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-700 cursor-not-allowed">
                        <p class="text-xs text-gray-500 mt-1">Dari profil syarikat anda</p>
                    </div>
                    <div>
                        <label for="no_pendaftaran_syarikat" class="block text-sm font-medium text-gray-700 mb-2">No. Pendaftaran Syarikat (SSM)</label>
                        <input type="text" id="no_pendaftaran_syarikat" name="no_pendaftaran_syarikat" value="{{ auth()->user()->no_ssm }}" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-700 cursor-not-allowed">
                        <p class="text-xs text-gray-500 mt-1">Dari profil syarikat anda</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="tahun_penubuhan" class="block text-sm font-medium text-gray-700 mb-2">Tahun Penubuhan Syarikat *</label>
                        <input type="number" id="tahun_penubuhan" name="tahun_penubuhan" value="{{ old('tahun_penubuhan') }}" min="1900" max="{{ date('Y') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label for="kategori_syarikat" class="block text-sm font-medium text-gray-700 mb-2">Kategori Syarikat *</label>
                        <select id="kategori_syarikat" name="kategori_syarikat" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoriSyarikat as $kategori)
                                <option value="{{ $kategori }}" {{ old('kategori_syarikat') === $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="alamat_syarikat" class="block text-sm font-medium text-gray-700 mb-2">Alamat Syarikat (Berdaftar) *</label>
                    <textarea id="alamat_syarikat" name="alamat_syarikat" rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('alamat_syarikat') }}</textarea>
                </div>

                <div class="mb-6">
                    <label for="bidang_perniagaan" class="block text-sm font-medium text-gray-700 mb-2">Bidang Perniagaan *</label>
                    <input type="text" id="bidang_perniagaan" name="bidang_perniagaan" value="{{ old('bidang_perniagaan') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div class="border-t-2 pt-6 mt-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Maklumat Ketua Projek</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="ketua_nama" class="block text-sm font-medium text-gray-700 mb-2">Nama *</label>
                            <input type="text" id="ketua_nama" name="ketua_nama" value="{{ old('ketua_nama') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="ketua_nokp" class="block text-sm font-medium text-gray-700 mb-2">No. KP *</label>
                            <input type="text" id="ketua_nokp" name="ketua_nokp" value="{{ old('ketua_nokp') }}" required maxlength="12" inputmode="numeric" pattern="[0-9]*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="ketua_jawatan" class="block text-sm font-medium text-gray-700 mb-2">Jawatan *</label>
                            <input type="text" id="ketua_jawatan" name="ketua_jawatan" value="{{ old('ketua_jawatan') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="ketua_emel" class="block text-sm font-medium text-gray-700 mb-2">E-mel *</label>
                            <input type="email" id="ketua_emel" name="ketua_emel" value="{{ old('ketua_emel') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="ketua_telefon" class="block text-sm font-medium text-gray-700 mb-2">No. Telefon (Pejabat)*</label>
                            <input type="text" id="ketua_telefon" name="ketua_telefon" value="{{ old('ketua_telefon') }}" required inputmode="numeric" pattern="[0-9]*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="ketua_hp" class="block text-sm font-medium text-gray-700 mb-2">No. Telefon (Bimbit)*</label>
                            <input type="text" id="ketua_hp" name="ketua_hp" value="{{ old('ketua_hp') }}" required inputmode="numeric" pattern="[0-9]*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>
                </div>

                <div class="border-t-2 pt-6 mt-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Maklumat Ahli Projek</h3>
                    <p class="text-gray-600 mb-6">Sila masukkan maklumat ahli projek. Anda boleh menambah lebih dari satu ahli.</p>

                    <div id="ahli-container">
                        <div class="ahli-item bg-gray-50 p-6 rounded-lg mb-6 border border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Ahli Projek #1</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                                    <input type="text" name="ahli_nama[]" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">No. KP</label>
                                    <input type="text" name="ahli_nokp[]" maxlength="12" inputmode="numeric" pattern="[0-9]*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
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
                                    <input type="text" name="ahli_hp[]" inputmode="numeric" pattern="[0-9]*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">CV (PDF, maks 5MB)</label>
                                <div class="cv-file-picker w-full rounded-lg border border-gray-300 px-3 py-2 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-transparent">
                                    <input type="file" name="ahli_cv[]" accept=".pdf" class="sr-only" data-role="cv-file-input">
                                    <label class="cv-file-trigger" data-role="cv-file-trigger">Choose File</label>
                                    <span class="cv-file-name truncate text-sm text-gray-500" data-role="cv-file-name">No file chosen</span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Muat naik CV ahli projek dalam format PDF.</p>
                            </div>
                        </div>
                    </div>

                    <button type="button" id="tambah-ahli" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                        + Tambah Ahli Projek
                    </button>
                </div>
            </div>

            <!-- Tab 2: Latar Belakang Syarikat -->
            <div id="latar-belakang" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Latar Belakang & Kepakaran Syarikat</h2>

                <div class="mb-6">
                    <label for="pengalaman_teknologi_kuantum" class="block text-sm font-medium text-gray-700 mb-2">Pengalaman & Latar Belakang</label>
                    <textarea id="pengalaman_teknologi_kuantum" name="pengalaman_teknologi_kuantum" rows="6" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('pengalaman_teknologi_kuantum') }}</textarea>
                </div>

                <label class="block text-sm font-medium text-gray-700 mb-4">Tempoh penglibatan syarikat dalam Kriptografi / Keselamatan Siber</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="tarikh_penglibatan_mula" class="text-sm font-medium text-gray-700 mb-2 block">Tarikh Mula Penglibatan</label>
                        <input type="date" id="tarikh_penglibatan_mula" name="tarikh_penglibatan_mula" value="{{ old('tarikh_penglibatan_mula') }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700 mb-2 block">Tempoh Penglibatan</label>
                        <div class="flex gap-2">
                            <div class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg bg-gray-100 flex flex-col items-center justify-center">
                                <span id="tempoh_tahun_display" class="text-2xl font-bold text-gray-800">0</span>
                                <span class="text-xs font-medium text-gray-600 mt-0.5">Tahun</span>
                            </div>
                            <div class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg bg-gray-100 flex flex-col items-center justify-center">
                                <span id="tempoh_bulan_display" class="text-2xl font-bold text-gray-800">0</span>
                                <span class="text-xs font-medium text-gray-600 mt-0.5">Bulan</span>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="tempoh_tahun_penglibatan" name="tempoh_tahun_penglibatan" value="{{ old('tempoh_tahun_penglibatan') }}">
                <input type="hidden" id="tempoh_bulan_penglibatan" name="tempoh_bulan_penglibatan" value="{{ old('tempoh_bulan_penglibatan') }}">
                <input type="hidden" id="tahun_bulan_penglibatan" name="tahun_bulan_penglibatan" value="{{ old('tahun_bulan_penglibatan') }}">
                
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
                    <label for="pengalaman_teknologi_kuantum" class="block text-sm font-medium text-gray-700 mb-2">Pengalaman dalam Bidang Teknologi Kuantum</label>
                    <p class="text-xs text-gray-600 mb-4">Penglibatan Projek berkaitan Kriptografi / Keselamatan Siber</p>
                    @php
                        $oldProjectYears = old('tahun_penglibatan', []);
                        $oldProjectNames = old('nama_projek', []);
                        $oldProjectStatuses = old('status_projek', []);
                        $projectRowCount = max(count($oldProjectYears), count($oldProjectNames), count($oldProjectStatuses), 1);
                        $projectRows = [];

                        for ($i = 0; $i < $projectRowCount; $i++) {
                            $projectRows[] = [
                                'tahun' => $oldProjectYears[$i] ?? '',
                                'nama' => $oldProjectNames[$i] ?? '',
                                'status' => $oldProjectStatuses[$i] ?? '',
                            ];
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
                            <tbody id="projek-container">
                                @foreach ($projectRows as $projectRow)
                                    <tr class="projek-item border-b border-gray-200 hover:bg-gray-50">
                                        <td class="px-4 py-3"><input type="text" name="tahun_penglibatan[]" placeholder="Tahun" inputmode="numeric" pattern="\d+" value="{{ $projectRow['tahun'] }}" class="w-24 min-w-[6rem] px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"></td>
                                        <td class="px-4 py-3"><input type="text" name="nama_projek[]" placeholder="Nama Projek" value="{{ $projectRow['nama'] }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"></td>
                                        <td class="px-4 py-3">
                                            <select name="status_projek[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                                                <option value="">Pilih Status</option>
                                                <option value="Aktif" {{ $projectRow['status'] === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                <option value="Tidak Aktif" {{ $projectRow['status'] === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                                <option value="Selesai" {{ $projectRow['status'] === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                            </select>
                                        </td>
                                        <td class="px-4 py-3 text-center"><button type="button" class="remove-projek px-3 py-1 text-red-600 hover:text-red-800 font-medium text-sm" {{ count($projectRows) <= 1 ? 'style=display:none;' : '' }}>Buang</button></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <button type="button" id="tambah-projek" class="mt-3 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium text-sm">
                        + Tambah Baris Projek
                    </button>
                </div>
            </div>

            <!-- Tab 3: Cadangan Teknologi POC PQC -->
            <div id="cadangan-teknologi" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Maklumat Umum Cadangan Teknologi POC PQC</h2>

                <div class="mb-6">
                    <label for="tajuk_cadangan" class="block text-sm font-medium text-gray-700 mb-2">Tajuk Cadangan POC PQC *</label>
                    <input type="text" id="tajuk_cadangan" name="tajuk_cadangan" value="{{ old('tajuk_cadangan') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="tahap_trl" class="block text-sm font-medium text-gray-700 mb-2">Tahap TRL *</label>
                        <select id="tahap_trl" name="tahap_trl" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">-- Pilih Tahap TRL --</option>
                            @foreach ($tahapTRL as $trlValue => $trlLabel)
                                <option value="{{ $trlValue }}" {{ old('tahap_trl') === $trlValue ? 'selected' : '' }}>{{ $trlLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Skop Projek *</label>
                        <div class="space-y-3 rounded-lg border border-gray-300 p-4">
                            @foreach ($skopProjek as $skop)
                                <label class="flex items-start gap-3 text-sm text-gray-800">
                                    <input type="checkbox" name="skop_projek[]" value="{{ $skop }}" {{ in_array($skop, old('skop_projek', []), true) ? 'checked' : '' }} class="mt-1 h-4 w-4 rounded border-gray-300 text-blue-700 focus:ring-blue-500">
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
                    <label for="objektif_projek" class="block text-sm font-medium text-gray-700 mb-2">Objektif Projek *</label>
                    <textarea id="objektif_projek" name="objektif_projek" rows="4" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('objektif_projek') }}</textarea>
                </div>

                <div class="mb-6">
                    <label for="hasil_dijangka" class="block text-sm font-medium text-gray-700 mb-2">Hasil Yang Dijangka *</label>
                    <textarea id="hasil_dijangka" name="hasil_dijangka" rows="4" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('hasil_dijangka') }}</textarea>
                </div>

                <div class="mb-6">
                    <label for="kategori_cadangan" class="block text-sm font-medium text-gray-700 mb-2">Kategori Cadangan *</label>
                    <select id="kategori_cadangan" name="kategori_cadangan" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">-- Pilih Kategori Cadangan --</option>
                        @foreach ($kategoriCadangan as $kategori)
                            <option value="{{ $kategori }}" {{ old('kategori_cadangan') === $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Tab 4: Sumber dan Keperluan Projek -->
            <div id="sumber-keperluan" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Sumber dan Keperluan Projek</h2>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Perlukan Geran? *</label>
                    <div class="flex gap-4">
                        <label class="flex items-center">
                            <input type="radio" name="perlukan_geran" value="1" {{ old('perlukan_geran') === '1' ? 'checked' : '' }} class="w-4 h-4 text-blue-600">
                            <span class="ml-2 text-sm">Ya</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="perlukan_geran" value="0" {{ old('perlukan_geran') === '0' ? 'checked' : '' }} class="w-4 h-4 text-blue-600">
                            <span class="ml-2 text-sm">Tidak</span>
                        </label>
                    </div>
                </div>

                <div class="mb-6" id="jumlah_geran_div" style="display: none;">
                    <label for="jumlah_geran" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Geran Yang Dipohon (RM)</label>
                    <input type="number" id="jumlah_geran" name="jumlah_geran" value="{{ old('jumlah_geran') }}" step="0.01" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div class="mb-6">
                    <label for="sumber_sokongan" class="block text-sm font-medium text-gray-700 mb-2">Sumber Tambahan / Sokongan</label>
                    <p class="text-xs text-gray-600 mb-2">Sumber kewangan atau teknikal lain seperti rakan kongsi, geran lain, dsb</p>
                    <textarea id="sumber_sokongan" name="sumber_sokongan" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('sumber_sokongan') }}</textarea>
                </div>

                <div class="mb-6">
                    <label for="keperluan_khas" class="block text-sm font-medium text-gray-700 mb-2">Keperluan Khas</label>
                    <p class="text-xs text-gray-600 mb-2">Peralatan / Kemudahan Makmal / Akses Khusus / dll</p>
                    <textarea id="keperluan_khas" name="keperluan_khas" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('keperluan_khas') }}</textarea>
                </div>
            </div>

            <!-- Tab 5: Dokumen Sokongan -->
            <div id="dokumen" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Dokumen Sokongan</h2>
                <p class="text-gray-600 mb-6">Sila muat naik dokumen-dokumen berikut dalam format PDF. Kemajuan akan dikira secara langsung apabila anda memilih fail.</p>

                @php
                    $supportingDocuments = [
                        ['field' => 'dokumen_profil_syarikat', 'label' => 'Profil Syarikat', 'required' => false, 'current_path' => null],
                        ['field' => 'dokumen_ssm', 'label' => 'Salinan Pendaftaran Syarikat SSM', 'required' => false, 'current_path' => null],
                        ['field' => 'dokumen_cadangan_penuh', 'label' => 'Kertas Cadangan Penuh', 'required' => false, 'current_path' => null],
                        ['field' => 'dokumen_garis_masa', 'label' => 'Garis Masa Pelaksanaan Projek', 'required' => false, 'current_path' => null],
                        ['field' => 'dokumen_jadual_perancangan', 'label' => 'Jadual Perancangan Projek', 'required' => true, 'current_path' => null],
                    ];
                @endphp

                @include('permohonan._supporting_documents_cards', [
                    'supportingDocuments' => $supportingDocuments,
                    'permohonan' => null,
                    'isEditable' => true,
                    'themeStart' => '#1e3a8a',
                    'themeEnd' => '#172554',
                    'themeAccent' => '#1d4ed8',
                    'themeSoft' => '#dbeafe',
                    'themeSoftBorder' => '#93c5fd',
                    'themeAccentRgb' => '29, 78, 216',
                ])
            </div>

            <!-- Tab 6: Perakuan dan Pengesahan -->
            <div id="pengesahan" class="tab-content hidden">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Perakuan dan Pengesahan</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="nama_penandatangan" class="block text-sm font-medium text-gray-700 mb-2">Nama Penuh *</label>
                        <input type="text" id="nama_penandatangan" name="nama_penandatangan" value="{{ old('nama_penandatangan') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label for="jawatan_penandatangan" class="block text-sm font-medium text-gray-700 mb-2">Jawatan *</label>
                        <input type="text" id="jawatan_penandatangan" name="jawatan_penandatangan" value="{{ old('jawatan_penandatangan') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <div class="mb-6">
                    <label for="tandatangan_digital" class="block text-sm font-medium text-gray-700 mb-2">Imej Cop Syarikat</label>
                    <input type="file" id="tandatangan_digital" name="tandatangan_digital" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <label class="block bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 cursor-pointer hover:bg-blue-100 transition">
                    <div class="flex items-start">
                        <input type="checkbox" name="pernyataan_kebenaran" value="1" required class="w-4 h-4 text-blue-600 mt-1 flex-shrink-0">
                        <p class="text-sm text-blue-900 ml-3">
                            <strong>Pernyataan Kebenaran:</strong> Saya mengakui mengesahkan bahawa semua maklumat yang diberikan adalah benar. Saya bersetuju untuk mematuhi semua syarat dan peraturan yang ditetapkan oleh pihak PTPKM ke atas penerima geran ini.
                        </p>
                    </div>
                </label>

                <p class="text-xs text-gray-600 mt-2">Kami akan memastikan semua data yang dikemukakan disimpan dengan selamat dan dilindungi.</p>
            </div>

            <!-- Navigation Buttons -->
            <div class="flex justify-between mt-8 border-t pt-6">
                <button type="button" id="prev-btn" class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 font-medium hidden">
                    ← Sebelumnya
                </button>
                <button type="button" id="next-btn" class="ml-auto px-6 py-2 bg-gradient-to-r from-blue-700 to-indigo-900 text-white rounded-lg hover:from-blue-800 hover:to-indigo-950 font-medium shadow-sm transition-colors">
                    Seterusnya →
                </button>
                <div id="final-actions" class="hidden flex items-center gap-3">
                    <button type="submit" id="save-btn" name="submit_action" value="simpan" formnovalidate class="px-6 py-2 bg-gradient-to-r from-blue-700 to-indigo-900 text-white rounded-lg hover:from-blue-800 hover:to-indigo-950 font-medium shadow-sm transition-colors">
                        Simpan
                    </button>
                    <button type="submit" id="submit-btn" name="submit_action" value="hantar" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium" onclick="return confirm('Anda pasti ingin menghantar permohonan ini? Selepas dihantar, maklumat utama tidak boleh diubah.');">
                        Hantar
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('[role="tab"]');
    const tabContents = document.querySelectorAll('.tab-content');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const finalActions = document.getElementById('final-actions');
    const tambahAhliBtn = document.getElementById('tambah-ahli');
    const ahliContainer = document.getElementById('ahli-container');
    const tambahProjekBtn = document.getElementById('tambah-projek');
    const projekContainer = document.getElementById('projek-container');
    const currentTabSpan = document.getElementById('currentTab');
    const progressBar = document.getElementById('progressBar');
    const form = document.querySelector('form[action="{{ route('permohonan.store') }}"]');
    const submitBtn = document.getElementById('submit-btn');
    const tempohTahunInput = document.getElementById('tempoh_tahun_penglibatan');
    const tempohBulanInput = document.getElementById('tempoh_bulan_penglibatan');
    const tahunBulanCombinedInput = document.getElementById('tahun_bulan_penglibatan');
    let currentTab = 0;

    const supportingDocCards = document.querySelectorAll('[data-supporting-doc-card]');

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

    function syncTempohPenglibatan() {
        const tahun = (tempohTahunInput?.value || '').trim();
        const bulan = (tempohBulanInput?.value || '').trim();

        if (tahun && bulan) {
            tahunBulanCombinedInput.value = `${tahun}/${bulan}`;
        } else {
            tahunBulanCombinedInput.value = '';
        }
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
        nextBtn.classList.toggle('ml-auto', index === 0);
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

    tambahAhliBtn.addEventListener('click', function() {
        const count = ahliContainer.children.length + 1;
        const html = `
            <div class="ahli-item bg-gray-50 p-6 rounded-lg mb-6 border border-gray-200">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Ahli Projek #${count}</h3>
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
                        <input type="text" name="ahli_nokp[]" maxlength="12" inputmode="numeric" pattern="[0-9]*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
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
                        <input type="text" name="ahli_hp[]" inputmode="numeric" pattern="[0-9]*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">CV (PDF, maks 5MB)</label>
                    <div class="cv-file-picker w-full rounded-lg border border-gray-300 px-3 py-2 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-transparent">
                        <input type="file" name="ahli_cv[]" accept=".pdf" class="sr-only" data-role="cv-file-input">
                        <label class="cv-file-trigger" data-role="cv-file-trigger">Choose File</label>
                        <span class="cv-file-name truncate text-sm text-gray-500" data-role="cv-file-name">No file chosen</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Muat naik CV ahli projek dalam format PDF.</p>
                </div>


            </div>
        `;
        const newDiv = document.createElement('div');
        newDiv.innerHTML = html;
        ahliContainer.appendChild(newDiv);

        bindCvFileInput(newDiv.querySelector('[data-role="cv-file-input"]'));

        newDiv.querySelector('.remove-ahli').addEventListener('click', function(e) {
            e.preventDefault();
            newDiv.remove();
        });
    });

    // Function to update remove button visibility for projects
    function updateProjekRemoveButtons() {
        const removeButtons = projekContainer.querySelectorAll('.remove-projek');
        removeButtons.forEach((btn) => {
            btn.style.display = projekContainer.children.length > 1 ? 'block' : 'none';
        });
    }

    // Event listener untuk tambah projek
    tambahProjekBtn.addEventListener('click', function(e) {
        e.preventDefault();
        const newRow = document.createElement('tr');
        newRow.className = 'projek-item border-b border-gray-200 hover:bg-gray-50';
        newRow.innerHTML = `
            <td class="px-4 py-3"><input type="text" name="tahun_penglibatan[]" placeholder="Tahun" inputmode="numeric" pattern="\\d+" class="w-24 min-w-[6rem] px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"></td>
            <td class="px-4 py-3"><input type="text" name="nama_projek[]" placeholder="Nama Projek" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"></td>
            <td class="px-4 py-3"><select name="status_projek[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                <option value="">Pilih Status</option>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
                <option value="Selesai">Selesai</option>
            </select></td>
            <td class="px-4 py-3 text-center"><button type="button" class="remove-projek px-3 py-1 text-red-600 hover:text-red-800 font-medium text-sm" style="display: none;">Buang</button></td>
        `;

        newRow.querySelector('.remove-projek').addEventListener('click', function(e) {
            e.preventDefault();
            newRow.remove();
            updateProjekRemoveButtons();
        });

        projekContainer.appendChild(newRow);
        updateProjekRemoveButtons();
    });

    // Initialize remove button visibility for projects
    updateProjekRemoveButtons();

    // Event listener untuk radio buttons geran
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

    // Initialize combined value on load (including old input after validation errors)
    syncTempohPenglibatan();

    supportingDocCards.forEach(bindSupportingDocumentCard);
    document.querySelectorAll('[data-role="cv-file-input"]').forEach(bindCvFileInput);
    updateSupportingDocumentsProgress();

    showTab(0);
});
</script>
@endsection
