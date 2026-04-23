@extends('layouts.app')

@section('title', 'Fasa Serahan Dokumen - SP3-POC PQC')
@section('page_title', 'Fasa Serahan Dokumen')

@section('extra_css')
<style>
    .serahan-shell {
        --serahan-start: #1d4ed8;
        --serahan-end: #1e3a8a;
        --serahan-accent: #2563eb;
        --serahan-soft: #dbeafe;
        --serahan-soft-border: #bfdbfe;
        --serahan-accent-rgb: 37, 99, 235;
        --serahan-accent-strong-rgb: 30, 58, 138;
        background:
            radial-gradient(circle at top left, rgba(var(--serahan-accent-rgb), 0.08), transparent 28%),
            radial-gradient(circle at bottom right, rgba(var(--serahan-accent-strong-rgb), 0.08), transparent 24%);
    }

    .serahan-role-hero {
        background: linear-gradient(135deg, var(--serahan-start), var(--serahan-end));
        border-color: rgba(var(--serahan-accent-rgb), 0.28);
    }

    .serahan-role-chip {
        background-color: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.2);
    }

    .serahan-role-back {
        color: var(--serahan-end);
    }

    .serahan-role-back:hover {
        background-color: var(--serahan-soft);
    }

    .serahan-accent-card {
        border-color: rgba(var(--serahan-accent-rgb), 0.14);
    }

    .serahan-accent-label,
    .serahan-section-label {
        color: var(--serahan-accent);
    }

    .serahan-accent-icon {
        background-color: rgba(var(--serahan-accent-rgb), 0.1);
        color: var(--serahan-accent);
    }

    .serahan-progress-pill,
    .serahan-role-action {
        background: linear-gradient(135deg, var(--serahan-start), var(--serahan-end));
        color: #ffffff;
    }

    .serahan-role-action:hover {
        filter: brightness(1.03);
    }

    .serahan-role-outline {
        background-color: rgba(var(--serahan-accent-rgb), 0.08);
        color: var(--serahan-accent);
    }

    .serahan-role-outline:hover {
        background-color: rgba(var(--serahan-accent-rgb), 0.14);
    }

    .serahan-document-stripe {
        background: linear-gradient(90deg, rgba(var(--serahan-accent-rgb), 0.9), var(--serahan-accent), var(--serahan-end));
    }

    .serahan-document-list {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 0.9rem;
    }

    @media (min-width: 1280px) {
        .serahan-document-list {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
        }
    }

    .serahan-view-button {
        background-color: rgba(37, 99, 235, 0.08);
        color: #2563eb;
    }

    .serahan-view-button:hover {
        background-color: rgba(37, 99, 235, 0.14);
    }

    .serahan-download-button {
        background: linear-gradient(135deg, var(--serahan-start), var(--serahan-end));
        color: #ffffff;
    }

    .serahan-download-button:hover {
        filter: brightness(1.03);
    }

    .serahan-stat-card,
    .serahan-document-card,
    .serahan-progress-card,
    .serahan-submit-card {
        transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
    }

    .serahan-stat-card:hover,
    .serahan-document-card:hover,
    .serahan-progress-card:hover,
    .serahan-submit-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
    }

    .serahan-upload-panel {
        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .serahan-upload-panel-active {
        border-color: var(--serahan-accent) !important;
        background-color: rgba(var(--serahan-accent-rgb), 0.08) !important;
    }

    .serahan-upload-panel-success {
        border-color: #34d399 !important;
        background-color: #ecfdf5 !important;
    }

    .serahan-upload-panel-error {
        border-color: #fca5a5 !important;
        background-color: #fef2f2 !important;
    }

    .serahan-upload-panel:focus-within {
        border-color: var(--serahan-accent);
        background-color: rgba(var(--serahan-accent-rgb), 0.08);
        box-shadow: 0 0 0 4px rgba(var(--serahan-accent-rgb), 0.08);
    }

    .serahan-upload-input::file-selector-button {
        margin-right: 0.9rem;
        border: 0;
        border-radius: 9999px;
        background: linear-gradient(135deg, var(--serahan-start), var(--serahan-end));
        color: #ffffff;
        padding: 0.7rem 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: opacity 0.2s ease;
    }

    .serahan-upload-input::file-selector-button:hover {
        opacity: 0.92;
    }

    .serahan-file-picker {
        margin-top: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.9rem;
        border: 1px solid #cbd5e1;
        border-radius: 1rem;
        background-color: #ffffff;
        padding: 0.65rem 0.85rem;
    }

    .serahan-file-trigger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
        background: linear-gradient(135deg, var(--serahan-start), var(--serahan-end));
        color: #ffffff;
        padding: 0.62rem 1.05rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }

    .serahan-file-name {
        min-width: 0;
        color: #475569;
    }

    body[data-theme='dark'] .serahan-shell {
        background:
            radial-gradient(circle at top left, rgba(var(--serahan-accent-rgb), 0.16), transparent 30%),
            radial-gradient(circle at bottom right, rgba(var(--serahan-accent-strong-rgb), 0.15), transparent 26%);
    }

    body[data-theme='dark'] .serahan-stat-card,
    body[data-theme='dark'] .serahan-document-card,
    body[data-theme='dark'] .serahan-progress-card,
    body[data-theme='dark'] .serahan-submit-card {
        border-color: #334155 !important;
        box-shadow: none;
    }

    body[data-theme='dark'] .serahan-upload-panel {
        background-color: rgba(15, 23, 42, 0.65) !important;
        border-color: #475569 !important;
    }

    body[data-theme='dark'] .serahan-upload-panel:focus-within {
        border-color: var(--serahan-accent) !important;
        background-color: rgba(15, 23, 42, 0.9) !important;
        box-shadow: 0 0 0 4px rgba(var(--serahan-accent-rgb), 0.12);
    }

    body[data-theme='dark'] .serahan-file-picker {
        background-color: rgba(15, 23, 42, 0.82);
        border-color: #475569;
    }

    body[data-theme='dark'] .serahan-file-name {
        color: #cbd5e1;
    }

    body[data-theme='dark'] .serahan-view-button {
        background-color: rgba(59, 130, 246, 0.18);
        color: #bfdbfe;
    }

    body[data-theme='dark'] .serahan-view-button:hover {
        background-color: rgba(59, 130, 246, 0.24);
    }
