<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SP3-POC PQC')</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
    </style>
    @yield('extra_css')
</head>
<body class="bg-gray-50">
    @php
        $authUser = auth()->user();
        $displayName = $authUser->company_name ?: $authUser->name;
        $avatarSeed = strtoupper(substr((string) $displayName, 0, 1));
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
                'sidebar' => 'from-amber-700 to-orange-800',
                'border' => 'border-amber-600',
                'softText' => 'text-amber-200',
                'activeBg' => 'bg-amber-600',
                'hoverBg' => 'hover:bg-amber-600',
                'subText' => 'text-amber-100',
                'mutedSubText' => 'text-amber-200/70',
                'avatar' => 'from-amber-600 to-orange-700',
                'footerLink' => 'hover:text-amber-600',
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
                'sidebar' => 'from-blue-700 to-blue-900',
                'border' => 'border-blue-600',
                'softText' => 'text-blue-200',
                'activeBg' => 'bg-blue-600',
                'hoverBg' => 'hover:bg-blue-600',
                'subText' => 'text-blue-100',
                'mutedSubText' => 'text-blue-200/70',
                'avatar' => 'from-blue-600 to-blue-700',
                'footerLink' => 'hover:text-blue-600',
            ],
        };
    @endphp

    <!-- Sidebar -->
    <div id="sidebar" class="fixed left-0 top-0 h-screen w-64 bg-gradient-to-b {{ $theme['sidebar'] }} text-white shadow-lg sidebar-transition z-40">
        <!-- Logo -->
        <div class="p-6 border-b {{ $theme['border'] }}">
            <div class="flex items-center">
                <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                <div>
                    <h1 class="font-bold text-lg">SP3-POC PQC</h1>
                    <p class="text-xs {{ $theme['softText'] }}">Sistem Pengurusan</p>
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
                    <span>Dashboard</span>
                </a>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.users.*') ? $theme['activeBg'] : $theme['hoverBg'] }} transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V4H2v16h5m10 0v-2a3 3 0 00-3-3H10a3 3 0 00-3 3v2m10 0H7m10-10a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>Pengurusan Akaun</span>
                    </a>
                @endif

                <!-- Permohonan -->
                @if(auth()->user()->role !== 'participant')
                    <a href="{{ route('permohonan.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('permohonan.*') ? $theme['activeBg'] : $theme['hoverBg'] }} transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Senarai Permohonan</span>
                    </a>
                @else
                    @php $myApp = auth()->user()->permohonan()->first(); @endphp
                    @php
                        $canAccessPerjanjian = $myApp && in_array($myApp->status, [
                            'Diluluskan',
                            'Menunggu Dokumen Perjanjian',
                            'Semakan Perjanjian',
                            'Ditolak (Pembetulan)',
                            'Selesai Perjanjian',
                        ]);
                    @endphp
                    <a href="{{ route('permohonan.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('permohonan.*') ? $theme['activeBg'] : $theme['hoverBg'] }} transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Permohonan Saya</span>
                    </a>

                    @if($canAccessPerjanjian)
                        <a href="{{ route('perjanjian.index', $myApp->id) }}" class="flex items-center px-4 py-3 rounded-lg ml-4 {{ request()->routeIs('perjanjian.*') ? $theme['activeBg'].' text-white' : $theme['subText'].' hover:text-white '.$theme['hoverBg'] }} transition text-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span>Modul Perjanjian</span>
                        </a>
                    @else
                        <span class="flex items-center px-4 py-3 rounded-lg ml-4 {{ $theme['mutedSubText'] }} transition text-sm cursor-not-allowed opacity-75" title="Modul Perjanjian dibuka selepas permohonan diluluskan">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span>Modul Perjanjian</span>
                        </span>
                    @endif

                    <!-- Buat Permohonan - Only if no existing application -->
                    @if(!$myApp)
                        <a href="{{ route('permohonan.create') }}" class="flex items-center px-4 py-3 rounded-lg ml-4 {{ request()->routeIs('permohonan.create') ? $theme['activeBg'].' text-white' : $theme['subText'].' hover:text-white '.$theme['hoverBg'] }} transition text-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span>Permohonan Baru</span>
                        </a>
                    @endif
                @endif


            </div>

            <!-- Divider -->
            <hr class="my-6 {{ $theme['border'] }}">

            <!-- Support Section -->
            <div class="space-y-2">
                <p class="text-xs {{ $theme['softText'] }} px-4 font-semibold">SOKONGAN</p>

                <a href="#" class="flex items-center px-4 py-3 rounded-lg {{ $theme['subText'] }} hover:text-white {{ $theme['hoverBg'] }} transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.541-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm">Bantuan</span>
                </a>

                <a href="#" class="flex items-center px-4 py-3 rounded-lg {{ $theme['subText'] }} hover:text-white {{ $theme['hoverBg'] }} transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-sm">Hubungi Kami</span>
                </a>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div id="main" class="ml-64 sidebar-transition">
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
                    <h2 class="text-xl font-semibold text-gray-800">@yield('page_title', 'Halaman Utama')</h2>
                </div>

                <!-- Right Side -->
                <div class="flex items-center space-x-6">
                    <!-- Notification -->
                    <button class="relative text-gray-600 hover:text-gray-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">3</span>
                    </button>

                    <!-- Divider -->
                    <div class="w-px h-6 bg-gray-300"></div>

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
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 first:rounded-t-lg">
                                Profil Saya
                            </a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                Tetapan
                            </a>
                            <hr class="my-2">
                            <form action="{{ route('logout') }}" method="POST" class="block">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 last:rounded-b-lg">
                                    Daftar Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="p-6">
            @if (session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 flex items-start">
                    <svg class="w-5 h-5 text-green-600 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <h3 class="font-semibold text-green-800">Berjaya</h3>
                        <p class="text-green-700 text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 mt-12">
            <div class="px-6 py-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Sistem SP3-POC PQC</h4>
                        <p class="text-gray-600 text-sm">Sistem Pengurusan dan Pemantauan Program POC PQC Initiative Sandbox Pelan Migrasi PQC Kebangsaan</p>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Pautan Pantas</h4>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li><a href="#" class="{{ $theme['footerLink'] }}">Halaman Utama</a></li>
                            <li><a href="#" class="{{ $theme['footerLink'] }}">Permohonan</a></li>
                            <li><a href="#" class="{{ $theme['footerLink'] }}">Sokongan</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Hubungi Kami</h4>
                        <p class="text-sm text-gray-600">
                            <strong>Bahagian Pengurusan Projek</strong><br>
                            PTPKM@CSCDC<br>
                            <a href="mailto:support@ptpkm.gov.my" class="{{ str_replace('hover:', 'text-', $theme['footerLink']) }}">support@ptpkm.gov.my</a>
                        </p>
                    </div>
                </div>
                <div class="border-t border-gray-200 pt-6 text-center text-sm text-gray-600">
                    <p>© 2026 Sistem SP3-POC PQC. Semua hak terpelihara.</p>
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
    </script>
    @yield('extra_js')
</body>
</html>
