@php
    $supportingDocuments = $supportingDocuments ?? [];
    $supportingUploadedCount = 0;
    foreach ($supportingDocuments as $supportingDoc) {
        if (!empty($supportingDoc['current_path'])) {
            $supportingUploadedCount++;
        }
    }
    $supportingTotal = count($supportingDocuments);
    $supportingProgressPercent = $supportingTotal > 0 ? round(($supportingUploadedCount / $supportingTotal) * 100) : 0;
@endphp

<div class="supporting-docs-shell space-y-6" style="--support-doc-start: {{ $themeStart ?? '#2563eb' }}; --support-doc-end: {{ $themeEnd ?? '#1d4ed8' }}; --support-doc-accent: {{ $themeAccent ?? '#2563eb' }}; --support-doc-soft: {{ $themeSoft ?? '#dbeafe' }}; --support-doc-soft-border: {{ $themeSoftBorder ?? '#bfdbfe' }}; --support-doc-accent-rgb: {{ $themeAccentRgb ?? '37, 99, 235' }};">
    <div class="supporting-docs-summary rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-5">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="supporting-doc-accent text-xs font-semibold uppercase tracking-[0.2em]">Progress Dokumen Sokongan</p>
                    <p id="supporting-documents-summary" class="mt-2 text-2xl font-bold text-slate-900">{{ $supportingUploadedCount }}/{{ $supportingTotal }} dokumen lengkap</p>
                    <p class="mt-2 text-sm text-slate-500">Muat naik atau kemas kini dokumen sokongan, kemudian gunakan butang Lihat untuk semak fail yang telah dipilih atau disimpan.</p>
                </div>
                <div id="supporting-documents-percent" class="supporting-doc-primary inline-flex items-center rounded-2xl px-4 py-2 text-lg font-semibold">{{ $supportingProgressPercent }}%</div>
            </div>

            <div class="supporting-doc-progress-track w-full rounded-full p-1">
                <div id="supporting-documents-progress-bar" class="supporting-doc-progress-bar h-3 rounded-full transition-all duration-300" style="width: {{ $supportingProgressPercent }}%"></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @foreach ($supportingDocuments as $doc)
            @php
                $hasCurrentFile = !empty($doc['current_path']);
                $currentFilename = $hasCurrentFile ? basename($doc['current_path']) : null;
            @endphp
            <div class="supporting-doc-card relative overflow-hidden rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm" data-supporting-doc-card data-field="{{ $doc['field'] }}" data-has-current="{{ $hasCurrentFile ? '1' : '0' }}">
                <div class="absolute inset-x-0 top-0 h-1 supporting-doc-progress-bar"></div>

                <div class="flex items-start justify-between gap-4">
                    <div class="space-y-3">
                        <div class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-600">
                            Dokumen {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-900">{{ $doc['label'] }}</h3>
                            <div class="mt-2 flex flex-wrap gap-2 text-xs text-slate-500">
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1">PDF sahaja</span>
                                @if (!empty($doc['required']))
                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-amber-700">Wajib</span>
                                @endif
                                @if ($hasCurrentFile)
                                    <span class="supporting-doc-soft-pill inline-flex items-center rounded-full px-3 py-1" data-role="file-status-pill">Telah dimuat naik</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-slate-600" data-role="file-status-pill">Belum dimuat naik</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div data-role="status-badge" class="shrink-0">
                        @if ($hasCurrentFile)
                            <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Sedia Dilihat</span>
                        @else
                            <span class="inline-flex rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700">Belum Muat Naik</span>
                        @endif
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ $hasCurrentFile ? route('permohonan.dokumen.preview', [$permohonan->id, $doc['field']]) : '#' }}" target="_blank" class="supporting-doc-outline inline-flex items-center rounded-2xl px-4 py-2.5 text-sm font-semibold transition {{ $hasCurrentFile ? '' : 'hidden' }}" data-role="preview-link">
                        Lihat Dokumen
                    </a>
                    @if ($hasCurrentFile)
                        <a href="{{ route('permohonan.dokumen.download', [$permohonan->id, $doc['field']]) }}" class="supporting-doc-primary inline-flex items-center rounded-2xl px-4 py-2.5 text-sm font-semibold transition">
                            Muat Turun
                        </a>
                    @endif
                </div>

                <div class="mt-6 border-t border-slate-200 pt-5">
                    @if ($isEditable)
                        <div data-role="upload-panel" class="supporting-doc-upload-panel rounded-[24px] border border-dashed border-slate-300 bg-slate-50 p-4">
                            <div class="flex items-start gap-4">
                                <div class="rounded-2xl bg-white p-3 text-slate-700 shadow-sm">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 16V4m0 0l-4 4m4-4l4 4M5 16v2a2 2 0 002 2h10a2 2 0 002-2v-2"></path>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <label for="{{ $doc['field'] }}" class="block text-sm font-semibold text-slate-900">{{ $hasCurrentFile ? 'Kemas kini dokumen' : 'Pilih fail untuk dimuat naik' }}</label>
                                    <p class="mt-1 text-xs leading-5 text-slate-500">{{ $hasCurrentFile ? 'Pilih fail PDF baharu jika anda ingin menggantikan dokumen sedia ada.' : 'Fail yang dipilih akan dihantar bersama permohonan semasa anda simpan atau hantar.' }}</p>
                                    <p class="mt-3 text-sm font-medium text-slate-700">{{ $hasCurrentFile ? 'Fail semasa' : 'Pilih fail untuk dimuat naik' }}</p>
                                </div>
                            </div>
                            <div class="supporting-doc-file-picker mt-4 rounded-2xl border border-slate-200 bg-white p-2.5">
                                <input id="{{ $doc['field'] }}" type="file" name="{{ $doc['field'] }}" accept=".pdf,application/pdf" {{ !empty($doc['required']) && !$hasCurrentFile ? 'required' : '' }} class="sr-only supporting-doc-upload-input" data-role="file-input">
                                <label for="{{ $doc['field'] }}" class="supporting-doc-file-trigger inline-flex cursor-pointer items-center rounded-full px-5 py-3 text-sm font-semibold text-white">
                                    Choose File
                                </label>
                                <span data-role="file-name" class="supporting-doc-file-name ml-4 inline-block max-w-[calc(100%-11rem)] truncate align-middle text-sm text-slate-500">{{ $hasCurrentFile ? $currentFilename : 'No file chosen' }}</span>
                            </div>
                        </div>
                    @else
                        <div class="rounded-[24px] border border-slate-200 bg-slate-50 px-4 py-4 text-sm text-slate-500">
                            Dokumen tidak boleh diubah kerana status permohonan bukan Draf.
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>