</style>
@endsection

@section('content')
@php
    $activeMilestone = $activeMilestone ?? $currentMilestone;
    $isInteractiveMilestone = $isInteractiveMilestone ?? true;

    $participantDocs = $documents->where('required_uploader', 'participant');

    $participantUploaded = $participantDocs->filter(fn ($doc) => $doc->hasUpload())->count();
    $participantTotal = $participantDocs->count();

    $allParticipantUploaded = $participantTotal > 0 && $participantUploaded === $participantTotal;

    $participantSubmittedAt = $currentMilestone === 100
        ? $permohonan->serahan_100_submitted_at
        : $permohonan->serahan_50_submitted_at;

    $participantSubmitted = !is_null($participantSubmittedAt);

    $uploadedCount = $documents->filter(fn ($doc) => $doc->hasUpload())->count();

    $progressPercent = $participantTotal > 0 ? round(($participantUploaded / $participantTotal) * 100) : 0;
    $sekretariatSubmitted = !is_null($sekretariatSubmittedAt ?? null);

    $allParticipantLulus = $participantTotal > 0 && $participantDocs->every(fn ($doc) => $doc->verification_status === 'lulus');

    $canSahkanToKetuaPmo = auth()->user()?->role === 'sekretariat'
        && $isInteractiveMilestone
        && $participantSubmitted
        && $allParticipantLulus;

    $canApproveSerahan = auth()->user()?->role === 'ketua_pmo'
        && $isInteractiveMilestone
        && $permohonan->status === ($currentMilestone === 100 ? 'Semakan Serahan 100%' : 'Semakan Serahan 50%')
        && $participantSubmitted
        && $sekretariatSubmitted
        && $participantDocs->every(fn ($doc) => $doc->verification_status === 'lulus');

    $isSerahanCorrection = in_array($permohonan->status, ['Ditolak (Pembetulan Serahan 50%)', 'Ditolak (Pembetulan Serahan 100%)'], true);
    $hasRejectedParticipantDoc = $participantDocs->contains(fn ($doc) => $doc->verification_status === 'tolak');
    $showParticipantCorrectionState = !$isStaff && $isSerahanCorrection && !$hasRejectedParticipantDoc;
    $participantSubmissionFinalized = $participantSubmitted && !$isSerahanCorrection;
    $showParticipantSubmitForm = !$participantSubmissionFinalized;

    $verifiedCount = $showParticipantCorrectionState ? 0 : $documents->where('verification_status', 'lulus')->count();
    $rejectedCount = $showParticipantCorrectionState ? $participantTotal : $documents->where('verification_status', 'tolak')->count();

    $rolePalette = match (auth()->user()?->role) {
        'admin' => [
            'start' => '#334155',
            'end' => '#0f172a',
            'accent' => '#475569',
            'soft' => '#e2e8f0',
            'soft_border' => '#cbd5e1',
            'accent_rgb' => '71, 85, 105',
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

<div class="container mx-auto px-4 py-6 serahan-shell" style="--serahan-start: {{ $rolePalette['start'] }}; --serahan-end: {{ $rolePalette['end'] }}; --serahan-accent: {{ $rolePalette['accent'] }}; --serahan-soft: {{ $rolePalette['soft'] }}; --serahan-soft-border: {{ $rolePalette['soft_border'] }}; --serahan-accent-rgb: {{ $rolePalette['accent_rgb'] }}; --serahan-accent-strong-rgb: {{ $rolePalette['accent_strong_rgb'] }};">
    <div class="space-y-6">
        <div class="serahan-role-hero rounded-[28px] border p-8 text-white shadow-md">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="text-3xl font-bold lg:text-4xl">Fasa Serahan Dokumen</h1>
                    <p class="mt-2 text-xl text-white/85">{{ $permohonan->tajuk_cadangan }} • {{ $permohonan->nama_syarikat }}</p>
                    <div class="serahan-role-chip mt-5 inline-flex items-center rounded-full border px-4 py-2 text-sm text-white/95">
                        Milestone dipilih: <span class="ml-2 font-semibold">{{ $currentMilestone }}%</span>
                        @if ($currentMilestone !== $activeMilestone)
                            <span class="ml-2">• Aktif workflow: <span class="font-semibold">{{ $activeMilestone }}%</span></span>
                        @endif
                    </div>
                </div>

                <div class="lg:shrink-0">
                    <a href="{{ route('permohonan.show', $permohonan->id) }}" class="serahan-role-back inline-flex items-center justify-center rounded-2xl bg-white px-6 py-3 text-sm font-semibold transition">
                        Kembali ke Permohonan
                    </a>
                </div>
            </div>
        </div>

        <div id="serahan-alert" class="hidden rounded-2xl border p-4 text-sm shadow-sm"></div>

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

        @if ($showParticipantCorrectionState && $permohonan->catatan_penolakan)
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800 shadow-sm">
                <p class="text-sm font-semibold">Serahan perlu pembetulan</p>
                <p class="mt-1 text-sm">{{ $permohonan->catatan_penolakan }}</p>
            </div>
        @endif

        @if ($canApproveSerahan)
            <div class="rounded-[26px] border border-fuchsia-100 bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="serahan-section-label text-xs font-semibold uppercase tracking-[0.2em]">Kelulusan Ketua PMO</p>
                        <p class="mt-2 text-sm text-slate-600">Semua dokumen milestone {{ $currentMilestone }}% telah disemak oleh sekretariat. Sila buat keputusan untuk meneruskan milestone seterusnya atau memulangkan dokumen untuk pembetulan.</p>
                    </div>
                    <button type="button" onclick="document.getElementById('modal-serahan-pengesahan').classList.remove('hidden')" class="serahan-role-action inline-flex items-center justify-center rounded-2xl px-5 py-3 text-sm font-semibold text-white transition">
                        Kemaskini Kelulusan
                    </button>
                </div>
            </div>
        @endif

        @if ($canSahkanToKetuaPmo)
            <div class="rounded-[26px] border {{ $sekretariatSubmitted ? 'border-emerald-200 bg-emerald-50' : 'border-teal-200 bg-teal-50' }} p-5 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] {{ $sekretariatSubmitted ? 'text-emerald-700' : 'text-teal-700' }}">Pengesahan Sekretariat ke Ketua PMO</p>
                        @if ($sekretariatSubmitted)
                            <p class="mt-2 text-sm text-emerald-800">Pengesahan telah dihantar kepada Ketua PMO pada <strong>{{ ($sekretariatSubmittedAt ?? null)?->format('d/m/Y H:i') }}</strong>. Ketua PMO kini boleh membuat keputusan.</p>
                        @else
                            <p class="mt-2 text-sm text-teal-800">Semua dokumen milestone {{ $currentMilestone }}% telah disahkan Lulus. Hantar pengesahan kepada Ketua PMO untuk mendapatkan kelulusan muktamad.</p>
                        @endif
                    </div>
                    @if (!$sekretariatSubmitted)
                        <form action="{{ route('serahan.sekretariat-sahkan', $permohonan->id) }}" method="POST" class="shrink-0">
                            @csrf
                            <button type="submit" class="serahan-role-action inline-flex items-center justify-center rounded-2xl px-5 py-3 text-sm font-semibold text-white transition">
                                Sahkan &amp; Hantar ke Ketua PMO
                            </button>
                        </form>
                    @else
                        <span class="inline-flex items-center gap-2 rounded-2xl bg-emerald-100 px-4 py-2.5 text-sm font-semibold text-emerald-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Telah Dihantar
                        </span>
                    @endif
                </div>
            </div>
        @endif

        @if (!$isStaff && !$isInteractiveMilestone)
            <div class="rounded-2xl border border-blue-200 bg-blue-50 p-4 text-blue-900 shadow-sm">
                Anda sedang melihat dokumen milestone {{ $currentMilestone }}% dalam mod rujukan. Muat naik dan penghantaran hanya dibenarkan pada milestone aktif workflow ({{ $activeMilestone }}%).
            </div>
        @endif

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 2xl:grid-cols-4">
            <div class="serahan-stat-card serahan-accent-card rounded-[24px] border bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="serahan-accent-label text-xs font-semibold uppercase tracking-[0.2em]">Jumlah Dokumen</p>
                        <p class="mt-3 text-3xl font-bold text-slate-900">{{ $documents->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="serahan-stat-card serahan-accent-card rounded-[24px] border bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="serahan-accent-label text-xs font-semibold uppercase tracking-[0.2em]">Dokumen Dimuat Naik</p>
                        <p id="uploaded-count" class="mt-3 text-3xl font-bold text-slate-900">{{ $uploadedCount }}/{{ $documents->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="serahan-stat-card serahan-accent-card rounded-[24px] border bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="serahan-accent-label text-xs font-semibold uppercase tracking-[0.2em]">Lulus Semakan</p>
                        <p id="verified-count" class="mt-3 text-3xl font-bold text-slate-900">{{ $verifiedCount }}</p>
                    </div>
                </div>
            </div>

            <div class="serahan-stat-card serahan-accent-card rounded-[24px] border bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="serahan-accent-label text-xs font-semibold uppercase tracking-[0.2em]">Ditolak</p>
                        <p id="rejected-count" class="mt-3 text-3xl font-bold text-slate-900">{{ $rejectedCount }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if (!$isStaff && $isInteractiveMilestone)
            <div class="grid items-start gap-4 xl:grid-cols-[1.55fr,0.95fr]">
                <div class="serahan-progress-card serahan-accent-card self-start rounded-[26px] border bg-white p-5 shadow-sm">
                    <div class="flex flex-col gap-5">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="serahan-section-label text-xs font-semibold uppercase tracking-[0.2em]">Progress Milestone {{ $currentMilestone }}%</p>
                                <p id="participant-progress-summary" class="mt-2 text-2xl font-bold text-slate-900">{{ $participantUploaded }}/{{ $participantTotal }} dokumen lengkap</p>
                            </div>
                            <div id="participant-progress-percent" class="serahan-progress-pill inline-flex items-center rounded-2xl px-4 py-2 text-lg font-semibold text-white">
                                {{ $progressPercent }}%
                            </div>
                        </div>

                        <div class="w-full rounded-full bg-slate-100 p-1">
                            <div id="participant-progress-bar" class="serahan-document-stripe h-3 rounded-full transition-all duration-300" style="width: {{ $progressPercent }}%"></div>
                        </div>
                    </div>
                </div>

                <div id="participant-submission-panel" class="serahan-submit-card serahan-accent-card rounded-[26px] border bg-gradient-to-br from-white to-slate-50 p-5 shadow-sm">
                    <div id="participant-submitted-notice" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-4 text-sm text-emerald-800 {{ $participantSubmissionFinalized ? '' : 'hidden' }}">
                        @if ($participantSubmissionFinalized)
                            Dokumen milestone {{ $currentMilestone }}% telah dihantar pada {{ $participantSubmittedAt?->format('d/m/Y H:i') }}.
                        @endif
                    </div>

                    <form id="participant-submit-form" action="{{ route('serahan.submit', $permohonan->id) }}" method="POST" class="space-y-3 {{ $showParticipantSubmitForm ? '' : 'hidden' }}">
                        @csrf
                        <button type="submit" id="participant-submit-button" class="w-full rounded-2xl px-4 py-3.5 text-sm font-semibold text-white shadow-sm transition {{ $allParticipantUploaded ? 'serahan-role-action' : 'bg-amber-600 hover:bg-amber-700' }}">
                            {{ $isSerahanCorrection ? 'Hantar Semula Dokumen Milestone '.$currentMilestone.'%' : 'Hantar Dokumen Milestone '.$currentMilestone.'%' }}
                        </button>
                        <p id="participant-submit-help" class="text-sm leading-6 {{ $allParticipantUploaded ? 'text-slate-500' : 'text-amber-700' }}">
                            {{ $allParticipantUploaded ? ($isSerahanCorrection ? 'Semua dokumen lengkap. Klik butang ini untuk hantar semula selepas pembetulan.' : 'Semua dokumen lengkap. Klik butang ini untuk penghantaran rasmi.') : 'Sebahagian dokumen masih belum dimuat naik. Lengkapkan semua dokumen dahulu.' }}
                        </p>
                    </form>
                </div>
            </div>
        @endif

        <div class="space-y-6">
            <div>
                <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="serahan-section-label text-xs font-semibold uppercase tracking-[0.2em]">Senarai Dokumen</p>
                        <h2 class="mt-1 text-2xl font-bold text-slate-900">Dokumen Milestone {{ $currentMilestone }}%</h2>
                    </div>
                    <div class="serahan-role-outline inline-flex items-center rounded-full px-4 py-2 text-sm font-medium">
                        {{ $participantTotal }} dokumen diperlukan
                    </div>
                </div>

                <div class="serahan-document-list">
                    @foreach ($participantDocs as $doc)
                        <div class="serahan-document-card serahan-accent-card overflow-hidden rounded-[22px] border bg-white p-4 shadow-sm" data-document-card data-document-id="{{ $doc->id }}">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-lg font-bold text-slate-900">{{ $doc->document_name }}</h3>
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-600">PDF sahaja</span>
                                    </div>
                                    <p data-role="uploaded-at" class="mt-1 text-sm text-slate-500 {{ $doc->uploaded_at ? '' : 'hidden' }}">
                                        @if ($doc->uploaded_at)
                                            Dimuat naik: {{ $doc->uploaded_at->format('d/m/Y H:i') }}
                                        @endif
                                    </p>
                                </div>

                                <div class="flex shrink-0 flex-wrap items-center gap-2 lg:justify-end">
                                    <div data-role="status-badge" class="shrink-0">
                                        @if (!$doc->uploaded_file_path)
                                            <span class="inline-flex rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700">Belum Muat Naik</span>
                                        @elseif ($showParticipantCorrectionState)
                                            <span class="inline-flex rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">Perlu Pembetulan</span>
                                        @elseif (!$isStaff && $doc->verification_status === 'tolak')
                                            <span class="inline-flex rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">Perlu Pembetulan</span>
                                        @elseif ($doc->verification_status === 'lulus')
                                            <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Sedia Dilihat</span>
                                        @elseif ($doc->verification_status === 'tolak')
                                            <span class="inline-flex rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">Ditolak</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Sedia Dilihat</span>
                                        @endif
                                    </div>

                                    @if ($doc->template_filename && !in_array(auth()->user()?->role, ['sekretariat', 'ketua_pmo'], true))
                                        <a href="{{ route('serahan.template.download', [$permohonan->id, $doc->id]) }}" class="serahan-role-outline inline-flex items-center rounded-2xl px-4 py-2.5 text-sm font-semibold transition">
                                            Template
                                        </a>
                                    @endif

                                    <div data-role="uploaded-actions" class="contents">
                                        @if ($doc->uploaded_file_path)
                                            <a target="_blank" href="{{ route('serahan.document.preview', [$permohonan->id, $doc->id]) }}" class="serahan-view-button inline-flex items-center gap-1.5 rounded-2xl px-4 py-2.5 text-sm font-semibold transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                Lihat
                                            </a>
                                            <a href="{{ route('serahan.document.download', [$permohonan->id, $doc->id]) }}" class="serahan-download-button inline-flex items-center rounded-2xl px-4 py-2.5 text-sm font-semibold transition">
                                                Muat Turun
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div data-role="verification-note" class="mt-3 rounded-2xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700 {{ $doc->verification_note ? '' : 'hidden' }}">
                                @if ($doc->verification_note)
                                    Catatan semakan: {{ $doc->verification_note }}
                                @endif
                            </div>

                            @if (!$isStaff && $isInteractiveMilestone)
                                <form action="{{ route('serahan.upload', [$permohonan->id, $doc->id]) }}" method="POST" enctype="multipart/form-data" class="js-auto-upload-form mt-6 border-t border-slate-200 pt-5" data-document-id="{{ $doc->id }}">
                                    @csrf
                                    <div data-role="upload-panel" class="serahan-upload-panel rounded-[24px] border border-dashed border-slate-300 bg-slate-50 p-4">
                                        <div class="flex items-start gap-4">
                                            <div class="rounded-2xl bg-white p-3 text-slate-700 shadow-sm">
                                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 16V4m0 0l-4 4m4-4l4 4M5 16v2a2 2 0 002 2h10a2 2 0 002-2v-2"></path>
                                                </svg>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <label for="serahan-file-{{ $doc->id }}" class="block text-sm font-semibold text-slate-900">{{ $doc->uploaded_file_path ? 'Muat naik semula dokumen' : 'Pilih fail untuk dimuat naik' }}</label>
                                                <div class="serahan-file-picker">
                                                    <label class="serahan-file-trigger" for="serahan-file-{{ $doc->id }}">Choose File</label>
                                                    <span data-role="file-name" class="serahan-file-name truncate text-sm">{{ $doc->uploaded_original_name ?: ($doc->uploaded_file_path ? basename($doc->uploaded_file_path) : 'No file chosen') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <input id="serahan-file-{{ $doc->id }}" type="file" name="file" accept="application/pdf" required class="serahan-upload-input sr-only" data-role="file-input">
                                    </div>
                                    <p data-role="upload-feedback" class="mt-3 hidden text-sm font-medium"></p>
                                </form>
                            @endif

                            @if (($canVerifySerahan ?? false) && $doc->uploaded_file_path && !in_array($doc->verification_status, ['lulus', 'tolak'], true))
                                <form action="{{ route('serahan.verify', [$permohonan->id, $doc->id]) }}" method="POST" class="js-verification-form mt-4 space-y-3 border-t pt-4">
                                    @csrf
                                    @method('PATCH')
                                    <textarea name="verification_note" rows="2" placeholder="Catatan (wajib jika tolak)" class="w-full text-xs border border-gray-300 rounded p-2"></textarea>
                                    <p data-role="verification-feedback" class="text-sm font-medium hidden"></p>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="submit" name="action" value="lulus" class="px-2 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700 text-xs font-medium">Lulus</button>
                                        <button type="submit" name="action" value="tolak" class="px-2 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-medium">Tolak</button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@if ($canApproveSerahan)
<div id="modal-serahan-pengesahan" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-1">Kelulusan Serahan — Ketua PMO</h3>
        <p class="text-sm text-gray-500 mb-4">Keputusan ini akan menentukan sama ada serahan milestone {{ $currentMilestone }}% diterima atau dipulangkan untuk pembetulan.</p>
        <form action="{{ route('serahan.pengesahan', $permohonan->id) }}?milestone={{ $currentMilestone }}" method="POST">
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
                <button type="button" onclick="document.getElementById('modal-serahan-pengesahan').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-fuchsia-600 text-white rounded-lg hover:bg-fuchsia-700 text-sm">Simpan Keputusan</button>
            </div>
        </form>
    </div>
</div>
@endif

@section('extra_js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const verificationScrollKey = 'serahan-verification-scroll:' + window.location.pathname + window.location.search;
        const autoRefreshEnabled = @json(auth()->user()?->role === 'participant');
        const initialWatchSignature = @json($watchSignature ?? null);
        const alertBox = document.getElementById('serahan-alert');
        const uploadedCount = document.getElementById('uploaded-count');
        const verifiedCount = document.getElementById('verified-count');
        const rejectedCount = document.getElementById('rejected-count');
        const progressSummary = document.getElementById('participant-progress-summary');
        const progressBar = document.getElementById('participant-progress-bar');
        const progressPercent = document.getElementById('participant-progress-percent');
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
            perlu_pembetulan: 'bg-red-100 text-red-700',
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
                links.push('<a target="_blank" href="' + escapeHtml(documentData.preview_url) + '" class="serahan-view-button inline-flex items-center gap-1.5 rounded-2xl px-4 py-2.5 text-sm font-semibold transition"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>Lihat</a>');
            }

            if (documentData.download_url) {
                links.push('<a href="' + escapeHtml(documentData.download_url) + '" class="serahan-download-button inline-flex items-center rounded-2xl px-4 py-2.5 text-sm font-semibold transition">Muat Turun</a>');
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
            if (progressBar) {
                progressBar.style.width = stats.progress_percent + '%';
            }
            if (progressPercent) {
                progressPercent.textContent = stats.progress_percent + '%';
            }

            if (submitButton) {
                submitButton.classList.remove('serahan-role-action', 'bg-amber-600', 'hover:bg-amber-700');
                if (stats.all_participant_uploaded) {
                    submitButton.classList.add('serahan-role-action');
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
                    submitHelp.textContent = 'Sebahagian dokumen masih belum dimuat naik. Lengkapkan semua dokumen dahulu.';
                }
            }

            if (submitForm && submittedNotice) {
                if (stats.participant_submitted && stats.participant_submitted_at) {
                    submittedNotice.textContent = 'Dokumen milestone telah dihantar pada ' + stats.participant_submitted_at + '.';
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

            if (uploadedName) {
                uploadedName.textContent = documentData.uploaded_original_name || 'Belum ada fail dimuat naik';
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

            if (uploadPanel) {
                uploadPanel.classList.remove('serahan-upload-panel-active', 'serahan-upload-panel-success', 'serahan-upload-panel-error');
                uploadPanel.classList.add('border-slate-300', 'bg-slate-50');
            }

            if (fileName) {
                fileName.textContent = documentData.uploaded_original_name || 'No file chosen';
                fileName.className = 'serahan-file-name truncate text-sm';
            }

            if (feedback) {
                feedback.textContent = 'Muat naik selesai.';
                feedback.className = 'mt-3 text-sm font-medium text-emerald-700';
            }

            if (verificationForm && ['lulus', 'tolak'].includes(documentData.status_key)) {
                verificationForm.remove();
            }
        }

        window.serahanPageHelpers = {
            updateDocumentCard,
            updateStats,
            showAlert,
        };

        async function uploadDocument(form, fileInput) {
            const card = form.closest('[data-document-card]');
            const feedback = form.querySelector('[data-role="upload-feedback"]');
            const uploadPanel = form.querySelector('[data-role="upload-panel"]');
            const fileName = form.querySelector('[data-role="file-name"]');
            const formData = new FormData(form);

            if (!card || !fileInput.files || fileInput.files.length === 0) {
                return;
            }

            fileInput.disabled = true;

            if (uploadPanel) {
                uploadPanel.classList.remove('border-slate-300', 'bg-slate-50', 'serahan-upload-panel-success', 'serahan-upload-panel-error');
                uploadPanel.classList.add('serahan-upload-panel-active');
            }

            if (fileName) {
                fileName.textContent = fileInput.files[0].name;
                fileName.className = 'serahan-file-name truncate text-sm text-sky-700';
            }

            if (feedback) {
                feedback.textContent = 'Sedang memuat naik...';
                feedback.className = 'mt-3 text-sm font-medium text-sky-700';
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
                if (uploadPanel) {
                    uploadPanel.classList.remove('serahan-upload-panel-active', 'serahan-upload-panel-success');
                    uploadPanel.classList.add('serahan-upload-panel-error');
                }

                if (fileName) {
                    fileName.className = 'serahan-file-name truncate text-sm text-red-700';
                }

                if (feedback) {
                    feedback.textContent = error.message;
                    feedback.className = 'mt-3 text-sm font-medium text-red-700';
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
                    fileName.className = 'serahan-file-name truncate text-sm text-slate-900';
                }

                if (uploadPanel) {
                    uploadPanel.classList.remove('serahan-upload-panel-error', 'serahan-upload-panel-success');
                    uploadPanel.classList.add('serahan-upload-panel-active');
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

            window.serahanPageHelpers?.updateDocumentCard(card, payload.document);
            window.serahanPageHelpers?.updateStats(payload.stats);
            window.serahanPageHelpers?.showAlert('success', payload.message || 'Status dokumen berjaya dikemaskini.');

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

            window.serahanPageHelpers?.showAlert('error', error.message || 'Semakan dokumen gagal disimpan.');
        } finally {
            buttons.forEach(function (button) {
                button.disabled = false;
            });
        }
    }
</script>
@endsection
