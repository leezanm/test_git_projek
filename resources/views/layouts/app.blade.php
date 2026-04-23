<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SP3-POC PQC')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: ['selector', '[data-theme="dark"]'],
        };
    </script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }

        [x-cloak] {
            display: none !important;
        }

        .flash-message {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .flash-toast {
            position: fixed;
            top: 5.5rem;
            left: 50%;
            transform: translateX(-50%);
            width: min(28rem, calc(100vw - 2rem));
            z-index: 80;
            box-shadow: 0 16px 30px -12px rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        .flash-toast-success {
            background-color: rgba(240, 253, 244, 0.82);
            border-color: rgba(187, 247, 208, 0.9);
        }

        @media (max-width: 640px) {
            .flash-toast {
                left: 50%;
                width: auto;
            }
        }

        .flash-message.flash-message-hiding {
            opacity: 0;
            transform: translateX(-50%) translateY(-8px);
        }

        body[data-theme='dark'] {
            background-color: #0f172a;
            color: #e2e8f0;
        }

        body[data-theme='dark'] .bg-white {
            background-color: #1e293b !important;
            color: #e2e8f0;
        }

        body[data-theme='dark'] .text-gray-900,
        body[data-theme='dark'] .text-gray-800,
        body[data-theme='dark'] .text-gray-700,
        body[data-theme='dark'] .text-gray-600,
        body[data-theme='dark'] .text-gray-500,
        body[data-theme='dark'] .text-slate-900,
        body[data-theme='dark'] .text-slate-800,
        body[data-theme='dark'] .text-slate-700,
        body[data-theme='dark'] .text-slate-600,
        body[data-theme='dark'] .text-slate-500 {
            color: #e2e8f0 !important;
        }

        body[data-theme='dark'] .border-gray-200,
        body[data-theme='dark'] .border-gray-300,
        body[data-theme='dark'] .border-slate-100,
        body[data-theme='dark'] .border-slate-200,
        body[data-theme='dark'] .border-slate-300 {
            border-color: #334155 !important;
        }

        body[data-theme='dark'] .bg-gray-50,
        body[data-theme='dark'] .bg-gray-100,
        body[data-theme='dark'] .bg-slate-50 {
            background-color: #0f172a !important;
        }

        body[data-theme='dark'] .bg-slate-100 {
            background-color: #1e293b !important;
        }

        body[data-theme='dark'] .from-white {
            --tw-gradient-from: #1e293b var(--tw-gradient-from-position) !important;
            --tw-gradient-to: rgb(30 41 59 / 0) var(--tw-gradient-to-position) !important;
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to) !important;
        }

        body[data-theme='dark'] .to-slate-50 {
            --tw-gradient-to: #0f172a var(--tw-gradient-to-position) !important;
        }

        body[data-theme='dark'] .tab-button.bg-gray-200 {
            background-color: #334155 !important;
            color: #e2e8f0 !important;
            border: 1px solid #475569;
        }

        body[data-theme='dark'] .tab-button.hover\:bg-gray-300:hover,
        body[data-theme='dark'] .tab-button.bg-gray-300 {
            background-color: #475569 !important;
            color: #f8fafc !important;
        }

        body[data-theme='dark'] [role='tablist'] {
            scrollbar-color: #475569 #0f172a;
        }
    </style>
    @yield('extra_css')
</head>
<body class="bg-gray-50" data-theme="{{ auth()->check() ? (auth()->user()->theme_preference ?? 'light') : 'light' }}">
    @php
        $authUser = auth()->user();
        $displayName = $authUser->company_name ?: $authUser->name;
        $avatarSeed = strtoupper(substr((string) $displayName, 0, 1));
        $isDarkMode = ($authUser->theme_preference ?? 'light') === 'dark';
        $currentLocale = $authUser->locale_preference ?? 'ms';
        $theme = match ($authUser->role) {
            'admin' => [
                'sidebar' => 'from-slate-700 to-slate-900',
                'border' => 'border-slate-600',
                'softText' => 'text-slate-200',
                'activeBg' => 'bg-slate-600',
                'hoverBg' => 'hover:bg-slate-600',
                'subText' => 'text-slate-100',
                'mutedSubText' => 'text-slate-200/70',
                'avatar' => 'from-slate-600 to-slate-800',
                'footerLink' => 'hover:text-slate-600',
            ],
            'sekretariat' => [
                'sidebar' => 'from-teal-700 to-cyan-800',
                'border' => 'border-teal-600',
                'softText' => 'text-teal-200',
                'activeBg' => 'bg-teal-600',
                'hoverBg' => 'hover:bg-teal-600',
                'subText' => 'text-teal-100',
                'mutedSubText' => 'text-teal-200/70',
                'avatar' => 'from-teal-600 to-cyan-700',
                'footerLink' => 'hover:text-teal-600',
            ],
            'ketua_pmo' => [
                'sidebar' => 'from-rose-700 to-fuchsia-800',
                'border' => 'border-rose-600',
                'softText' => 'text-rose-200',
                'activeBg' => 'bg-rose-600',
                'hoverBg' => 'hover:bg-rose-600',
                'subText' => 'text-rose-100',
                'mutedSubText' => 'text-rose-200/70',
                'avatar' => 'from-rose-600 to-fuchsia-700',
                'footerLink' => 'hover:text-rose-600',
            ],
            'pengarah' => [
                'sidebar' => 'from-emerald-700 to-green-900',
                'border' => 'border-emerald-600',
                'softText' => 'text-emerald-200',
                'activeBg' => 'bg-emerald-600',
                'hoverBg' => 'hover:bg-emerald-600',
                'subText' => 'text-emerald-100',
                'mutedSubText' => 'text-emerald-200/70',
                'avatar' => 'from-emerald-600 to-green-700',
                'footerLink' => 'hover:text-emerald-600',
            ],
            'panel_penilai' => [
                'sidebar' => 'from-violet-700 to-purple-900',
                'border' => 'border-violet-600',
                'softText' => 'text-violet-200',
                'activeBg' => 'bg-violet-600',
                'hoverBg' => 'hover:bg-violet-600',
                'subText' => 'text-violet-100',
                'mutedSubText' => 'text-violet-200/70',
                'avatar' => 'from-violet-600 to-purple-700',
                'footerLink' => 'hover:text-violet-600',
            ],
            default => [
                'sidebar' => 'from-blue-800 to-slate-950',
                'border' => 'border-blue-700',
                'softText' => 'text-blue-200',
                'activeBg' => 'bg-blue-700',
                'hoverBg' => 'hover:bg-blue-700',
                'subText' => 'text-blue-100',
                'mutedSubText' => 'text-blue-200/70',
                'avatar' => 'from-blue-700 to-blue-900',
                'footerLink' => 'hover:text-blue-700',
            ],
        };
    @endphp

    <!-- Sidebar -->
    <div id="sidebar" class="fixed left-0 top-0 h-screen w-64 bg-gradient-to-b {{ $theme['sidebar'] }} text-white shadow-lg sidebar-transition z-40">
        <!-- Logo -->
        <div class="p-6 border-b {{ $theme['border'] }}">
            <div class="flex items-center">
                <div>
                    <h1 class="font-bold text-lg">SP3-POC PQC</h1>
                    <p class="text-xs {{ $theme['softText'] }}">{{ __('ui.system_subtitle') }}</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="mt-6 px-4">
            <div class="space-y-2">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? $theme['activeBg'] : $theme['hoverBg'] }} transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 11l4-4m0 0l4 4m-4-4v4"></path>
                    </svg>
                    <span>{{ __('ui.dashboard') }}</span>
                </a>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.users.*') ? $theme['activeBg'] : $theme['hoverBg'] }} transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V4H2v16h5m10 0v-2a3 3 0 00-3-3H10a3 3 0 00-3 3v2m10 0H7m10-10a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>{{ __('ui.account_management') }}</span>
                    </a>

                    <a href="{{ route('admin.system-management.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.system-management.*') ? $theme['activeBg'] : $theme['hoverBg'] }} transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 3v2.25M14.25 3v2.25M4.5 9.75h15M6.75 6.75h10.5A2.25 2.25 0 0119.5 9v9.75A2.25 2.25 0 0117.25 21H6.75A2.25 2.25 0 014.5 18.75V9A2.25 2.25 0 016.75 6.75z"></path>
                        </svg>
                        <span>Pengurusan Sistem</span>
                    </a>
                @endif

                <!-- Permohonan -->
                @if(auth()->user()->role !== 'participant')
                    <a href="{{ route('permohonan.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('permohonan.*') ? $theme['activeBg'] : $theme['hoverBg'] }} transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>{{ __('ui.application_list') }}</span>
                    </a>
                @else
                    @php $myApp = auth()->user()->permohonan()->first(); @endphp
                    @php
                        $hasPerjanjianParticipantUploads = $myApp
                            ? $myApp->perjanjianDocuments()
                                ->where('required_uploader', 'participant')
                                ->whereNotNull('uploaded_file_path')
                                ->exists()
                            : false;

                        $isPerjanjianCorrection = $myApp
                            && $myApp->status === 'Ditolak (Pembetulan)'
                            && (!is_null($myApp->perjanjian_submitted_at) || $hasPerjanjianParticipantUploads);

                        $canAccessPerjanjian = $myApp && in_array($myApp->status, [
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
                        ], true);

                        if ($isPerjanjianCorrection) {
                            $canAccessPerjanjian = true;
                        }

                        $canAccessSerahan = $myApp && in_array($myApp->status, [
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
                        ], true);

                        if ($isPerjanjianCorrection) {
                            $canAccessSerahan = true;
                        }

                        $canClickSerahanMilestones = $myApp && in_array($myApp->status, [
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
                        ], true);

                        if ($isPerjanjianCorrection) {
                            $canClickSerahanMilestones = true;
                        }

                        $requestedSerahanMilestone = request()->query('milestone');
                        $isSerahanRoute = request()->routeIs('serahan.*');
                    @endphp
                    <a href="{{ route('permohonan.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('permohonan.*') ? $theme['activeBg'] : $theme['hoverBg'] }} transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>{{ __('ui.my_application') }}</span>
                    </a>

                    @if($canAccessPerjanjian)
                            <a href="{{ route('perjanjian.index', $myApp->id) }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('perjanjian.*') ? $theme['activeBg'].' text-white' : $theme['subText'].' hover:text-white '.$theme['hoverBg'] }} transition">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span>{{ __('ui.agreement_phase') }}</span>
                        </a>
                    @else
                            <span class="flex items-center px-4 py-3 rounded-lg {{ $theme['mutedSubText'] }} transition cursor-not-allowed opacity-75" title="{{ __('ui.agreement_phase_tooltip') }}">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span>{{ __('ui.agreement_phase') }}</span>
                        </span>
                    @endif

                    @if($canAccessSerahan)
                            <div x-data="{
                            open: false,
                            storageKey: 'participant-serahan-sidebar-open',
                            init() {
                                const savedState = localStorage.getItem(this.storageKey);

                                if (savedState === null) {
                                    this.open = {{ $isSerahanRoute ? 'true' : 'false' }};
                                } else {
                                    this.open = savedState === 'true';
                                }

                                if ({{ $isSerahanRoute ? 'true' : 'false' }}) {
                                    this.open = true;
                                }
                            },
                            toggle() {
                                this.open = !this.open;
                                localStorage.setItem(this.storageKey, this.open ? 'true' : 'false');
                            }
                        }">
                            <button type="button" @click="toggle()" :aria-expanded="open.toString()" class="flex w-full items-center px-4 py-3 rounded-lg {{ $isSerahanRoute ? $theme['activeBg'].' text-white' : $theme['subText'].' '.$theme['hoverBg'] }} transition text-left">
                                <span class="flex flex-1 items-center text-left">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h5l2 2h7a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"></path>
                                    </svg>
                                    <span class="text-left leading-5">Fasa Serahan Dokumen</span>
                                </span>

                                <svg class="ml-auto w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>

                            <div x-cloak x-show="open" x-transition.origin.top.left class="mt-1 space-y-1">
                                @if($canClickSerahanMilestones)
                                <a href="{{ route('serahan.index', [$myApp->id, 'milestone' => 50]) }}" class="flex items-center px-4 py-2 rounded-lg ml-4 {{ request()->routeIs('serahan.*') && (string) $requestedSerahanMilestone === '50' ? $theme['activeBg'].' text-white' : $theme['subText'].' hover:text-white '.$theme['hoverBg'] }} transition text-sm">
                                    <span>50% Milestone</span>
                                </a>

                                <a href="{{ route('serahan.index', [$myApp->id, 'milestone' => 100]) }}" class="flex items-center px-4 py-2 rounded-lg ml-4 {{ request()->routeIs('serahan.*') && (string) $requestedSerahanMilestone === '100' ? $theme['activeBg'].' text-white' : $theme['subText'].' hover:text-white '.$theme['hoverBg'] }} transition text-sm">
                                    <span>100% Milestone</span>
                                </a>
                                @else
                                <span class="flex items-center px-4 py-2 rounded-lg ml-4 {{ $theme['mutedSubText'] }} transition text-sm cursor-not-allowed opacity-75" title="Fasa serahan dokumen hanya boleh diakses selepas fasa perjanjian diaktifkan.">
                                    <span>50% Milestone</span>
                                </span>

                                <span class="flex items-center px-4 py-2 rounded-lg ml-4 {{ $theme['mutedSubText'] }} transition text-sm cursor-not-allowed opacity-75" title="Fasa serahan dokumen hanya boleh diakses selepas fasa perjanjian diaktifkan.">
                                    <span>100% Milestone</span>
                                </span>
                                @endif
                            </div>
                        </div>
                    @else
                        <span class="flex items-center px-4 py-3 rounded-lg {{ $theme['mutedSubText'] }} transition cursor-not-allowed opacity-75" title="Fasa serahan dokumen hanya boleh diakses selepas permohonan diluluskan.">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h5l2 2h7a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"></path>
                            </svg>
                            <span>Fasa Serahan Dokumen</span>
                        </span>
                    @endif
                @endif


            </div>

            <!-- Divider -->
            <hr class="my-6 {{ $theme['border'] }}">

            <!-- Support Section -->
            <div class="space-y-2">
                <p class="text-xs {{ $theme['softText'] }} px-4 font-semibold">{{ __('ui.support') }}</p>

                <a href="#" class="flex items-center px-4 py-3 rounded-lg {{ $theme['subText'] }} hover:text-white {{ $theme['hoverBg'] }} transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.541-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm">{{ __('ui.help') }}</span>
                </a>

                <a href="#" class="flex items-center px-4 py-3 rounded-lg {{ $theme['subText'] }} hover:text-white {{ $theme['hoverBg'] }} transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-sm">{{ __('ui.contact_us') }}</span>
                </a>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div id="main" class="ml-64 sidebar-transition min-h-screen flex flex-col">
        <!-- Top Navigation Bar -->
        <nav class="bg-white border-b border-gray-200 sticky top-0 z-30 shadow-sm">
            <div class="px-6 py-4 flex items-center justify-between">
                <!-- Left Side -->
                <div class="flex items-center">
                    <button id="toggleSidebar" class="text-gray-600 hover:text-gray-900 mr-4 hidden lg:block">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <h2 class="text-xl font-semibold text-gray-800">@yield('page_title', __('ui.default_page_title'))</h2>
                </div>

                <!-- Right Side -->
                <div class="flex items-center space-x-6">
                    <form action="{{ route('settings.theme.toggle') }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition" title="{{ $isDarkMode ? __('ui.light_mode') : __('ui.dark_mode') }}">
                            @if($isDarkMode)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-10h-1M4.34 12h-1m15.02 6.36l-.7-.7M6.34 6.34l-.7-.7m12.72 0l-.7.7M6.34 17.66l-.7.7M12 8a4 4 0 100 8 4 4 0 000-8z"></path>
                                </svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3c0 .24-.01.48-.01.72A9 9 0 0021 12.79z"></path>
                                </svg>
                            @endif
                        </button>
                    </form>

                    <form action="{{ route('settings.language.toggle') }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="flex items-center justify-center min-w-10 h-10 px-3 rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition text-sm font-semibold" title="{{ __('ui.language') }}">
                            {{ strtoupper($currentLocale) }}
                        </button>
                    </form>

                    <!-- User Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-gray-900">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br {{ $theme['avatar'] }} flex items-center justify-center text-white font-semibold text-sm">
                                {{ $avatarSeed !== '' ? $avatarSeed : 'U' }}
                            </div>
                            <span class="text-sm">{{ $displayName }}</span>
                            <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>

                        <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl z-50">
                            <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 first:rounded-t-lg">
                                {{ __('ui.profile') }}
                            </a>
                            <a href="{{ route('settings.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">{{ __('ui.settings') }}</a>
                            <hr class="my-2">
                            <form action="{{ route('logout') }}" method="POST" class="block">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 last:rounded-b-lg">
                                    {{ __('ui.logout') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="p-6 flex-1">
            @if (session('success'))
                <div class="flash-message flash-toast flash-toast-success border rounded-lg p-4 flex items-start" data-auto-dismiss="3000" role="status" aria-live="polite">
                    <svg class="w-5 h-5 text-green-600 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <h3 class="font-semibold text-green-800">{{ __('ui.success') }}</h3>
                        <p class="text-green-700 text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 mt-auto">
            <div class="px-6 py-8">
                <div class="mb-8 flex justify-center">
                    <div class="max-w-3xl text-center">
                        <h4 class="font-semibold text-gray-900 mb-3">{{ __('ui.footer_title') }}</h4>
                        <p class="text-gray-600 text-sm">{{ __('ui.footer_description') }}</p>
                    </div>
                </div>
                <div class="border-t border-gray-200 pt-6 text-center text-sm text-gray-600">
                    <p>{{ __('ui.footer_copyright') }}</p>
                </div>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const main = document.getElementById('main');

            sidebar.classList.toggle('-ml-64');
            main.classList.toggle('ml-0');
            main.classList.toggle('ml-64');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.querySelector('[x-data]');
            if (dropdown && !dropdown.contains(event.target)) {
                dropdown.__x.$data.open = false;
            }
        });

        document.querySelectorAll('[data-auto-dismiss]').forEach(function(message) {
            const dismissDelay = Number(message.dataset.autoDismiss || 5000);

            window.setTimeout(function() {
                message.classList.add('flash-message-hiding');

                window.setTimeout(function() {
                    message.remove();
                }, 300);
            }, dismissDelay);
        });
    </script>
    @yield('extra_js')
</body>
</html>
