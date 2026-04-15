@extends('layouts.app')

@section('title', 'Fasa Perjanjian - SP3-POC PQC')
@section('page_title', 'Fasa Perjanjian')

@section('content')
@php
    $participantDocs = $documents->where('required_uploader', 'participant');

    $participantUploaded = $participantDocs->filter(fn ($doc) => $doc->hasUpload())->count();
    $participantTotal = $participantDocs->count();

    $allParticipantUploaded = $participantTotal > 0 && $participantUploaded === $participantTotal;
    $participantSubmitted = !is_null($permohonan->perjanjian_submitted_at);

    $uploadedCount = $documents->filter(fn ($doc) => $doc->hasUpload())->count();
    $verifiedCount = $documents->where('verification_status', 'lulus')->count();
    $rejectedCount = $documents->where('verification_status', 'tolak')->count();

    $progressPercent = $participantTotal > 0 ? round(($participantUploaded / $participantTotal) * 100) : 0;
@endphp

<div class="container mx-auto px-4 py-6 space-y-6">
    <div class="rounded-2xl bg-gradient-to-r from-slate-800 to-slate-700 text-white p-6 shadow-md border border-slate-600/40">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold">Fasa Perjanjian</h1>
                <p class="text-slate-200 mt-1">{{ $permohonan->tajuk_cadangan }} • {{ $permohonan->nama_syarikat }}</p>
                <div class="mt-3 inline-flex items-center px-3 py-1 rounded-full text-sm bg-white/15 border border-white/25">
                    Status permohonan semasa: <span class="font-semibold ml-1">{{ $permohonan->status }}</span>
                </div>
            </div>
            <a href="{{ route('permohonan.show', $permohonan->id) }}" class="inline-flex items-center justify-center px-4 py-2 bg-white text-slate-800 rounded-lg hover:bg-slate-100 font-medium">
                Kembali ke Permohonan
            </a>
        </div>
    </div>

    <div id="perjanjian-alert" class="hidden rounded-xl border p-4 text-sm"></div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-600">Jumlah Dokumen</p>
            <p class="text-2xl font-bold text-gray-900">{{ $documents->count() }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-600">Dokumen Dimuat Naik</p>
            <p id="uploaded-count" class="text-2xl font-bold text-gray-900">{{ $uploadedCount }}/{{ $documents->count() }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-600">Lulus Semakan</p>
            <p id="verified-count" class="text-2xl font-bold text-gray-900">{{ $verifiedCount }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-600">Ditolak</p>
            <p id="rejected-count" class="text-2xl font-bold text-gray-900">{{ $rejectedCount }}</p>
        </div>
    </div>

    @if (!$isStaff)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="w-full">
                    <p class="text-sm text-gray-600 mb-1">Progress Dokumen Peserta</p>
                    <p id="participant-progress-summary" class="font-semibold text-gray-900">{{ $participantUploaded }}/{{ $participantTotal }} dokumen lengkap</p>
                    <div class="mt-3 w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
                        <div id="participant-progress-bar" class="h-full bg-gradient-to-r from-indigo-600 to-indigo-500 transition-all duration-300" style="width: {{ $progressPercent }}%"></div>
                    </div>
                </div>

                <div id="participant-submission-panel" class="lg:w-96">
                    <div id="participant-submitted-notice" class="px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm {{ $participantSubmitted ? '' : 'hidden' }}">
                        @if ($participantSubmitted)
                            Dokumen peserta telah dihantar pada {{ $permohonan->perjanjian_submitted_at?->format('d/m/Y H:i') }}.
                        @endif
                    </div>

                    <form id="participant-submit-form" action="{{ route('perjanjian.submit', $permohonan->id) }}" method="POST" class="space-y-2 {{ $participantSubmitted ? 'hidden' : '' }}">
                            @csrf
                            <button type="submit" id="participant-submit-button" class="w-full px-4 py-3 rounded-lg text-white font-semibold {{ $allParticipantUploaded ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-amber-600 hover:bg-amber-700' }}">
                                Hantar Dokumen
                            </button>
                            <p id="participant-submit-help" class="text-xs {{ $allParticipantUploaded ? 'text-gray-500' : 'text-amber-700' }}">
                                {{ $allParticipantUploaded ? 'Semua dokumen lengkap. Klik butang ini untuk penghantaran rasmi.' : 'Sebahagian dokumen masih belum dimuat naik. Sistem akan semak kekurangan jika anda cuba hantar.' }}
                            </p>
                        </form>
                </div>
            </div>
        </div>
    @endif

    <div class="space-y-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900 mb-3">Dokumen Peserta</h2>
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                @foreach ($participantDocs as $doc)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5" data-document-card data-document-id="{{ $doc->id }}">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $doc->document_name }}</h3>
                                <p class="text-xs text-gray-500 mt-1">Uploader: Peserta</p>
                            </div>
                            <div data-role="status-badge">
                                @if (!$doc->uploaded_file_path)
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">Belum Muat Naik</span>
                                @elseif ($doc->verification_status === 'lulus')
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Lulus</span>
                                @elseif ($doc->verification_status === 'tolak')
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">Ditolak</span>
                                @else
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Dalam Semakan</span>
                                @endif
                            </div>
                        </div>

                        <p data-role="uploaded-at" class="text-xs text-gray-500 mt-2 {{ $doc->uploaded_at ? '' : 'hidden' }}">
                            @if ($doc->uploaded_at)
                                Dimuat naik: {{ $doc->uploaded_at->format('d/m/Y H:i') }}
                            @endif
                        </p>

                        <div data-role="verification-note" class="mt-2 p-2 rounded-lg bg-red-50 border border-red-100 text-xs text-red-700 {{ $doc->verification_note ? '' : 'hidden' }}">
                            @if ($doc->verification_note)
                                Catatan semakan: {{ $doc->verification_note }}
                            @endif
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            @if ($doc->template_filename)
                                <a href="{{ route('perjanjian.template.download', [$permohonan->id, $doc->id]) }}" class="px-3 py-2 text-xs font-medium rounded-lg bg-sky-600 text-white hover:bg-sky-700">
                                    Muat Turun Template
                                </a>
                            @endif

                            <div data-role="uploaded-actions" class="contents">
                                @if ($doc->uploaded_file_path)
                                    <a target="_blank" href="{{ route('perjanjian.document.preview', [$permohonan->id, $doc->id]) }}" class="px-3 py-2 text-xs font-medium rounded-lg bg-violet-600 text-white hover:bg-violet-700">
                                        Preview
                                    </a>
                                @endif
                            </div>
                        </div>

                        @if (!$isStaff)
                            <form action="{{ route('perjanjian.upload', [$permohonan->id, $doc->id]) }}" method="POST" enctype="multipart/form-data" class="js-auto-upload-form mt-4 space-y-2 border-t pt-4" data-document-id="{{ $doc->id }}">
                                @csrf
                                <input type="file" name="file" accept="application/pdf" required class="block w-full text-xs border border-gray-300 rounded p-2" data-role="file-input">
                                <p class="text-xs text-gray-500">
                                    {{ $doc->uploaded_file_path ? 'Pilih fail PDF baharu untuk muat naik semula secara automatik.' : 'Pilih fail PDF dan sistem akan muat naik secara automatik.' }}
                                </p>
                                <p data-role="upload-feedback" class="hidden text-xs font-medium"></p>
                                <noscript>
                                    <button type="submit" class="w-full px-3 py-2 rounded-lg bg-gray-900 text-white hover:bg-black text-sm font-medium">
                                        {{ $doc->uploaded_file_path ? 'Muat Naik Semula PDF' : 'Muat Naik PDF' }}
                                    </button>
                                </noscript>
                            </form>
                        @endif

                        @if ($isStaff && $doc->uploaded_file_path)
                            <form action="{{ route('perjanjian.verify', [$permohonan->id, $doc->id]) }}" method="POST" class="mt-4 space-y-2 border-t pt-4">
                                @csrf
                                @method('PATCH')
                                <textarea name="verification_note" rows="2" placeholder="Catatan (wajib jika tolak)" class="w-full text-xs border border-gray-300 rounded p-2"></textarea>
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="submit" name="action" value="lulus" class="px-2 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs">Lulus</button>
                                    <button type="submit" name="action" value="tolak" class="px-2 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-xs">Tolak</button>
                                </div>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const alertBox = document.getElementById('perjanjian-alert');
        const uploadedCount = document.getElementById('uploaded-count');
        const verifiedCount = document.getElementById('verified-count');
        const rejectedCount = document.getElementById('rejected-count');
        const progressSummary = document.getElementById('participant-progress-summary');
        const progressBar = document.getElementById('participant-progress-bar');
        const submitForm = document.getElementById('participant-submit-form');
        const submitButton = document.getElementById('participant-submit-button');
        const submitHelp = document.getElementById('participant-submit-help');
        const submittedNotice = document.getElementById('participant-submitted-notice');

        const statusStyles = {
            belum_muat_naik: 'bg-gray-100 text-gray-700',
            lulus: 'bg-emerald-100 text-emerald-700',
            tolak: 'bg-red-100 text-red-700',
            menunggu: 'bg-amber-100 text-amber-700',
        };

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function showAlert(type, message) {
            if (!alertBox) {
                return;
            }

            const styles = type === 'error'
                ? 'bg-red-50 border-red-200 text-red-800'
                : 'bg-emerald-50 border-emerald-200 text-emerald-800';

            alertBox.className = 'rounded-xl border p-4 text-sm ' + styles;
            alertBox.textContent = message;
            alertBox.classList.remove('hidden');
        }

        function renderStatusBadge(statusKey, statusLabel) {
            const style = statusStyles[statusKey] || statusStyles.belum_muat_naik;

            return '<span class="inline-flex px-2 py-1 rounded-full text-xs font-medium ' + style + '">' + escapeHtml(statusLabel) + '</span>';
        }

        function renderUploadedActions(documentData) {
            if (!documentData.preview_url) {
                return '';
            }

            return '<a target="_blank" href="' + escapeHtml(documentData.preview_url) + '" class="px-3 py-2 text-xs font-medium rounded-lg bg-violet-600 text-white hover:bg-violet-700">Preview</a>';
        }

        function updateStats(stats) {
            if (uploadedCount) {
                uploadedCount.textContent = stats.uploaded_count + '/' + stats.total_count;
            }

            if (verifiedCount) {
                verifiedCount.textContent = stats.verified_count;
            }

            if (rejectedCount) {
                rejectedCount.textContent = stats.rejected_count;
            }

            if (progressSummary) {
                progressSummary.textContent = stats.participant_uploaded + '/' + stats.participant_total + ' dokumen lengkap';
            }

            if (progressBar) {
                progressBar.style.width = stats.progress_percent + '%';
            }

            if (submitButton) {
                submitButton.classList.remove('bg-indigo-600', 'hover:bg-indigo-700', 'bg-amber-600', 'hover:bg-amber-700');

                if (stats.all_participant_uploaded) {
                    submitButton.classList.add('bg-indigo-600', 'hover:bg-indigo-700');
                } else {
                    submitButton.classList.add('bg-amber-600', 'hover:bg-amber-700');
                }
            }

            if (submitHelp) {
                submitHelp.classList.remove('text-gray-500', 'text-amber-700');

                if (stats.all_participant_uploaded) {
                    submitHelp.classList.add('text-gray-500');
                    submitHelp.textContent = 'Semua dokumen lengkap. Klik butang ini untuk penghantaran rasmi.';
                } else {
                    submitHelp.classList.add('text-amber-700');
                    submitHelp.textContent = 'Sebahagian dokumen masih belum dimuat naik. Sistem akan semak kekurangan jika anda cuba hantar.';
                }
            }

            if (submitForm && submittedNotice) {
                if (stats.participant_submitted && stats.participant_submitted_at) {
                    submittedNotice.textContent = 'Dokumen peserta telah dihantar pada ' + stats.participant_submitted_at + '.';
                    submittedNotice.classList.remove('hidden');
                    submitForm.classList.add('hidden');
                } else {
                    submittedNotice.textContent = '';
                    submittedNotice.classList.add('hidden');
                    submitForm.classList.remove('hidden');
                }
            }
        }

        function updateDocumentCard(card, documentData) {
            const badge = card.querySelector('[data-role="status-badge"]');
            const uploadedAt = card.querySelector('[data-role="uploaded-at"]');
            const verificationNote = card.querySelector('[data-role="verification-note"]');
            const uploadedActions = card.querySelector('[data-role="uploaded-actions"]');
            const feedback = card.querySelector('[data-role="upload-feedback"]');

            if (badge) {
                badge.innerHTML = renderStatusBadge(documentData.status_key, documentData.status_label);
            }

            if (uploadedAt) {
                if (documentData.uploaded_at) {
                    uploadedAt.textContent = 'Dimuat naik: ' + documentData.uploaded_at;
                    uploadedAt.classList.remove('hidden');
                } else {
                    uploadedAt.textContent = '';
                    uploadedAt.classList.add('hidden');
                }
            }

            if (verificationNote) {
                if (documentData.verification_note) {
                    verificationNote.textContent = 'Catatan semakan: ' + documentData.verification_note;
                    verificationNote.classList.remove('hidden');
                } else {
                    verificationNote.textContent = '';
                    verificationNote.classList.add('hidden');
                }
            }

            if (uploadedActions) {
                uploadedActions.innerHTML = renderUploadedActions(documentData);
            }

            if (feedback) {
                feedback.textContent = 'Muat naik selesai.';
                feedback.className = 'text-xs font-medium text-emerald-700';
            }
        }

        async function uploadDocument(form, fileInput) {
            const card = form.closest('[data-document-card]');
            const feedback = form.querySelector('[data-role="upload-feedback"]');
            const formData = new FormData(form);

            if (!card || !fileInput.files || fileInput.files.length === 0) {
                return;
            }

            fileInput.disabled = true;

            if (feedback) {
                feedback.textContent = 'Sedang memuat naik...';
                feedback.className = 'text-xs font-medium text-sky-700';
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                const payload = await response.json().catch(function () {
                    return {};
                });

                if (!response.ok) {
                    const validationError = payload.errors
                        ? Object.values(payload.errors).flat().join(' ')
                        : null;
                    throw new Error(validationError || payload.message || 'Muat naik dokumen gagal.');
                }

                updateDocumentCard(card, payload.document);
                updateStats(payload.stats);
                showAlert('success', payload.message || 'Dokumen berjaya dimuat naik.');
            } catch (error) {
                if (feedback) {
                    feedback.textContent = error.message;
                    feedback.className = 'text-xs font-medium text-red-700';
                }

                showAlert('error', error.message || 'Muat naik dokumen gagal.');
            } finally {
                fileInput.value = '';
                fileInput.disabled = false;
            }
        }

        document.querySelectorAll('.js-auto-upload-form').forEach(function (form) {
            const fileInput = form.querySelector('[data-role="file-input"]');

            if (!fileInput) {
                return;
            }

            fileInput.addEventListener('change', function () {
                uploadDocument(form, fileInput);
            });
        });
    });
</script>
@endsection
