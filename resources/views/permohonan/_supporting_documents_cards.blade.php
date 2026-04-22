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
                $uploadedAtLabel = null;

                if ($hasCurrentFile && \Illuminate\Support\Facades\Storage::exists($doc['current_path'])) {
                    $uploadedAtLabel = 'Dimuat naik: '.\Illuminate\Support\Carbon::createFromTimestamp(
                        \Illuminate\Support\Facades\Storage::lastModified($doc['current_path'])
                    )->format('d/m/Y H:i');
                }
            @endphp
            <div class="supporting-doc-card rounded-[22px] border border-slate-200 bg-white p-4 shadow-sm" data-supporting-doc-card data-field="{{ $doc['field'] }}" data-has-current="{{ $hasCurrentFile ? '1' : '0' }}">

                {{-- Top row: name + badges + actions --}}
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-bold text-slate-900">{{ $doc['label'] }}</h3>
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-600">PDF SAHAJA</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-500 {{ $uploadedAtLabel ? '' : 'invisible' }}" data-role="file-status-pill">
                            {{ $uploadedAtLabel ?: 'Dimuat naik:' }}
                        </p>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-2 lg:justify-end">
                        <div data-role="status-badge" class="shrink-0">
                            @if ($hasCurrentFile)
                                <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Telah Dimuat Naik</span>
                            @else
                                <span class="inline-flex rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700">Belum Muat Naik</span>
                            @endif
                        </div>

                        <a href="{{ $hasCurrentFile ? route('permohonan.dokumen.preview', [$permohonan->id, $doc['field']]) : '#' }}" target="_blank"
                           class="supporting-doc-outline inline-flex items-center gap-1.5 rounded-2xl px-4 py-2.5 text-sm font-semibold transition {{ $hasCurrentFile ? '' : 'hidden' }}"
                           data-role="preview-link">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Lihat
                        </a>
                        @if ($hasCurrentFile)
                            <a href="{{ route('permohonan.dokumen.download', [$permohonan->id, $doc['field']]) }}"
                               class="supporting-doc-primary inline-flex items-center rounded-2xl px-4 py-2.5 text-sm font-semibold transition">
                                Muat Turun
                            </a>
                        @endif
                    </div>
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
                                    <label for="{{ $doc['field'] }}" class="block text-sm font-semibold text-slate-900">{{ $hasCurrentFile ? 'Muat naik semula dokumen' : 'Pilih fail untuk dimuat naik' }}</label>
                                    <div class="supporting-doc-file-picker mt-3 rounded-2xl border border-slate-200 bg-white p-2.5">
                                        <input id="{{ $doc['field'] }}" type="file" name="{{ $doc['field'] }}" accept=".pdf,application/pdf" {{ !empty($doc['required']) && !$hasCurrentFile ? 'required' : '' }} class="sr-only supporting-doc-upload-input" data-role="file-input">
                                        <label for="{{ $doc['field'] }}" class="supporting-doc-file-trigger inline-flex cursor-pointer items-center rounded-full px-5 py-3 text-sm font-semibold text-white">
                                            Choose File
                                        </label>
                                        <span data-role="file-name" class="supporting-doc-file-name ml-4 inline-block max-w-[calc(100%-11rem)] truncate align-middle text-sm text-slate-500">{{ $hasCurrentFile ? $currentFilename : 'No file chosen' }}</span>
                                    </div>
                                </div>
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
