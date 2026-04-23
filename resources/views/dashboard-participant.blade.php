@extends('layouts.app')

@section('title', 'Dashboard - SP3-POC PQC')
@section('page_title', 'Dashboard')

@section('extra_css')
<style>
    body[data-theme='dark'] .participant-phase-overview {
        border-color: #334155 !important;
        background: linear-gradient(180deg, rgba(30, 41, 59, 0.98), rgba(15, 23, 42, 0.98)) !important;
    }

    body[data-theme='dark'] .participant-phase-progress-track {
        background-color: #334155 !important;
    }

    body[data-theme='dark'] .participant-phase-progress-fill {
        background: linear-gradient(90deg, #60a5fa, #818cf8) !important;
    }

    body[data-theme='dark'] .participant-phase-card {
        border-color: #334155 !important;
        background-color: #1e293b !important;
    }

    body[data-theme='dark'] .participant-phase-card-active {
        border-color: rgba(99, 102, 241, 0.55) !important;
        background: linear-gradient(180deg, #1e293b, #172554) !important;
        box-shadow: 0 10px 24px rgba(30, 64, 175, 0.22);
    }

    body[data-theme='dark'] .participant-phase-pill {
        background-color: rgba(255, 255, 255, 0.14) !important;
        color: #dbeafe !important;
    }

    body[data-theme='dark'] .participant-phase-card .text-gray-400 {
        color: #94a3b8 !important;
    }

    body[data-theme='dark'] .participant-phase-card .text-gray-500 {
        color: #cbd5e1 !important;
    }

    body[data-theme='dark'] .participant-phase-card .text-indigo-600 {
        color: #a5b4fc !important;
    }

    body[data-theme='dark'] .participant-phase-card .text-green-600 {
        color: #4ade80 !important;
    }

    body[data-theme='dark'] .participant-phase-card .text-amber-600 {
        color: #fbbf24 !important;
    }

    body[data-theme='dark'] .participant-phase-card .text-red-600 {
        color: #f87171 !important;
    }
</style>
@endsection

@section('content')
<!-- Welcome Section -->
<div class="mb-8">
    <div class="bg-gradient-to-r from-blue-700 to-indigo-900 rounded-lg shadow-lg p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ auth()->user()->company_name }}!</h1>
        <p class="text-blue-100">Pantau Status Permohonan POC PQC Anda</p>
        <p class="text-blue-100 text-sm mt-4">Tarikh hari ini: <strong>{{ now()->format('d/m/Y') }}</strong></p>
    </div>
</div>

{{-- @if ($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
        <h3 class="text-red-800 font-semibold mb-2">Ralat:</h3>
        <ul class="list-disc list-inside text-red-700 text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif --}}

{{-- @if (session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
        <p class="text-green-800 font-semibold">{{ session('success') }}</p>
    </div>
@endif

@if (session('warning'))
    <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <p class="text-yellow-800 font-semibold">{{ session('warning') }}</p>
    </div>
@endif --}}

@if ($application)
    @php
        $currentStatus = $application->status;
        $hasPerjanjianParticipantUploads = $application->perjanjianDocuments()
            ->where('required_uploader', 'participant')
            ->whereNotNull('uploaded_file_path')
            ->exists();
        $isPerjanjianCorrection = $application->status === 'Ditolak (Pembetulan)'
            && (!is_null($application->perjanjian_submitted_at) || $hasPerjanjianParticipantUploads);
        $isInitialApplicationCorrection = $application->status === 'Ditolak (Pembetulan)' && !$isPerjanjianCorrection;
        $isInitialApplicationRework = $application->is_initial_application_rework;

        $applicationReviewStatuses = ['Sedang Diproses', 'Menunggu Pengesahan'];
        $perjanjianPhaseStatuses = [
            'Menunggu Dokumen Perjanjian',
            'Menunggu Surat Tawaran',
            'Menunggu Surat Tawaran MKN',
            'Semakan Perjanjian',
            'Selesai Perjanjian',
        ];
        $serahan50PhaseStatuses = [
            'Menunggu Dokumen Serahan 50%',
            'Semakan Serahan 50%',
            'Ditolak (Pembetulan Serahan 50%)',
        ];
        $serahan100PhaseStatuses = [
            'Menunggu Dokumen Serahan 100%',
            'Semakan Serahan 100%',
            'Ditolak (Pembetulan Serahan 100%)',
            'Selesai Serahan Dokumen',
        ];

        $canAccessPerjanjian = in_array($application->status, [
            'Menunggu Dokumen Perjanjian',
            'Menunggu Surat Tawaran',
            'Menunggu Surat Tawaran MKN',
            'Semakan Perjanjian',
            'Selesai Perjanjian',
            'Menunggu Dokumen Serahan 50%',
            'Semakan Serahan 50%',
            'Ditolak (Pembetulan Serahan 50%)',
            'Menunggu Dokumen Serahan 100%',
            'Semakan Serahan 100%',
            'Ditolak (Pembetulan Serahan 100%)',
            'Selesai Serahan Dokumen',
        ], true) || $isPerjanjianCorrection;

        $canClickPerjanjian = $canAccessPerjanjian;

        $canAccessSerahan = in_array($application->status, array_merge(
            $perjanjianPhaseStatuses,
            $serahan50PhaseStatuses,
            $serahan100PhaseStatuses
        ), true) || $isPerjanjianCorrection;

        $canClickSerahan = in_array($application->status, array_merge(
            $perjanjianPhaseStatuses,
            $serahan50PhaseStatuses,
            $serahan100PhaseStatuses
        ), true) || $isPerjanjianCorrection;

        $serahanMilestone = in_array($application->status, [
            'Menunggu Dokumen Serahan 100%',
            'Semakan Serahan 100%',
            'Ditolak (Pembetulan Serahan 100%)',
            'Selesai Serahan Dokumen',
        ], true) ? 100 : 50;

        $isApprovedOrPostApproval = $application->status === 'Diluluskan' || in_array($application->status, [
            'Menunggu Dokumen Perjanjian',
            'Menunggu Surat Tawaran',
            'Menunggu Surat Tawaran MKN',
            'Semakan Perjanjian',
            'Selesai Perjanjian',
            'Menunggu Dokumen Serahan 50%',
            'Semakan Serahan 50%',
            'Ditolak (Pembetulan Serahan 50%)',
            'Menunggu Dokumen Serahan 100%',
            'Semakan Serahan 100%',
            'Ditolak (Pembetulan Serahan 100%)',
            'Selesai Serahan Dokumen',
        ], true) || $isPerjanjianCorrection;

        $orderedHistories = $application->statusHistories->sortBy('created_at')->values();

        $findStageTimestamp = function (array $statuses, $fallback = null) use ($orderedHistories) {
            $history = $orderedHistories->first(fn ($item) => in_array($item->new_status, $statuses, true));

            return $history?->created_at ?? $fallback;
        };

        if ($currentStatus === 'Draf') {
            $currentPhaseKey = 'draft';
        } elseif ($currentStatus === 'Baru') {
            $currentPhaseKey = 'submitted';
        } elseif (in_array($currentStatus, $applicationReviewStatuses, true)) {
            $currentPhaseKey = 'review';
        } elseif ($isPerjanjianCorrection || in_array($currentStatus, $perjanjianPhaseStatuses, true)) {
            $currentPhaseKey = 'perjanjian';
        } elseif (in_array($currentStatus, $serahan50PhaseStatuses, true)) {
            $currentPhaseKey = 'serahan_50';
        } elseif (in_array($currentStatus, $serahan100PhaseStatuses, true)) {
            $currentPhaseKey = 'serahan_100';
        } else {
            $currentPhaseKey = 'decision';
        }

        $phaseSequence = ['draft', 'submitted', 'review', 'decision', 'perjanjian', 'serahan_50', 'serahan_100'];
        $currentPhaseIndex = array_search($currentPhaseKey, $phaseSequence, true);
        $phaseProgressPercent = (int) round((($currentPhaseIndex + 1) / count($phaseSequence)) * 100);

        $phaseCards = [
            [
                'key' => 'draft',
                'title' => 'Draf',
                'description' => 'Borang permohonan sedang disediakan.',
                'statuses' => ['Draf'],
                'timestamp' => $application->created_at,
            ],
            [
                'key' => 'submitted',
                'title' => 'Permohonan Dihantar',
                'description' => 'Permohonan telah berjaya dihantar ke sistem.',
                'statuses' => ['Baru'],
                'timestamp' => $findStageTimestamp(['Baru']),
            ],
            [
                'key' => 'review',
                'title' => 'Semakan Permohonan',
                'description' => 'Permohonan sedang melalui semakan dan penilaian.',
                'statuses' => $applicationReviewStatuses,
                'timestamp' => $findStageTimestamp($applicationReviewStatuses),
            ],
            [
                'key' => 'decision',
                'title' => 'Keputusan Permohonan',
                'description' => 'Permohonan diluluskan, dipulangkan untuk pembetulan, atau ditolak.',
                'statuses' => ['Diluluskan', 'Ditolak', 'Ditolak (Pembetulan)'],
                'timestamp' => $findStageTimestamp(['Diluluskan', 'Ditolak', 'Ditolak (Pembetulan)']),
            ],
            [
                'key' => 'perjanjian',
                'title' => 'Fasa Perjanjian',
                'description' => 'Dokumen perjanjian dimuat naik, dihantar, dan disemak.',
                'statuses' => array_merge($perjanjianPhaseStatuses, ['Ditolak (Pembetulan)']),
                'timestamp' => $findStageTimestamp(array_merge($perjanjianPhaseStatuses, ['Ditolak (Pembetulan)'])),
            ],
            [
                'key' => 'serahan_50',
                'title' => 'Serahan Dokumen 50%',
                'description' => 'Dokumen milestone 50% dimuat naik dan disemak.',
                'statuses' => $serahan50PhaseStatuses,
                'timestamp' => $findStageTimestamp($serahan50PhaseStatuses),
            ],
            [
                'key' => 'serahan_100',
                'title' => 'Serahan Dokumen 100%',
                'description' => 'Dokumen akhir dimuktamadkan sehingga projek selesai.',
                'statuses' => $serahan100PhaseStatuses,
                'timestamp' => $findStageTimestamp($serahan100PhaseStatuses),
            ],
        ];

        $currentPhaseTitle = match ($currentStatus) {
            'Draf' => 'Lengkapkan draf permohonan',
            'Baru' => 'Permohonan telah dihantar',
            'Sedang Diproses' => 'Permohonan sedang disemak',
            'Menunggu Pengesahan' => 'Menunggu keputusan permohonan',
            'Diluluskan' => 'Menunggu fasa perjanjian diaktifkan',
            'Ditolak' => 'Permohonan tidak diluluskan',
            'Menunggu Dokumen Perjanjian' => 'Fasa perjanjian telah diaktifkan',
            'Menunggu Surat Tawaran MKN' => 'Menunggu tindakan akhir Ketua PMO',
            'Menunggu Surat Tawaran' => 'Fasa perjanjian telah lulus',
            'Semakan Perjanjian' => 'Dokumen perjanjian sedang disemak',
            'Selesai Perjanjian' => 'Fasa perjanjian telah selesai',
            'Menunggu Dokumen Serahan 50%' => 'Serahan dokumen 50% sedang dibuka',
            'Semakan Serahan 50%' => 'Dokumen serahan 50% sedang disemak',
            'Ditolak (Pembetulan Serahan 50%)' => 'Pembetulan serahan 50% diperlukan',
            'Menunggu Dokumen Serahan 100%' => 'Serahan dokumen 100% sedang dibuka',
            'Semakan Serahan 100%' => 'Dokumen serahan 100% sedang disemak',
            'Ditolak (Pembetulan Serahan 100%)' => 'Pembetulan serahan 100% diperlukan',
            'Selesai Serahan Dokumen' => 'Semua fasa permohonan telah selesai',
            default => $isPerjanjianCorrection ? 'Pembetulan dokumen perjanjian diperlukan' : 'Pembetulan permohonan diperlukan',
        };

        $currentPhaseMessage = match ($currentStatus) {
            'Draf' => 'Semak maklumat permohonan dan hantar apabila semuanya lengkap.',
            'Baru' => 'Permohonan berjaya direkodkan.',
            'Sedang Diproses' => 'Tiada tindakan diperlukan buat masa ini.',
            'Menunggu Pengesahan' => 'Permohonan anda telah melepasi semakan awal dan sedang menunggu keputusan akhir.',
            'Diluluskan' => 'Permohonan diluluskan.',
            'Ditolak' => 'Permohonan ini ditolak. Sila buat pembetulan semula.',
            'Menunggu Dokumen Perjanjian' => 'Sila muat naik semua dokumen peserta dalam fasa perjanjian dan hantar untuk semakan.',
            'Menunggu Surat Tawaran MKN' => 'Semua dokumen peserta telah lulus dan sedang menunggu kelulusan akhir Ketua PMO.',
            'Menunggu Surat Tawaran' => 'Fasa perjanjian telah lulus. Sistem kini menunggu proses surat tawaran.',
            'Semakan Perjanjian' => 'Dokumen perjanjian telah dihantar dan kini menunggu pengesahan sekretariat.',
            'Selesai Perjanjian' => 'Fasa perjanjian selesai. Teruskan ke serahan dokumen milestone 50%.',
            'Menunggu Dokumen Serahan 50%' => 'Sila lengkapkan muat naik dokumen serahan milestone 50% dan hantar untuk semakan.',
            'Semakan Serahan 50%' => 'Dokumen serahan milestone 50% sedang dinilai.',
            'Ditolak (Pembetulan Serahan 50%)' => 'Sila kemas kini dokumen yang ditolak bagi milestone 50% dan hantar semula.',
            'Menunggu Dokumen Serahan 100%' => 'Milestone 50% selesai. Lengkapkan pula dokumen serahan milestone 100%.',
            'Semakan Serahan 100%' => 'Dokumen serahan milestone 100% sedang dinilai.',
            'Ditolak (Pembetulan Serahan 100%)' => 'Sila kemas kini dokumen yang ditolak bagi milestone 100% dan hantar semula.',
            'Selesai Serahan Dokumen' => 'Tahniah. Semua modul peserta telah lengkap sehingga penutupan serahan dokumen.',
            default => $isPerjanjianCorrection
                ? 'Sila kemas kini dokumen perjanjian yang ditolak dan hantar semula untuk semakan.'
                : 'Permohonan dipulangkan untuk pembetulan. Kemas kini maklumat permohonan dan hantar semula.',
        };

        $currentPhaseTone = match (true) {
            $currentStatus === 'Ditolak' => 'border-red-200 bg-red-50 text-red-800',
            $isInitialApplicationRework || $isPerjanjianCorrection || str_contains($currentStatus, 'Ditolak (Pembetulan') => 'border-red-200 bg-red-50 text-red-800',
            in_array($currentStatus, ['Menunggu Pengesahan', 'Semakan Perjanjian', 'Semakan Serahan 50%', 'Semakan Serahan 100%', 'Menunggu Surat Tawaran MKN'], true) => 'border-amber-200 bg-amber-50 text-amber-800',
            in_array($currentStatus, ['Diluluskan', 'Selesai Perjanjian', 'Selesai Serahan Dokumen'], true) => 'border-green-200 bg-green-50 text-green-800',
            $currentStatus === 'Menunggu Surat Tawaran' => 'border-green-200 bg-green-50 text-green-800',
            default => 'border-indigo-200 bg-indigo-50 text-indigo-800',
        };

        $currentPhaseMeta = match ($currentStatus) {
            'Menunggu Dokumen Perjanjian' => 'Tindakan peserta diperlukan',
            'Menunggu Dokumen Serahan 50%', 'Menunggu Dokumen Serahan 100%' => 'Tindakan peserta diperlukan',
            'Draf' => 'Belum dihantar',
            'Diluluskan', 'Selesai Perjanjian', 'Selesai Serahan Dokumen' => 'Fasa berjaya dicapai',
            'Menunggu Surat Tawaran' => 'Fasa perjanjian telah lulus',
            'Ditolak' => 'Permohonan ditutup',
            default => 'Status semasa permohonan',
        };

        $phaseIndicator = function (string $phaseKey) use ($phaseSequence, $currentPhaseIndex, $currentStatus, $isInitialApplicationRework, $isPerjanjianCorrection) {
            $phaseIndex = array_search($phaseKey, $phaseSequence, true);

            if ($phaseIndex < $currentPhaseIndex) {
                return [
                    'circle' => 'bg-green-500 text-white',
                    'icon' => '✓',
                    'note' => 'Selesai',
                    'noteClass' => 'text-green-600',
                ];
            }

            if ($phaseIndex > $currentPhaseIndex) {
                return [
                    'circle' => 'bg-gray-300 text-white',
                    'icon' => '○',
                    'note' => 'Belum bermula',
                    'noteClass' => 'text-gray-500',
                ];
            }

            if ($currentStatus === 'Ditolak') {
                return [
                    'circle' => 'bg-red-500 text-white',
                    'icon' => '×',
                    'note' => 'Tidak lulus',
                    'noteClass' => 'text-red-600',
                ];
            }

            if ($isInitialApplicationRework || $isPerjanjianCorrection || str_contains($currentStatus, 'Ditolak (Pembetulan')) {
                return [
                    'circle' => 'bg-red-500 text-white',
                    'icon' => '!',
                    'note' => 'Perlu pembetulan',
                    'noteClass' => 'text-red-600',
                ];
            }

            if (in_array($currentStatus, ['Baru', 'Menunggu Dokumen Perjanjian', 'Menunggu Dokumen Serahan 50%', 'Menunggu Dokumen Serahan 100%'], true)) {
                return [
                    'circle' => 'bg-indigo-600 text-white',
                    'icon' => '→',
                    'note' => 'Tindakan peserta',
                    'noteClass' => 'text-indigo-600',
                ];
            }

            if (in_array($currentStatus, ['Sedang Diproses', 'Menunggu Pengesahan', 'Semakan Perjanjian', 'Semakan Serahan 50%', 'Semakan Serahan 100%', 'Menunggu Surat Tawaran MKN'], true)) {
                return [
                    'circle' => 'bg-amber-500 text-white',
                    'icon' => '⏳',
                    'note' => 'Dalam semakan',
                    'noteClass' => 'text-amber-600',
                ];
            }

            if ($currentStatus === 'Menunggu Surat Tawaran') {
                return [
                    'circle' => 'bg-green-500 text-white',
                    'icon' => '✓',
                    'note' => 'Lulus',
                    'noteClass' => 'text-green-600',
                ];
            }

            return [
                'circle' => 'bg-green-500 text-white',
                'icon' => null,
                'svg_icon' => '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>',
                'note' => 'Selesai',
                'noteClass' => 'text-green-600',
            ];
        };
    @endphp

    @if($application->surat_tawaran_penawaran_path && in_array($application->status, array_merge($perjanjianPhaseStatuses, $serahan50PhaseStatuses, $serahan100PhaseStatuses), true))
    {{-- Combined dismissable amber notification --}}
    <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 rounded-xl border border-amber-300 bg-amber-50 px-5 py-4">
        <div class="flex items-start gap-4">
            <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-400 text-white">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="flex-1">
                <div class="flex flex-col gap-1 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-600">{{ $currentPhaseMeta }}</p>
                        <p class="mt-0.5 text-sm font-semibold text-amber-800">{{ $currentPhaseTitle }}</p>
                    </div>
                    <span class="shrink-0 rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">{{ $currentPhaseTitle }}</span>
                </div>
                <p class="mt-1.5 text-sm text-amber-700">{{ $currentPhaseMessage }}</p>
            </div>
            <button @click="show = false" class="ml-1 shrink-0 rounded-full p-1 text-amber-400 hover:bg-amber-100 hover:text-amber-600 transition-colors" title="Tutup">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>
    @else
    <div class="mb-6 rounded-lg border px-4 py-4 {{ $currentPhaseTone }}">
        <div class="flex flex-col gap-2 md:flex-row md:items-start md:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] opacity-80">{{ $currentPhaseMeta }}</p>
                <p class="mt-1 text-base font-semibold">{{ $currentPhaseTitle }}</p>
                <p class="mt-1 text-sm opacity-90">{{ $currentPhaseMessage }}</p>
            </div>
            <div class="shrink-0 rounded-full bg-white/70 px-4 py-2 text-sm font-semibold">
                {{ $currentStatus }}
            </div>
        </div>
    </div>
    @endif

    <!-- Application Found -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Main Application Card -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-700 to-indigo-900 px-6 py-4 text-white">
                    <h2 class="text-2xl font-bold">{{ $application->tajuk_cadangan }}</h2>
                    <p class="text-indigo-100 text-sm mt-2">Syarikat: {{ $application->nama_syarikat }}</p>
                </div>

                <!-- Status Timeline -->
                <div class="px-6 py-8">
                    <div class="participant-phase-overview mb-6 flex flex-col gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Status Permohonan</h3>
                            <p class="mt-1 text-sm text-gray-600">Fasa semasa: <span class="font-semibold text-gray-900">{{ $currentPhaseTitle }}</span></p>
                        </div>
                        <div class="w-full md:max-w-xs">
                            <div class="mb-2 flex items-center justify-between text-xs font-medium text-gray-500">
                                <span>Progress</span>
                                <span>{{ $phaseProgressPercent }}%</span>
                            </div>
                            <div class="participant-phase-progress-track h-2 w-full rounded-full bg-slate-200">
                                <div class="participant-phase-progress-fill h-2 rounded-full bg-gradient-to-r from-blue-600 to-indigo-700" style="width: {{ $phaseProgressPercent }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-3">
                        @foreach($phaseCards as $phase)
                            @php
                                $indicator = $phaseIndicator($phase['key']);
                                $isCurrentPhaseCard = $phase['key'] === $currentPhaseKey;
                            @endphp
                            <div class="participant-phase-card rounded-xl border p-4 transition {{ $isCurrentPhaseCard ? 'participant-phase-card-active border-indigo-200 bg-indigo-50 shadow-sm' : 'border-slate-200 bg-white' }}">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-sm font-bold {{ $indicator['circle'] }}">
                                            @if(!empty($indicator['svg_icon']))
                                                {!! $indicator['svg_icon'] !!}
                                            @else
                                                {{ $indicator['icon'] }}
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-semibold text-gray-900">{{ $phase['title'] }}</h4>
                                            <p class="text-xs font-medium {{ $indicator['noteClass'] }}">{{ $indicator['note'] }}</p>
                                        </div>
                                    </div>
                                    @if($isCurrentPhaseCard)
                                        <span class="participant-phase-pill rounded-full bg-white px-2.5 py-1 text-[11px] font-semibold text-indigo-700">Semasa</span>
                                    @endif
                                </div>

                                @if($isCurrentPhaseCard)
                                    <p class="mt-3 text-sm leading-6 text-gray-700">{{ $currentPhaseMessage }}</p>
                                @elseif($phase['timestamp'])
                                    <p class="mt-3 text-xs text-gray-500">{{ $phase['timestamp']->format('d/m/Y \p\u\k\u\l H:i') }}</p>
                                @else
                                    <p class="mt-3 text-xs text-gray-400">Belum dicapai</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Current Status Badge -->
                <div class="border-t border-gray-200 px-6 py-4 bg-gray-50">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-600">Status Semasa:</span>
                        <span class="px-4 py-2 rounded-full text-sm font-semibold
                            @if($application->status === 'Draf') bg-gray-200 text-gray-800
                            @elseif($application->status === 'Baru') bg-blue-700 text-white
                            @elseif($application->status === 'Sedang Diproses') bg-yellow-200 text-yellow-800
                            @elseif($application->status === 'Menunggu Pengesahan') bg-orange-200 text-orange-800
                            @elseif($application->status === 'Diluluskan') bg-green-200 text-green-800
                            @elseif($application->status === 'Ditolak') bg-red-200 text-red-800
                            @elseif($application->status === 'Menunggu Dokumen Perjanjian') bg-indigo-200 text-indigo-800
                            @elseif(in_array($application->status, ['Menunggu Surat Tawaran', 'Menunggu Surat Tawaran MKN'], true)) bg-purple-200 text-purple-800
                            @elseif($application->status === 'Semakan Perjanjian') bg-amber-200 text-amber-800
                            @elseif($application->status === 'Ditolak (Pembetulan)') bg-red-200 text-red-800
                            @elseif($application->status === 'Selesai Perjanjian') bg-green-200 text-green-800
                            @elseif($application->status === 'Menunggu Dokumen Serahan 50%') bg-indigo-200 text-indigo-800
                            @elseif($application->status === 'Semakan Serahan 50%') bg-amber-200 text-amber-800
                            @elseif($application->status === 'Ditolak (Pembetulan Serahan 50%)') bg-red-200 text-red-800
                            @elseif($application->status === 'Menunggu Dokumen Serahan 100%') bg-indigo-200 text-indigo-800
                            @elseif($application->status === 'Semakan Serahan 100%') bg-amber-200 text-amber-800
                            @elseif($application->status === 'Ditolak (Pembetulan Serahan 100%)') bg-red-200 text-red-800
                            @elseif($application->status === 'Selesai Serahan Dokumen') bg-green-200 text-green-800
                            @else bg-gray-200 text-gray-800
                            @endif
                        ">
                            @switch($application->status)
                                @case('Draf') Draf (Draft) @break
                                @case('Baru') Telah Dihantar (Submitted) @break
                                @case('Sedang Diproses') Sedang Diproses (In Progress) @break
                                @case('Menunggu Pengesahan') Menunggu Kelulusan @break
                                @case('Diluluskan') Lulus @break
                                @case('Ditolak') Tidak Lulus @break
                                @case('Menunggu Dokumen Perjanjian') Fasa Perjanjian + Fasa Serahan Dokumen @break
                                @case('Menunggu Surat Tawaran') Menunggu Surat Tawaran @break
                                @case('Menunggu Surat Tawaran MKN') Menunggu Surat Tawaran @break
                                @case('Semakan Perjanjian') Semakan Perjanjian @break
                                @case('Ditolak (Pembetulan)') Ditolak (Pembetulan) @break
                                @case('Selesai Perjanjian') Selesai Perjanjian @break
                                @case('Menunggu Dokumen Serahan 50%') Menunggu Dokumen Serahan 50% @break
                                @case('Semakan Serahan 50%') Semakan Serahan 50% @break
                                @case('Ditolak (Pembetulan Serahan 50%)') Ditolak (Pembetulan Serahan 50%) @break
                                @case('Menunggu Dokumen Serahan 100%') Menunggu Dokumen Serahan 100% @break
                                @case('Semakan Serahan 100%') Semakan Serahan 100% @break
                                @case('Ditolak (Pembetulan Serahan 100%)') Ditolak (Pembetulan Serahan 100%) @break
                                @case('Selesai Serahan Dokumen') Selesai Serahan Dokumen @break
                                @default {{ $application->status }}
                            @endswitch
                        </span>
                    </div>
                </div>

                <!-- Status History -->
                <div class="border-t border-gray-200 px-6 py-4">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <h3 class="font-semibold text-gray-900 text-sm">Sejarah Perubahan Status</h3>
                        @if($application->statusHistories->count() > 0)
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                {{ $application->statusHistories->count() }} rekod
                            </span>
                        @endif
                    </div>

                    @if($application->statusHistories->count() > 0)
                        @php
                            $sortedHistories = $application->statusHistories->sortByDesc('created_at')->values();
                            $historyDisplayLimit = 5;
                            $recentHistories = $sortedHistories->take($historyDisplayLimit);
                            $olderHistories = $sortedHistories->slice($historyDisplayLimit)->values();
                            $statusLabel = fn($s) => match ($s) {
                                'Menunggu Dokumen Perjanjian' => 'Fasa Perjanjian & Fasa Serahan Dokumen',
                                default => $s,
                            };
                        @endphp

                        <div class="space-y-2">
                            @foreach($recentHistories as $history)
                                <div class="rounded-lg border border-gray-200 bg-white px-4 py-3">
                                    <p class="text-sm font-semibold text-gray-900 leading-snug">
                                        @if($history->old_status)
                                            {{ $statusLabel($history->old_status) }} → {{ $statusLabel($history->new_status) }}
                                        @else
                                            Status Awal: {{ $statusLabel($history->new_status) }}
                                        @endif
                                    </p>
                                    <div class="mt-1 flex flex-wrap items-center gap-3 text-xs text-gray-500">
                                        <span>{{ $history->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($olderHistories->count() > 0)
                            <details class="mt-3 rounded-lg border border-gray-200 bg-gray-50">
                                <summary class="cursor-pointer select-none px-4 py-3 text-sm font-medium text-blue-700 hover:text-blue-800">
                                    Lihat {{ $olderHistories->count() }} rekod terdahulu
                                </summary>
                                <div class="max-h-72 space-y-2 overflow-y-auto border-t border-gray-200 px-4 py-3">
                                    @foreach($olderHistories as $history)
                                        <div class="rounded-lg border border-gray-200 bg-white px-4 py-3">
                                            <p class="text-sm font-semibold text-gray-900 leading-snug">
                                                @if($history->old_status)
                                                    {{ $statusLabel($history->old_status) }} → {{ $statusLabel($history->new_status) }}
                                                @else
                                                    Status Awal: {{ $statusLabel($history->new_status) }}
                                                @endif
                                            </p>
                                            <div class="mt-1 flex flex-wrap items-center gap-3 text-xs text-gray-500">
                                                <span>{{ $history->created_at->format('d/m/Y H:i') }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </details>
                        @endif
                    @else
                        <p class="text-sm text-gray-500">Tiada sejarah perubahan status tersedia.</p>
                    @endif

                </div>
            </div>
        </div>

        <!-- Side Panel -->
        <div class="space-y-6">
            <!-- Application Info Card -->
            <div class="bg-white rounded-lg shadow p-5">
                <h3 class="mb-3 text-base font-semibold text-gray-900">Maklumat Permohonan</h3>
                <div class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                    <div>
                        <p class="text-gray-600 font-medium">Tarikh Permohonan</p>
                        <p class="text-gray-900 font-semibold">{{ $application->created_at->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 font-medium">No. Pendaftaran</p>
                        <p class="text-gray-900 font-semibold">{{ $application->no_pendaftaran_syarikat }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 font-medium">Kategori Cadangan</p>
                        <p class="text-gray-900 font-semibold">{{ $application->kategori_cadangan }}</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Tindakan</h3>
                <div class="space-y-3">
                    <a href="{{ route('permohonan.show', $application->id) }}" class="flex items-center justify-center w-full px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition font-medium text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        Lihat Permohonan
                    </a>

                    @if($canClickPerjanjian)
                    <a href="{{ route('perjanjian.index', $application->id) }}" class="flex items-center justify-center w-full px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition font-medium text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        {{ $isPerjanjianCorrection ? 'Kemaskini Dokumen Perjanjian' : 'Buka Fasa Perjanjian' }}
                    </a>
                    @else
                    <span class="flex items-center justify-center w-full px-4 py-2 bg-gray-400 text-gray-200 rounded-lg cursor-not-allowed opacity-75 transition font-medium text-sm" title="Fasa Perjanjian hanya boleh diakses selepas sekretariat muat naik surat tawaran dan aktifkan fasa perjanjian.">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        {{ $isPerjanjianCorrection ? 'Kemaskini Dokumen Perjanjian' : 'Buka Fasa Perjanjian' }}
                    </span>
                    @endif

                    @if($canAccessSerahan)
                        @if($canClickSerahan)
                        <a href="{{ route('serahan.index', [$application->id, 'milestone' => $serahanMilestone]) }}" class="flex items-center justify-center w-full px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition font-medium text-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h5l2 2h7a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"></path>
                            </svg>
                            {{ str_contains($currentStatus, 'Ditolak (Pembetulan Serahan') ? 'Kemaskini Serahan Dokumen '.$serahanMilestone.'%' : 'Buka Serahan Dokumen '.$serahanMilestone.'%' }}
                        </a>
                        @else
                        <span class="flex items-center justify-center w-full px-4 py-2 bg-gray-400 text-gray-200 rounded-lg cursor-not-allowed opacity-75 transition font-medium text-sm" title="Fasa Serahan Dokumen hanya boleh diakses selepas fasa perjanjian diaktifkan.">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h5l2 2h7a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"></path>
                            </svg>
                            {{ str_contains($currentStatus, 'Ditolak (Pembetulan Serahan') ? 'Kemaskini Serahan Dokumen '.$serahanMilestone.'%' : 'Buka Serahan Dokumen '.$serahanMilestone.'%' }}
                        </span>
                        @endif
                    @endif

                    @if($application->status === 'Draf' || $isInitialApplicationRework)
                    <a href="{{ route('permohonan.edit', $application->id) }}" class="flex items-center justify-center w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        {{ $isInitialApplicationRework ? 'Kemaskini Pembetulan' : 'Kemaskini Permohonan' }}
                    </a>

                    @if($application->status === 'Draf')
                    <form action="{{ route('permohonan.submit', $application->id) }}" method="POST" onsubmit="return confirm('Anda pasti ingin menghantar permohonan ini? Setelah dihantar, anda tidak boleh membuat perubahan utama.');">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="flex items-center justify-center w-full px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium text-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            Hantar Permohonan
                        </button>
                    </form>
                    @endif
                    @else
                    @endif
                </div>
            </div>

            <!-- Info Card -->
            <div class="bg-sky-100 border border-sky-200 rounded-lg p-6">
                <h3 class="font-semibold text-sky-900 mb-3">Catatan Penting</h3>
                <ul class="space-y-2 text-sm text-sky-800 list-disc list-outside pl-5 leading-relaxed">
                    <li>Anda hanya boleh membuat satu permohonan.</li>
                    <li>Setelah dihantar, perubahan permohonan hanya dibenarkan jika sistem memulangkan kes untuk pembetulan.</li>
                    <li>Setiap fasa baharu akan dibuka berdasarkan status semasa permohonan anda.</li>
                </ul>
            </div>
        </div>
    </div>
@else
    <!-- No Application Found -->
    <div class="bg-white rounded-lg shadow-lg p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Tiada Permohonan</h2>
        <p class="text-gray-600 mb-6 max-w-md mx-auto">Anda belum membuat sebarang permohonan. Mulakan dengan membuat permohonan baharu POC PQC.</p>
        <a href="{{ route('permohonan.create') }}" class="inline-block px-6 py-3 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition font-semibold">
            Buat Permohonan Baru
        </a>
    </div>
@endif

@endsection
