@extends('layouts.app')

@section('title', 'Fasa Perjanjian - SP3-POC PQC')
@section('page_title', 'Fasa Perjanjian')

@section('extra_css')
<style>
    .perjanjian-shell {
        --perjanjian-start: #1d4ed8;
        --perjanjian-end: #1e3a8a;
        --perjanjian-accent: #2563eb;
        --perjanjian-soft: #dbeafe;
        --perjanjian-soft-border: #bfdbfe;
        --perjanjian-accent-rgb: 37, 99, 235;
        --perjanjian-accent-strong-rgb: 30, 58, 138;
        background:
            radial-gradient(circle at top left, rgba(var(--perjanjian-accent-rgb), 0.08), transparent 28%),
            radial-gradient(circle at bottom right, rgba(var(--perjanjian-accent-strong-rgb), 0.08), transparent 24%);
    }

    .perjanjian-role-hero {
        background: linear-gradient(135deg, var(--perjanjian-start), var(--perjanjian-end));
        border-color: rgba(var(--perjanjian-accent-rgb), 0.28);
    }

    .perjanjian-role-chip {
        background-color: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.2);
    }

    .perjanjian-role-back {
        color: var(--perjanjian-end);
    }

    .perjanjian-role-back:hover {
        background-color: var(--perjanjian-soft);
    }

    .perjanjian-accent-card {
        border-color: rgba(var(--perjanjian-accent-rgb), 0.14);
    }

    .perjanjian-accent-label,
    .perjanjian-section-label {
        color: var(--perjanjian-accent);
    }

    .perjanjian-accent-icon {
        background-color: rgba(var(--perjanjian-accent-rgb), 0.1);
        color: var(--perjanjian-accent);
    }

    .perjanjian-progress-pill,
    .perjanjian-role-action {
        background: linear-gradient(135deg, var(--perjanjian-start), var(--perjanjian-end));
        color: #ffffff;
    }

    .perjanjian-role-action:hover {
        filter: brightness(1.03);
    }

    .perjanjian-role-outline {
        background-color: rgba(var(--perjanjian-accent-rgb), 0.08);
        color: var(--perjanjian-accent);
    }

    .perjanjian-role-outline:hover {
        background-color: rgba(var(--perjanjian-accent-rgb), 0.14);
    }

    .perjanjian-document-stripe {
        background: linear-gradient(90deg, rgba(var(--perjanjian-accent-rgb), 0.9), var(--perjanjian-accent), var(--perjanjian-end));
    }

    .perjanjian-document-list {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 0.9rem;
    }

    @media (min-width: 1280px) {
        .perjanjian-document-list {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
        }
    }

    .perjanjian-view-button {
        background-color: rgba(37, 99, 235, 0.08);
        color: #2563eb;
    }

    .perjanjian-view-button:hover {
        background-color: rgba(37, 99, 235, 0.14);
    }

    .perjanjian-download-button {
        background: linear-gradient(135deg, var(--perjanjian-start), var(--perjanjian-end));
        color: #ffffff;
    }

    .perjanjian-download-button:hover {
        filter: brightness(1.03);
    }

    .perjanjian-stat-card,
    .perjanjian-document-card,
    .perjanjian-progress-card,
    .perjanjian-submit-card {
        transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
    }

    .perjanjian-document-card {
        height: 100%;
    }

    .perjanjian-document-body {
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .perjanjian-document-meta {
        min-height: 1rem;
    }

    .perjanjian-upload-feedback {
        min-height: 1.25rem;
    }

    .perjanjian-upload-feedback.invisible {
        display: block !important;
    }

    .perjanjian-stat-card:hover,
    .perjanjian-document-card:hover,
    .perjanjian-progress-card:hover,
    .perjanjian-submit-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
    }

    .perjanjian-upload-panel {
        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .perjanjian-upload-panel-active {
        border-color: var(--perjanjian-accent) !important;
        background-color: rgba(var(--perjanjian-accent-rgb), 0.08) !important;
    }

    .perjanjian-upload-panel-success {
        border-color: #34d399 !important;
        background-color: #ecfdf5 !important;
    }

    .perjanjian-upload-panel-error {
        border-color: #fca5a5 !important;
        background-color: #fef2f2 !important;
    }

    .perjanjian-upload-panel:focus-within {
        border-color: var(--perjanjian-accent);
        background-color: rgba(var(--perjanjian-accent-rgb), 0.08);
        box-shadow: 0 0 0 4px rgba(var(--perjanjian-accent-rgb), 0.08);
    }

    .perjanjian-upload-input::file-selector-button {
        margin-right: 0.9rem;
        border: 0;
        border-radius: 9999px;
        background: linear-gradient(135deg, var(--perjanjian-start), var(--perjanjian-end));
        color: #ffffff;
        padding: 0.7rem 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: opacity 0.2s ease;
    }

    .perjanjian-upload-input::file-selector-button:hover {
        opacity: 0.92;
    }

    .perjanjian-file-picker {
        margin-top: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.9rem;
        border: 1px solid #cbd5e1;
        border-radius: 1rem;
        background-color: #ffffff;
        padding: 0.65rem 0.85rem;
    }

    .perjanjian-file-trigger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
        background: linear-gradient(135deg, var(--perjanjian-start), var(--perjanjian-end));
        color: #ffffff;
        padding: 0.62rem 1.05rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }

    .perjanjian-file-name {
        min-width: 0;
        color: #475569;
    }

    body[data-theme='dark'] .perjanjian-shell {
        background:
            radial-gradient(circle at top left, rgba(var(--perjanjian-accent-rgb), 0.16), transparent 30%),
            radial-gradient(circle at bottom right, rgba(var(--perjanjian-accent-strong-rgb), 0.15), transparent 26%);
    }

    body[data-theme='dark'] .perjanjian-role-hero {
        box-shadow: 0 24px 60px rgba(2, 6, 23, 0.35);
    }

    body[data-theme='dark'] .perjanjian-stat-card,
    body[data-theme='dark'] .perjanjian-document-card,
    body[data-theme='dark'] .perjanjian-progress-card,
    body[data-theme='dark'] .perjanjian-submit-card {
        border-color: rgba(var(--perjanjian-accent-rgb), 0.14) !important;
        background: linear-gradient(180deg, rgba(30, 41, 59, 0.96), rgba(15, 23, 42, 0.96)) !important;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03);
    }

    body[data-theme='dark'] .perjanjian-accent-label,
    body[data-theme='dark'] .perjanjian-section-label {
        color: rgba(var(--perjanjian-accent-rgb), 0.95) !important;
    }

    body[data-theme='dark'] .perjanjian-accent-icon {
        background-color: rgba(var(--perjanjian-accent-rgb), 0.12) !important;
        color: rgba(255, 255, 255, 0.92) !important;
    }

    body[data-theme='dark'] .perjanjian-role-back {
        color: #f8fafc !important;
        background-color: rgba(var(--perjanjian-accent-rgb), 0.12) !important;
        border: 1px solid rgba(var(--perjanjian-accent-rgb), 0.18);
    }

    body[data-theme='dark'] .perjanjian-role-back:hover {
        background-color: rgba(var(--perjanjian-accent-rgb), 0.2) !important;
    }

    body[data-theme='dark'] .perjanjian-role-outline {
        background-color: rgba(var(--perjanjian-accent-rgb), 0.12) !important;
        border: 1px solid rgba(var(--perjanjian-accent-rgb), 0.16);
        color: #e2e8f0 !important;
    }

    body[data-theme='dark'] .perjanjian-role-outline:hover {
        background-color: rgba(var(--perjanjian-accent-rgb), 0.2) !important;
    }

    body[data-theme='dark'] .perjanjian-progress-pill,
    body[data-theme='dark'] .perjanjian-role-action {
        box-shadow: 0 10px 24px rgba(var(--perjanjian-accent-rgb), 0.18);
    }

    body[data-theme='dark'] .perjanjian-upload-panel {
        background-color: rgba(15, 23, 42, 0.65) !important;
        border-color: #475569 !important;
    }

    body[data-theme='dark'] .perjanjian-upload-panel:focus-within {
        border-color: var(--perjanjian-accent) !important;
        background-color: rgba(15, 23, 42, 0.9) !important;
        box-shadow: 0 0 0 4px rgba(var(--perjanjian-accent-rgb), 0.12);
    }

    body[data-theme='dark'] .perjanjian-file-picker {
        background-color: rgba(15, 23, 42, 0.82);
        border-color: #475569;
    }

    body[data-theme='dark'] .perjanjian-file-name {
        color: #cbd5e1;
    }

    body[data-theme='dark'] .perjanjian-view-button {
        background-color: rgba(59, 130, 246, 0.18);
        color: #bfdbfe;
    }

    body[data-theme='dark'] .perjanjian-view-button:hover {
        background-color: rgba(59, 130, 246, 0.24);
    }

    body[data-theme='dark'] .perjanjian-shell.perjanjian-admin-theme {
        background:
            radial-gradient(circle at top left, rgba(96, 165, 250, 0.18), transparent 30%),
            radial-gradient(circle at bottom right, rgba(51, 65, 85, 0.2), transparent 26%),
            linear-gradient(180deg, rgba(15, 23, 42, 0.98), rgba(15, 23, 42, 1));
    }

    body[data-theme='dark'] .perjanjian-shell.perjanjian-admin-theme .perjanjian-role-hero {
        background: linear-gradient(135deg, #334155, #0f172a) !important;
        border-color: rgba(96, 165, 250, 0.18) !important;
    }

    body[data-theme='dark'] .perjanjian-shell.perjanjian-admin-theme .perjanjian-stat-card,
    body[data-theme='dark'] .perjanjian-shell.perjanjian-admin-theme .perjanjian-document-card,
    body[data-theme='dark'] .perjanjian-shell.perjanjian-admin-theme .perjanjian-progress-card,
    body[data-theme='dark'] .perjanjian-shell.perjanjian-admin-theme .perjanjian-submit-card {
        border-color: rgba(96, 165, 250, 0.16) !important;
        background: linear-gradient(180deg, rgba(30, 41, 59, 0.98), rgba(17, 24, 39, 0.98)) !important;
    }

    body[data-theme='dark'] .perjanjian-shell.perjanjian-admin-theme .perjanjian-accent-label,
    body[data-theme='dark'] .perjanjian-shell.perjanjian-admin-theme .perjanjian-section-label {
        color: #93c5fd !important;
    }

    body[data-theme='dark'] .perjanjian-shell.perjanjian-admin-theme .perjanjian-accent-icon {
        background-color: rgba(96, 165, 250, 0.12) !important;
    }
</style>
@endsection

@section('content')
@php
    $participantDocs = $documents->where('required_uploader', 'participant');
    $secretariatDocs = $documents->where('required_uploader', 'secretariat');

    $participantUploaded = $participantDocs->filter(fn ($doc) => $doc->hasUpload())->count();
    $participantTotal = $participantDocs->count();

    $allParticipantUploaded = $participantTotal > 0 && $participantUploaded === $participantTotal;
    $participantSubmitted = !is_null($permohonan->perjanjian_submitted_at);

    $uploadedCount = $participantUploaded;
    $verifiedCount = $documents->where('verification_status', 'lulus')->count();
    $rejectedCount = $documents->where('verification_status', 'tolak')->count();

    $progressPercent = $participantTotal > 0 ? round(($participantUploaded / $participantTotal) * 100) : 0;
    $isAdminRole = auth()->user()?->role === 'admin';
    $canVerifyDocuments = auth()->user()?->role === 'sekretariat';
    $canApprovePerjanjian = auth()->user()?->role === 'ketua_pmo' && $permohonan->status === 'Menunggu Surat Tawaran MKN';
    $currentStatusLabel = match ($permohonan->status) {
        'Menunggu Surat Tawaran MKN' => 'Menunggu Kelulusan Ketua PMO',
        'Menunggu Surat Tawaran' => 'Menunggu Surat Tawaran',
        default => $permohonan->status,
    };

    $rolePalette = match (auth()->user()?->role) {
        'admin' => [
            'start' => '#334155',
            'end' => '#0f172a',
            'accent' => '#60a5fa',
            'soft' => '#dbeafe',
            'soft_border' => '#93c5fd',
            'accent_rgb' => '96, 165, 250',
            'accent_strong_rgb' => '15, 23, 42',
        ],
        'sekretariat' => [
            'start' => '#0f766e',
            'end' => '#155e75',
            'accent' => '#0f766e',
            'soft' => '#ccfbf1',
            'soft_border' => '#99f6e4',
            'accent_rgb' => '15, 118, 110',
            'accent_strong_rgb' => '21, 94, 117',
        ],
        'ketua_pmo' => [
            'start' => '#be185d',
            'end' => '#86198f',
            'accent' => '#db2777',
            'soft' => '#fce7f3',
            'soft_border' => '#f9a8d4',
            'accent_rgb' => '219, 39, 119',
            'accent_strong_rgb' => '134, 25, 143',
        ],
        'pengarah' => [
            'start' => '#047857',
            'end' => '#14532d',
            'accent' => '#059669',
            'soft' => '#d1fae5',
            'soft_border' => '#a7f3d0',
            'accent_rgb' => '5, 150, 105',
            'accent_strong_rgb' => '20, 83, 45',
        ],
        'panel_penilai' => [
            'start' => '#6d28d9',
            'end' => '#581c87',
            'accent' => '#7c3aed',
            'soft' => '#ede9fe',
            'soft_border' => '#ddd6fe',
            'accent_rgb' => '124, 58, 237',
            'accent_strong_rgb' => '88, 28, 135',
        ],
        default => [
            'start' => '#1d4ed8',
            'end' => '#1e3a8a',
            'accent' => '#2563eb',
            'soft' => '#dbeafe',
            'soft_border' => '#bfdbfe',
            'accent_rgb' => '37, 99, 235',
            'accent_strong_rgb' => '30, 58, 138',
        ],
    };
@endphp

<div class="container mx-auto px-4 py-6 perjanjian-shell {{ $isAdminRole ? 'perjanjian-admin-theme' : '' }}" style="--perjanjian-start: {{ $rolePalette['start'] }}; --perjanjian-end: {{ $rolePalette['end'] }}; --perjanjian-accent: {{ $rolePalette['accent'] }}; --perjanjian-soft: {{ $rolePalette['soft'] }}; --perjanjian-soft-border: {{ $rolePalette['soft_border'] }}; --perjanjian-accent-rgb: {{ $rolePalette['accent_rgb'] }}; --perjanjian-accent-strong-rgb: {{ $rolePalette['accent_strong_rgb'] }};">
    <div class="space-y-6">
        <div class="perjanjian-role-hero rounded-[28px] border p-8 text-white shadow-md">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="text-3xl font-bold lg:text-4xl">Fasa Perjanjian</h1>
                    <p class="mt-2 text-xl text-white/85">{{ $permohonan->tajuk_cadangan }} • {{ $permohonan->nama_syarikat }}</p>
                    <div class="perjanjian-role-chip mt-5 inline-flex items-center rounded-full border px-4 py-2 text-sm text-white/95">
                        Status permohonan semasa: <span class="ml-2 font-semibold">{{ $currentStatusLabel }}</span>
                    </div>
                </div>

                <div class="lg:shrink-0">
                    <a href="{{ route('permohonan.show', $permohonan->id) }}" class="perjanjian-role-back inline-flex items-center justify-center rounded-2xl bg-white px-6 py-3 text-sm font-semibold transition">
                        Kembali ke Permohonan
                    </a>
                </div>
            </div>
        </div>

        <div id="perjanjian-alert" class="hidden rounded-2xl border p-4 text-sm shadow-sm"></div>

        @if (session('success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800 shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        @if ($permohonan->is_perjanjian_correction && $permohonan->catatan_penolakan)
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800 shadow-sm">
                <p class="text-sm font-semibold">Perjanjian perlu pembetulan</p>
                <p class="mt-1 text-sm">{{ $permohonan->catatan_penolakan }}</p>
            </div>
        @endif

        @if ($canManagePerjanjianReview)
            <div class="rounded-[26px] border {{ $hasRejectedDocuments ? 'border-red-200 bg-red-50' : ($perjanjianSecretariatSubmitted ? 'border-emerald-200 bg-emerald-50' : 'border-teal-200 bg-teal-50') }} p-5 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] {{ $hasRejectedDocuments ? 'text-red-700' : ($perjanjianSecretariatSubmitted ? 'text-emerald-700' : 'text-teal-700') }}">Pengesahan Sekretariat ke Ketua PMO</p>
                        @if ($hasRejectedDocuments)
                            <p class="mt-2 text-sm text-red-800">Terdapat satu atau lebih dokumen ditolak. Anda tidak boleh hantar ke Ketua PMO. Sila pulangkan maklum balas kepada peserta untuk pembetulan.</p>
                        @elseif ($perjanjianSecretariatSubmitted)
                            <p class="mt-2 text-sm text-emerald-800">Pengesahan telah dihantar kepada Ketua PMO pada <strong>{{ ($perjanjianSecretariatSubmittedAt ?? null)?->format('d/m/Y H:i') }}</strong>. Ketua PMO kini boleh membuat keputusan.</p>
                        @elseif ($canSahkanToKetuaPmo)
                            <p class="mt-2 text-sm text-teal-800">Semua dokumen peserta telah disahkan Lulus. Hantar pengesahan kepada Ketua PMO untuk mendapatkan kelulusan muktamad.</p>
                        @else
                            <p class="mt-2 text-sm text-teal-800">Butang penghantaran ke Ketua PMO hanya akan dipaparkan selepas semua dokumen peserta disahkan Lulus.</p>
                        @endif
                    </div>
                    @if ($hasRejectedDocuments)
                        <button type="button" onclick="document.getElementById('modal-perjanjian-return-feedback').classList.remove('hidden')" class="inline-flex items-center justify-center rounded-2xl bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
                            Return Feedback Peserta
                        </button>
                    @elseif (!$perjanjianSecretariatSubmitted && $canSahkanToKetuaPmo)
                        <form action="{{ route('perjanjian.sekretariat-sahkan', $permohonan->id) }}" method="POST" class="shrink-0">
                            @csrf
                            <button type="submit" class="perjanjian-role-action inline-flex items-center justify-center rounded-2xl px-5 py-3 text-sm font-semibold text-white transition">
                                Sahkan &amp; Hantar ke Ketua PMO
                            </button>
                        </form>
                    @elseif (!$perjanjianSecretariatSubmitted)
                        <span class="inline-flex items-center gap-2 rounded-2xl bg-teal-100 px-4 py-2.5 text-sm font-semibold text-teal-800">
                            Menunggu Semua Dokumen Lulus
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 rounded-2xl bg-emerald-100 px-4 py-2.5 text-sm font-semibold text-emerald-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Telah Dihantar
                        </span>
                    @endif
                </div>
            </div>
        @endif

        @if ($canApprovePerjanjian)
            <div class="rounded-[26px] border border-fuchsia-100 bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="perjanjian-section-label text-xs font-semibold uppercase tracking-[0.2em]">Kelulusan Ketua PMO</p>
                        <p class="mt-2 text-sm text-slate-600">Sekretariat telah mengesahkan semua dokumen perjanjian. Sila buat keputusan untuk meneruskan ke fasa surat tawaran atau kembalikan dokumen untuk pembetulan.</p>
                    </div>
                    <button type="button" onclick="document.getElementById('modal-perjanjian-pengesahan').classList.remove('hidden')" class="perjanjian-role-action inline-flex items-center justify-center rounded-2xl px-5 py-3 text-sm font-semibold text-white transition">
                        Kemaskini Kelulusan
                    </button>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 2xl:grid-cols-4">
            <div class="perjanjian-stat-card perjanjian-accent-card rounded-[24px] border bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="perjanjian-accent-label text-xs font-semibold uppercase tracking-[0.2em]">Jumlah Dokumen</p>
                        <p class="mt-3 text-3xl font-bold text-slate-900">{{ $documents->count() }}</p>
                    </div>
                    <div class="perjanjian-accent-icon rounded-2xl p-3">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 8h10M7 12h10m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="perjanjian-stat-card perjanjian-accent-card rounded-[24px] border bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="perjanjian-accent-label text-xs font-semibold uppercase tracking-[0.2em]">Dokumen Dimuat Naik</p>
                        <p id="uploaded-count" class="mt-3 text-3xl font-bold text-slate-900">{{ $uploadedCount }}/{{ $participantTotal }}</p>
                    </div>
                    <div class="perjanjian-accent-icon rounded-2xl p-3">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 16V4m0 0l-4 4m4-4l4 4M5 16v2a2 2 0 002 2h10a2 2 0 002-2v-2"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="perjanjian-stat-card perjanjian-accent-card rounded-[24px] border bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="perjanjian-accent-label text-xs font-semibold uppercase tracking-[0.2em]">Lulus Semakan</p>
                        <p id="verified-count" class="mt-3 text-3xl font-bold text-slate-900">{{ $verifiedCount }}</p>
                    </div>
                    <div class="perjanjian-accent-icon rounded-2xl p-3">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="perjanjian-stat-card perjanjian-accent-card rounded-[24px] border bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="perjanjian-accent-label text-xs font-semibold uppercase tracking-[0.2em]">Ditolak</p>
                        <p id="rejected-count" class="mt-3 text-3xl font-bold text-slate-900">{{ $rejectedCount }}</p>
                    </div>
                    <div class="perjanjian-accent-icon rounded-2xl p-3">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        @if (!$isStaff)
            <div class="grid items-start gap-4 xl:grid-cols-[1.55fr,0.95fr]">
                <div class="perjanjian-progress-card perjanjian-accent-card self-start rounded-[26px] border bg-white p-5 shadow-sm">
                    <div class="flex flex-col gap-5">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="perjanjian-section-label text-xs font-semibold uppercase tracking-[0.2em]">Progress Dokumen Peserta</p>
                                <p id="participant-progress-summary" class="mt-2 text-2xl font-bold text-slate-900">{{ $participantUploaded }}/{{ $participantTotal }} dokumen lengkap</p>
                            </div>
                            <div id="participant-progress-pill" class="perjanjian-progress-pill inline-flex items-center rounded-2xl px-4 py-2 text-lg font-semibold text-white">
                                {{ $progressPercent }}%
                            </div>
                        </div>

                        <div class="w-full rounded-full bg-slate-100 p-1">
                            <div id="participant-progress-bar" class="perjanjian-document-stripe h-3 rounded-full transition-all duration-300" style="width: {{ $progressPercent }}%"></div>
                        </div>

                    </div>
                </div>

                <div id="participant-submission-panel" class="perjanjian-submit-card perjanjian-accent-card rounded-[26px] border bg-gradient-to-br from-white to-slate-50 p-5 shadow-sm">
                    <div id="participant-submitted-notice" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-4 text-sm text-emerald-800 {{ $participantSubmitted ? '' : 'hidden' }}">
                        @if ($participantSubmitted)
                            Dokumen peserta telah dihantar pada {{ $permohonan->perjanjian_submitted_at?->format('d/m/Y H:i') }}.
                        @endif
                    </div>

                    <form id="participant-submit-form" action="{{ route('perjanjian.submit', $permohonan->id) }}" method="POST" class="space-y-3 {{ $participantSubmitted ? 'hidden' : '' }}">
                        @csrf
                        <button type="submit" id="participant-submit-button" class="w-full rounded-2xl px-4 py-3.5 text-sm font-semibold text-white shadow-sm transition {{ $allParticipantUploaded ? 'perjanjian-role-action' : 'bg-amber-600 hover:bg-amber-700' }}">
                            Hantar Dokumen
                        </button>
                        <p id="participant-submit-help" class="text-sm leading-6 {{ $allParticipantUploaded ? 'text-slate-500' : 'text-amber-700' }}">
                            {{ $allParticipantUploaded ? 'Semua dokumen lengkap. Klik butang ini untuk penghantaran rasmi.' : 'Sebahagian dokumen masih belum dimuat naik. Sistem akan semak kekurangan jika anda cuba hantar.' }}
                        </p>
                    </form>
                </div>
            </div>
        @endif

        <div class="space-y-6">
            @if($secretariatDocs->count() > 0)
                <div>
                    <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p class="perjanjian-section-label text-xs font-semibold uppercase tracking-[0.2em]">Dokumen Sekretariat</p>
                            <h2 class="mt-1 text-2xl font-bold text-slate-900">Surat Tawaran</h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
                        @foreach ($secretariatDocs as $doc)
                            <div class="perjanjian-document-card perjanjian-accent-card relative overflow-hidden rounded-[26px] border bg-white p-6 shadow-sm" data-document-card data-document-id="{{ $doc->id }}">
                                <div class="perjanjian-document-stripe absolute inset-x-0 top-0 h-1"></div>

                                <div class="flex items-start justify-between gap-4">
                                    <div class="space-y-3">
                                        <div>
                                            <h3 class="text-xl font-bold text-slate-900">{{ $doc->document_name }}</h3>
                                            <div class="mt-2 flex flex-wrap gap-2 text-xs text-slate-500">
                                                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1">PDF sahaja</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div data-role="status-badge" class="shrink-0">
                                        @if (!$doc->uploaded_file_path)
                                            <span class="inline-flex rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700">Belum Muat Naik</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Sedia Dimuat Turun</span>
                                        @endif
                                    </div>
                                </div>

                                <p data-role="uploaded-at" class="mt-4 text-sm text-slate-500 {{ $doc->uploaded_at ? '' : 'hidden' }}">
                                    @if ($doc->uploaded_at)
                                        Dimuat naik: {{ $doc->uploaded_at->format('d/m/Y H:i') }}
                                    @endif
                                </p>

                                <div data-role="verification-note" class="hidden"></div>

                                <div class="mt-5 flex flex-wrap gap-3">
                                    <div data-role="uploaded-actions" class="contents">
                                        @if ($doc->uploaded_file_path)
                                            <a target="_blank" href="{{ route('perjanjian.document.preview', [$permohonan->id, $doc->id]) }}" class="perjanjian-role-outline inline-flex items-center rounded-2xl px-4 py-2.5 text-sm font-semibold transition">
                                                Preview Surat Tawaran
                                            </a>
                                            <a href="{{ route('perjanjian.document.download', [$permohonan->id, $doc->id]) }}" class="perjanjian-role-action inline-flex items-center rounded-2xl px-4 py-2.5 text-sm font-semibold text-white transition">
                                                Muat Turun Surat Tawaran
                                            </a>
                                        @else
                                            <span class="text-sm text-slate-500">Surat tawaran belum dimuat naik.</span>
                                        @endif
                                    </div>
                                </div>

                                @if (auth()->user()?->role === 'sekretariat' && $permohonan->status === 'Menunggu Surat Tawaran')
                                    <form action="{{ route('perjanjian.upload', [$permohonan->id, $doc->id]) }}" method="POST" enctype="multipart/form-data" class="js-auto-upload-form mt-6 border-t border-slate-200 pt-5" data-document-id="{{ $doc->id }}">
                                        @csrf
                                        <div data-role="upload-panel" class="perjanjian-upload-panel rounded-[24px] border border-dashed border-slate-300 bg-slate-50 p-4">
                                            <div class="flex items-start gap-4">
                                                <div class="rounded-2xl bg-white p-3 text-slate-700 shadow-sm">
                                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 16V4m0 0l-4 4m4-4l4 4M5 16v2a2 2 0 002 2h10a2 2 0 002-2v-2"></path>
                                                    </svg>
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <label for="perjanjian-file-{{ $doc->id }}" class="block text-sm font-semibold text-slate-900">{{ $doc->uploaded_file_path ? 'Muat naik semula surat tawaran' : 'Pilih surat tawaran untuk dimuat naik' }}</label>
                                                    <p class="mt-1 text-xs leading-5 text-slate-500">Muat naik fail PDF surat tawaran untuk rujukan dan muat turun peserta.</p>
                                                    <div class="perjanjian-file-picker">
                                                        <label class="perjanjian-file-trigger" for="perjanjian-file-{{ $doc->id }}">Choose File</label>
                                                        <span data-role="file-name" class="perjanjian-file-name truncate text-sm">{{ $doc->uploaded_original_name ?: ($doc->uploaded_file_path ? basename($doc->uploaded_file_path) : 'No file chosen') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <input id="perjanjian-file-{{ $doc->id }}" type="file" name="file" accept="application/pdf" required class="perjanjian-upload-input sr-only" data-role="file-input">
                                        </div>
                                        <p data-role="upload-feedback" class="mt-3 hidden text-sm font-medium"></p>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="perjanjian-section-label text-xs font-semibold uppercase tracking-[0.2em]">Senarai Dokumen</p>
                        <h2 class="mt-1 text-2xl font-bold text-slate-900">Dokumen Peserta</h2>
                    </div>
                    <div class="perjanjian-role-outline inline-flex items-center rounded-full px-4 py-2 text-sm font-medium">
                        {{ $participantTotal }} dokumen diperlukan
                    </div>
                </div>

                <div class="perjanjian-document-list">
                @foreach ($participantDocs as $doc)
                    @php
                        $isUploaded = !empty($doc->uploaded_file_path);
                        $statusKey = !$isUploaded ? 'empty' : ($doc->verification_status === 'lulus' ? 'lulus' : ($doc->verification_status === 'tolak' ? 'tolak' : 'menunggu'));
                    @endphp
                    <div class="perjanjian-document-card perjanjian-accent-card overflow-hidden rounded-[22px] border bg-white p-4 shadow-sm" data-document-card data-document-id="{{ $doc->id }}">
                            <div class="perjanjian-document-body min-w-0 flex-1">

                                {{-- Top row: name + badges + actions --}}
                                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="text-lg font-bold text-slate-900">{{ $doc->document_name }}</h3>
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-600">PDF sahaja</span>
                                        </div>
                                        <p data-role="uploaded-at" class="perjanjian-document-meta mt-1 text-sm text-slate-500 {{ $doc->uploaded_at ? '' : 'invisible' }}">
                                            {{ $doc->uploaded_at ? 'Dimuat naik: '.$doc->uploaded_at->format('d/m/Y H:i') : 'Belum dimuat naik' }}
                                        </p>
                                    </div>

                                    <div class="flex shrink-0 flex-wrap items-center gap-2 lg:justify-end">
                                        <div data-role="status-badge" class="shrink-0">
                                            @if ($statusKey === 'empty')
                                                <span class="inline-flex rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700">Belum Muat Naik</span>
                                            @elseif ($statusKey === 'lulus')
                                                <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Sedia Dilihat</span>
                                            @elseif ($statusKey === 'tolak')
                                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">Ditolak</span>
                                            @else
                                                <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Sedia Dilihat</span>
                                            @endif
                                        </div>

                                        @if ($doc->template_filename && !in_array(auth()->user()?->role, ['sekretariat', 'ketua_pmo'], true))
                                            <a href="{{ route('perjanjian.template.download', [$permohonan->id, $doc->id]) }}"
                                               class="perjanjian-role-outline inline-flex items-center rounded-2xl px-4 py-2.5 text-sm font-semibold transition">
                                                Template
                                            </a>
                                        @endif

                                        <div data-role="uploaded-actions" class="contents">
                                            @if ($isUploaded)
                                                <a target="_blank" href="{{ route('perjanjian.document.preview', [$permohonan->id, $doc->id]) }}"
                                                   class="perjanjian-view-button inline-flex items-center gap-1.5 rounded-2xl px-4 py-2.5 text-sm font-semibold transition">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    Lihat
                                                </a>
                                                <a href="{{ route('perjanjian.document.download', [$permohonan->id, $doc->id]) }}"
                                                   class="perjanjian-download-button inline-flex items-center rounded-2xl px-4 py-2.5 text-sm font-semibold transition">
                                                    Muat Turun
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Rejection note --}}
                                <div data-role="verification-note" class="mt-3 flex items-start gap-2 rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700 {{ $doc->verification_note ? '' : 'hidden' }}">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                                    <span>@if ($doc->verification_note) Catatan semakan: {{ $doc->verification_note }} @endif</span>
                                </div>

                                {{-- Upload panel (participant only) --}}
                                @if (!$isStaff)
                                    <form action="{{ route('perjanjian.upload', [$permohonan->id, $doc->id]) }}" method="POST" enctype="multipart/form-data"
                                          class="js-auto-upload-form mt-6 border-t border-slate-200 pt-5" data-document-id="{{ $doc->id }}">
                                        @csrf
                                        <div data-role="upload-panel" class="perjanjian-upload-panel rounded-[24px] border border-dashed border-slate-300 bg-slate-50 p-4">
                                            <div class="flex items-start gap-4">
                                                <div class="rounded-2xl bg-white p-3 text-slate-700 shadow-sm">
                                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 16V4m0 0l-4 4m4-4l4 4M5 16v2a2 2 0 002 2h10a2 2 0 002-2v-2"></path>
                                                    </svg>
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <label for="perjanjian-file-{{ $doc->id }}" class="block text-sm font-semibold text-slate-900">
                                                        {{ $isUploaded ? 'Muat naik semula dokumen' : 'Pilih fail untuk dimuat naik' }}
                                                    </label>
                                                    <div class="perjanjian-file-picker">
                                                        <label class="perjanjian-file-trigger" for="perjanjian-file-{{ $doc->id }}">Choose File</label>
                                                        <span data-role="file-name" class="perjanjian-file-name truncate text-sm">{{ $doc->uploaded_original_name ?: ($doc->uploaded_file_path ? basename($doc->uploaded_file_path) : 'No file chosen') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <input id="perjanjian-file-{{ $doc->id }}" type="file" name="file" accept="application/pdf" required class="perjanjian-upload-input sr-only" data-role="file-input">
                                        </div>
                                        <p data-role="upload-feedback" class="perjanjian-upload-feedback mt-3 invisible text-sm font-medium"></p>
                                        <noscript>
                                            <button type="submit" class="mt-2 w-full rounded-xl bg-slate-900 px-3 py-2 text-sm font-medium text-white hover:bg-black">
                                                {{ $isUploaded ? 'Muat Naik Semula PDF' : 'Muat Naik PDF' }}
                                            </button>
                                        </noscript>
                                    </form>
                                @endif

                                {{-- Verify panel (sekretariat only) --}}
                                @if ($canVerifyDocuments && $isUploaded && in_array($doc->verification_status, [null, 'menunggu'], true))
                                    <form action="{{ route('perjanjian.verify', [$permohonan->id, $doc->id]) }}" method="POST"
                                          class="js-verification-form mt-4 space-y-3 border-t border-slate-100 pt-4">
                                        @csrf
                                        @method('PATCH')
                                        <textarea name="verification_note" rows="2"
                                            placeholder="Catatan semakan (wajib diisi jika tolak)"
                                            class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 placeholder-slate-400 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200"></textarea>
                                        <div class="flex gap-2">
                                            <button type="submit" name="action" value="lulus"
                                                class="flex-1 rounded-xl bg-emerald-600 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition">
                                                ✓ Lulus
                                            </button>
                                            <button type="submit" name="action" value="tolak"
                                                class="flex-1 rounded-xl bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-700 transition">
                                                ✕ Tolak
                                            </button>
                                        </div>
                                        <p data-role="verification-feedback" class="hidden text-sm font-medium"></p>
                                    </form>
                                @endif

                            </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</div>
@endsection

@if ($canApprovePerjanjian)
<div id="modal-perjanjian-pengesahan" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-1">Kelulusan Perjanjian — Ketua PMO</h3>
        <p class="text-sm text-gray-500 mb-4">Keputusan ini akan menentukan sama ada sekretariat boleh meneruskan penyediaan surat tawaran.</p>
        <form action="{{ route('perjanjian.pengesahan', $permohonan->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Keputusan <span class="text-red-500">*</span></label>
                <div class="flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="keputusan" value="lulus" class="w-4 h-4 text-green-600" required>
                        <span class="text-green-700 font-semibold">Lulus</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="keputusan" value="tolak" class="w-4 h-4 text-red-600">
                        <span class="text-red-700 font-semibold">Tidak Lulus</span>
                    </label>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ulasan</label>
                <textarea name="ulasan" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-fuchsia-400 outline-none" placeholder="Masukkan ulasan atau sebab keputusan..."></textarea>
                <p class="text-xs text-gray-400 mt-1">Wajib diisi jika memilih Tidak Lulus.</p>
            </div>
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="document.getElementById('modal-perjanjian-pengesahan').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-fuchsia-600 text-white rounded-lg hover:bg-fuchsia-700 text-sm">Simpan Keputusan</button>
            </div>
        </form>
    </div>
</div>
@endif

@if ($canManagePerjanjianReview && $hasRejectedDocuments)
<div id="modal-perjanjian-return-feedback" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-1">Pulangkan Maklum Balas Kepada Peserta</h3>
        <p class="text-sm text-gray-500 mb-4">Sekurang-kurangnya satu dokumen ditolak. Nyatakan pembetulan yang perlu dibuat peserta sebelum semakan semula.</p>
        <form action="{{ route('perjanjian.return-feedback', $permohonan->id) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Pembetulan <span class="text-red-500">*</span></label>
                <textarea name="catatan" rows="4" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-red-400 outline-none" placeholder="Contoh: Sila kemas kini dokumen yang ditolak mengikut catatan semakan pada setiap dokumen."></textarea>
            </div>
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="document.getElementById('modal-perjanjian-return-feedback').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm">Pulangkan Kepada Peserta</button>
            </div>
        </form>
    </div>
</div>
@endif

@section('extra_js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const verificationScrollKey = 'perjanjian-verification-scroll:' + window.location.pathname + window.location.search;
        const autoRefreshEnabled = @json(auth()->user()?->role === 'participant');
        const initialWatchSignature = @json($watchSignature ?? null);
        const alertBox = document.getElementById('perjanjian-alert');
        const uploadedCount = document.getElementById('uploaded-count');
        const verifiedCount = document.getElementById('verified-count');
        const rejectedCount = document.getElementById('rejected-count');
        const progressSummary = document.getElementById('participant-progress-summary');
        const progressPill = document.getElementById('participant-progress-pill');
        const progressBar = document.getElementById('participant-progress-bar');
        const submitForm = document.getElementById('participant-submit-form');
        const submitButton = document.getElementById('participant-submit-button');
        const submitHelp = document.getElementById('participant-submit-help');
        const submittedNotice = document.getElementById('participant-submitted-notice');

        const savedVerificationScroll = sessionStorage.getItem(verificationScrollKey);

        if (savedVerificationScroll !== null) {
            const scrollTop = Number(savedVerificationScroll);

            sessionStorage.removeItem(verificationScrollKey);

            window.requestAnimationFrame(function () {
                window.scrollTo({ top: Number.isFinite(scrollTop) ? scrollTop : 0, behavior: 'auto' });

                window.requestAnimationFrame(function () {
                    window.scrollTo({ top: Number.isFinite(scrollTop) ? scrollTop : 0, behavior: 'auto' });
                });
            });
        }

        const statusStyles = {
            belum_muat_naik: 'bg-gray-100 text-gray-700',
            lulus: 'bg-emerald-100 text-emerald-700',
            tolak: 'bg-red-100 text-red-700',
            menunggu: 'bg-emerald-100 text-emerald-700',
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

            alertBox.className = 'rounded-2xl border p-4 text-sm shadow-sm ' + styles;
            alertBox.textContent = message;
            alertBox.classList.remove('hidden');
        }

        function renderStatusBadge(statusKey, statusLabel) {
            const style = statusStyles[statusKey] || statusStyles.belum_muat_naik;
            const normalizedLabel = ['lulus', 'menunggu'].includes(statusKey) ? 'Sedia Dilihat' : statusLabel;

            return '<span class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold ' + style + '">' + escapeHtml(normalizedLabel) + '</span>';
        }

        function renderUploadedActions(documentData) {
            if (!documentData.preview_url && !documentData.download_url) {
                return '';
            }

            const links = [];

            if (documentData.preview_url) {
                links.push('<a target="_blank" href="' + escapeHtml(documentData.preview_url) + '" class="perjanjian-view-button inline-flex items-center gap-1.5 rounded-2xl px-4 py-2.5 text-sm font-semibold transition"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>Lihat</a>');
            }

            if (documentData.download_url) {
                links.push('<a href="' + escapeHtml(documentData.download_url) + '" class="perjanjian-download-button inline-flex items-center rounded-2xl px-4 py-2.5 text-sm font-semibold transition">Muat Turun</a>');
            }

            return links.join('');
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

            if (progressPill) {
                progressPill.textContent = stats.progress_percent + '%';
            }

            if (progressBar) {
                progressBar.style.width = stats.progress_percent + '%';
            }

            if (submitButton) {
                submitButton.classList.remove('perjanjian-role-action', 'bg-amber-600', 'hover:bg-amber-700');

                if (stats.all_participant_uploaded) {
                    submitButton.classList.add('perjanjian-role-action');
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
            const uploadPanel = card.querySelector('[data-role="upload-panel"]');
            const fileName = card.querySelector('[data-role="file-name"]');
            const uploadedName = card.querySelector('[data-role="uploaded-name"]');
            const verificationForm = card.querySelector('.js-verification-form');
            const verificationNoteText = verificationNote ? verificationNote.querySelector('span') : null;

            if (badge) {
                badge.innerHTML = renderStatusBadge(documentData.status_key, documentData.status_label);
            }

            if (uploadedAt) {
                if (documentData.uploaded_at) {
                    uploadedAt.textContent = 'Dimuat naik: ' + documentData.uploaded_at;
                    uploadedAt.classList.remove('invisible');
                } else {
                    uploadedAt.textContent = 'Belum dimuat naik';
                    uploadedAt.classList.add('invisible');
                }
            }

            if (uploadedName) {
                uploadedName.textContent = documentData.uploaded_original_name || 'Belum ada fail dimuat naik';
            }

            if (verificationNote) {
                if (documentData.verification_note) {
                    if (verificationNoteText) {
                        verificationNoteText.textContent = 'Catatan semakan: ' + documentData.verification_note;
                    }
                    verificationNote.classList.remove('hidden');
                } else {
                    if (verificationNoteText) {
                        verificationNoteText.textContent = '';
                    }
                    verificationNote.classList.add('hidden');
                }
            }

            if (uploadedActions) {
                uploadedActions.innerHTML = renderUploadedActions(documentData);
            }

            if (uploadPanel) {
                uploadPanel.classList.remove('perjanjian-upload-panel-active', 'perjanjian-upload-panel-success', 'perjanjian-upload-panel-error');
                uploadPanel.classList.add('border-slate-300', 'bg-slate-50');
            }

            if (fileName) {
                fileName.textContent = documentData.uploaded_original_name || 'No file chosen';
                fileName.className = 'perjanjian-file-name truncate text-sm';
            }

            if (feedback) {
                feedback.textContent = 'Muat naik selesai.';
                feedback.className = 'perjanjian-upload-feedback mt-3 text-sm font-medium text-emerald-700';
            }

            if (verificationForm && ['lulus', 'tolak'].includes(documentData.status_key)) {
                verificationForm.remove();
            }
        }

        async function verifyDocument(form, submitter) {
            const card = form.closest('[data-document-card]');
            const feedback = form.querySelector('[data-role="verification-feedback"]');
            const buttons = Array.from(form.querySelectorAll('button[type="submit"]'));
            const formData = new FormData(form);
            const requestUrl = form.getAttribute('action') || form.action;

            if (!card || !submitter) {
                return;
            }

            formData.set('action', submitter.value);

            buttons.forEach(function (button) {
                button.disabled = true;
            });

            if (feedback) {
                feedback.textContent = 'Sedang menyimpan semakan...';
                feedback.className = 'text-sm font-medium text-sky-700';
                feedback.classList.remove('hidden');
            }

            try {
                const response = await fetch(requestUrl, {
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
                    throw new Error(validationError || payload.message || 'Semakan dokumen gagal disimpan.');
                }

                updateDocumentCard(card, payload.document);
                updateStats(payload.stats);
                showAlert('success', payload.message || 'Status dokumen berjaya dikemaskini.');

                if (payload.can_sahkan_to_ketua_pmo === true) {
                    window.location.reload();
                    return;
                }
            } catch (error) {
                if (feedback) {
                    feedback.textContent = error.message || 'Semakan dokumen gagal disimpan.';
                    feedback.className = 'text-sm font-medium text-red-700';
                    feedback.classList.remove('hidden');
                }

                showAlert('error', error.message || 'Semakan dokumen gagal disimpan.');
            } finally {
                buttons.forEach(function (button) {
                    button.disabled = false;
                });
            }
        }

        async function uploadDocument(form, fileInput) {
            const card = form.closest('[data-document-card]');
            const feedback = form.querySelector('[data-role="upload-feedback"]');
            const uploadPanel = form.querySelector('[data-role="upload-panel"]');
            const fileName = form.querySelector('[data-role="file-name"]');
            const formData = new FormData(form);
            const requestUrl = form.getAttribute('action') || form.action;

            if (!card || !fileInput.files || fileInput.files.length === 0) {
                return;
            }

            fileInput.disabled = true;

            if (uploadPanel) {
                uploadPanel.classList.remove('border-slate-300', 'bg-slate-50', 'perjanjian-upload-panel-success', 'perjanjian-upload-panel-error');
                uploadPanel.classList.add('perjanjian-upload-panel-active');
            }

            if (fileName) {
                fileName.textContent = fileInput.files[0].name;
                fileName.className = 'perjanjian-file-name truncate text-sm text-sky-700';
            }

            if (feedback) {
                feedback.textContent = 'Sedang memuat naik...';
                feedback.className = 'perjanjian-upload-feedback mt-3 text-sm font-medium text-sky-700';
            }

            try {
                const response = await fetch(requestUrl, {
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
                if (uploadPanel) {
                    uploadPanel.classList.remove('perjanjian-upload-panel-active', 'perjanjian-upload-panel-success');
                    uploadPanel.classList.add('perjanjian-upload-panel-error');
                }

                if (fileName) {
                    fileName.className = 'perjanjian-file-name truncate text-sm text-red-700';
                }

                if (feedback) {
                    feedback.textContent = error.message;
                    feedback.className = 'perjanjian-upload-feedback mt-3 text-sm font-medium text-red-700';
                }

                showAlert('error', error.message || 'Muat naik dokumen gagal.');
            } finally {
                fileInput.value = '';
                fileInput.disabled = false;
            }
        }

        document.querySelectorAll('.js-auto-upload-form').forEach(function (form) {
            const fileInput = form.querySelector('[data-role="file-input"]');
            const fileName = form.querySelector('[data-role="file-name"]');
            const uploadPanel = form.querySelector('[data-role="upload-panel"]');

            if (!fileInput) {
                return;
            }

            fileInput.addEventListener('change', function () {
                if (fileName && fileInput.files && fileInput.files[0]) {
                    fileName.textContent = fileInput.files[0].name;
                    fileName.className = 'perjanjian-file-name truncate text-sm text-slate-900';
                }

                if (uploadPanel) {
                    uploadPanel.classList.remove('perjanjian-upload-panel-error', 'perjanjian-upload-panel-success');
                    uploadPanel.classList.add('perjanjian-upload-panel-active');
                }

                uploadDocument(form, fileInput);
            });
        });

        document.querySelectorAll('.js-verification-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                verifyDocument(form, event.submitter);
            });
        });

        if (autoRefreshEnabled && initialWatchSignature) {
            let watchRequestInFlight = false;
            let currentWatchSignature = String(initialWatchSignature);

            const pollWatchUpdates = async function () {
                if (watchRequestInFlight || document.visibilityState === 'hidden') {
                    return;
                }

                watchRequestInFlight = true;

                try {
                    const watchUrl = new URL(window.location.href);
                    watchUrl.searchParams.set('watch', '1');

                    const response = await fetch(watchUrl.toString(), {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) {
                        return;
                    }

                    const payload = await response.json().catch(function () {
                        return {};
                    });

                    if (payload.watch_signature && payload.watch_signature !== currentWatchSignature) {
                        window.location.reload();
                        return;
                    }

                    if (payload.watch_signature) {
                        currentWatchSignature = String(payload.watch_signature);
                    }
                } catch (_error) {
                    // Ignore transient polling errors.
                } finally {
                    watchRequestInFlight = false;
                }
            };

            window.setInterval(pollWatchUpdates, 8000);

            document.addEventListener('visibilitychange', function () {
                if (document.visibilityState === 'visible') {
                    pollWatchUpdates();
                }
            });
        }
    });
</script>
@endsection
