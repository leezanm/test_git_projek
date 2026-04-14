<!DOCTYPE html>
<html lang="{{ session('guest_locale', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program POC PQC — Inisiatif Sandbox Pelan Migrasi PQC Kebangsaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        html { scroll-behavior: smooth; }
        *, *::before, *::after { font-family: 'Inter', 'Segoe UI', sans-serif; box-sizing: border-box; }

        .hero-section {
            background:
                radial-gradient(ellipse 80% 60% at 70% 40%, rgba(6,182,212,0.10) 0%, transparent 60%),
                radial-gradient(ellipse 60% 80% at 15% 80%, rgba(59,130,246,0.12) 0%, transparent 55%),
                linear-gradient(150deg, #060d24 0%, #0d1f4a 30%, #0b3060 60%, #064060 100%);
        }
        .hero-grid {
            background-image: linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        .grad-text {
            background: linear-gradient(90deg, #38bdf8 0%, #67e8f9 50%, #a5f3fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .pill-dark {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 14px; border-radius: 999px;
            font-size: 0.7rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase;
            background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); color: #67e8f9;
        }
        .pill-light {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 14px; border-radius: 999px;
            font-size: 0.72rem; font-weight: 700; letter-spacing: 0.07em; text-transform: uppercase;
            background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8;
        }
        .btn-glass {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.09); border: 1px solid rgba(255,255,255,0.20);
            color: #fff; padding: 12px 28px; border-radius: 12px;
            font-weight: 600; font-size: 0.875rem; transition: background 0.2s, border-color 0.2s; text-decoration: none;
        }
        .btn-glass:hover { background: rgba(255,255,255,0.15); border-color: rgba(255,255,255,0.30); }
        .info-card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 32px;
            transition: box-shadow 0.25s, transform 0.25s;
        }
        .info-card:hover { box-shadow: 0 12px 40px rgba(11,47,96,0.10); transform: translateY(-3px); }
        .accent-card {
            background: #fff; border: 1px solid #e2e8f0; border-left: 4px solid #1d4ed8;
            border-radius: 0 16px 16px 0; padding: 18px 22px; transition: box-shadow 0.2s;
        }
        .accent-card:hover { box-shadow: 0 4px 16px rgba(29,78,216,0.08); }
        .accent-card-green {
            background: #fff; border: 1px solid #e2e8f0; border-left: 4px solid #16a34a;
            border-radius: 0 16px 16px 0; padding: 18px 22px; transition: box-shadow 0.2s;
        }
        .accent-card-green:hover { box-shadow: 0 4px 16px rgba(22,163,74,0.08); }
        .skop-card {
            background: linear-gradient(145deg, #f8faff 0%, #fff 100%);
            border: 1px solid #dbeafe; border-radius: 20px; padding: 28px;
            transition: box-shadow 0.25s, transform 0.25s;
        }
        .skop-card:hover { box-shadow: 0 12px 40px rgba(29,78,216,0.10); transform: translateY(-3px); }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 4px; }

        body[data-theme='dark'] {
            background: #020617;
            color: #e2e8f0;
        }
        body[data-theme='dark'] nav[style] {
            background: rgba(15, 23, 42, 0.94) !important;
            border-color: #1e293b !important;
        }
        body[data-theme='dark'] .guest-pref-button {
            background: #0f172a !important;
            color: #e2e8f0 !important;
            border: 1px solid #334155 !important;
        }
        body[data-theme='dark'] .bg-white,
        body[data-theme='dark'] .info-card,
        body[data-theme='dark'] .accent-card,
        body[data-theme='dark'] .accent-card-green,
        body[data-theme='dark'] .skop-card {
            background: #0f172a !important;
            border-color: #1e293b !important;
            color: #e2e8f0 !important;
        }
        body[data-theme='dark'] .text-slate-900,
        body[data-theme='dark'] .text-slate-800,
        body[data-theme='dark'] .text-slate-700,
        body[data-theme='dark'] .text-slate-600,
        body[data-theme='dark'] .text-slate-500,
        body[data-theme='dark'] .text-gray-600,
        body[data-theme='dark'] .text-gray-700,
        body[data-theme='dark'] .text-gray-800 {
            color: #e2e8f0 !important;
        }
        body[data-theme='dark'] .pill-light {
            background: #0f172a;
            border-color: #334155;
            color: #93c5fd;
        }
        body[data-theme='dark'] section[style*='padding:80px 0;background:linear-gradient(180deg,#f1f5f9'] {
            background: linear-gradient(180deg, #020617 0%, #0f172a 100%) !important;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased" data-theme="{{ session('guest_theme', 'light') }}">

    <!-- NAVBAR -->
    <nav style="position:sticky;top:0;z-index:50;background:rgba(255,255,255,0.97);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-bottom:1px solid #e2e8f0;box-shadow:0 1px 8px rgba(0,0,0,0.06);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div style="flex-shrink:0;width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,#1d4ed8,#0c3d72);display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(29,78,216,0.30);">
                        <span style="color:#fff;font-weight:900;font-size:11px;letter-spacing:-0.5px;">SP3</span>
                    </div>
                    <div class="hidden sm:block min-w-0">
                        <p class="font-bold text-slate-800 text-sm leading-tight truncate">Program POC PQC Inisiatif Sandbox</p>
                        <p class="text-xs text-slate-400 font-medium mt-0.5">Pelan Migrasi PQC Kebangsaan &middot; NACSA / PTPKM</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <form action="{{ route('guest.preferences.theme.toggle') }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="guest-pref-button flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-700 transition hover:bg-slate-200" title="{{ session('guest_theme', 'light') === 'dark' ? __('ui.light_mode') : __('ui.dark_mode') }}">
                            @if(session('guest_theme', 'light') === 'dark')
                                <svg style="width:18px;height:18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-10h-1M4.34 12h-1m15.02 6.36l-.7-.7M6.34 6.34l-.7-.7m12.72 0l-.7.7M6.34 17.66l-.7.7M12 8a4 4 0 100 8 4 4 0 000-8"></path></svg>
                            @else
                                <svg style="width:18px;height:18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3c0 .24-.01.48-.01.72A9 9 0 0021 12.79z"></path></svg>
                            @endif
                        </button>
                    </form>
                    <form action="{{ route('guest.preferences.language.toggle') }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="guest-pref-button flex h-10 min-w-10 items-center justify-center rounded-full bg-slate-100 px-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-200" title="{{ __('ui.language') }}">
                            {{ strtoupper(session('guest_locale', app()->getLocale())) }}
                        </button>
                    </form>
                    @auth
                        <a href="{{ route('dashboard') }}" style="display:inline-flex;align-items:center;gap:6px;background:linear-gradient(135deg,#1d4ed8,#1e40af);color:#fff;padding:9px 18px;border-radius:10px;font-weight:600;font-size:0.8rem;text-decoration:none;box-shadow:0 2px 8px rgba(29,78,216,0.30);">
                            <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline text-slate-600 hover:text-blue-700 font-semibold text-sm transition-colors px-3 py-2" style="text-decoration:none;">Log Masuk</a>
                        <a href="{{ route('register') }}" style="display:inline-flex;align-items:center;gap:6px;background:linear-gradient(135deg,#1d4ed8,#1e40af);color:#fff;padding:9px 18px;border-radius:10px;font-weight:600;font-size:0.8rem;text-decoration:none;box-shadow:0 2px 8px rgba(29,78,216,0.30);">
                            Daftar Sekarang
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="relative overflow-hidden" style="background: radial-gradient(ellipse 80% 60% at 70% 40%, rgba(6,182,212,0.14) 0%, transparent 60%), radial-gradient(ellipse 60% 80% at 15% 80%, rgba(59,130,246,0.14) 0%, transparent 55%), linear-gradient(150deg, #050b1f 0%, #0b1d47 30%, #0a3264 62%, #07496f 100%); background-image: linear-gradient(rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.045) 1px, transparent 1px), radial-gradient(ellipse 80% 60% at 70% 40%, rgba(6,182,212,0.14) 0%, transparent 60%), radial-gradient(ellipse 60% 80% at 15% 80%, rgba(59,130,246,0.14) 0%, transparent 55%), linear-gradient(150deg, #050b1f 0%, #0b1d47 30%, #0a3264 62%, #07496f 100%); background-size: 60px 60px, 60px 60px, auto, auto, auto;">
        <div style="position:absolute;top:-80px;right:-80px;width:480px;height:480px;border-radius:50%;background:radial-gradient(circle,rgba(56,189,248,0.12),transparent 65%);pointer-events:none;"></div>
        <div style="position:absolute;bottom:-60px;left:-60px;width:360px;height:360px;border-radius:50%;background:radial-gradient(circle,rgba(99,102,241,0.10),transparent 65%);pointer-events:none;"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-20 lg:pt-14 lg:pb-28">
            <div class="max-w-3xl">
                <span class="pill-dark">
                    <svg style="width:11px;height:11px;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                    Panggilan Penyertaan 2026
                </span>

                <h1 class="mt-6 font-black text-white leading-tight tracking-tight" style="font-size:clamp(2rem,5vw,3.5rem);line-height:1.08;text-shadow:0 2px 18px rgba(2,8,23,0.35);">
                    Pelan Migrasi PQC Kebangsaan
                    <span class="grad-text block mt-1">Program Inisiatif Sandbox POC PQC</span>
                </h1>

                <p class="mt-7 leading-relaxed" style="font-size:1.05rem;max-width:600px;color:#cfe6ff;">
                    <strong class="text-white font-semibold">PTPKM</strong>, sebuah entiti di bawah pengurusan <strong class="text-white font-semibold">NACSA</strong>, telah diamanahkan untuk menerajui pelan migrasi PQC Malaysia bagi tahun 2025–2030. Program ini menyediakan platform khidmat nasihat teknikal dan pengurusan bagi Malaysia berhijrah kepada algoritma PQC demi menjamin keselamatan infrastruktur digital negara.
                </p>

                @guest
                <div class="mt-10 flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" style="display:inline-flex;align-items:center;gap:8px;background:#fff;color:#1e3a8a;padding:13px 30px;border-radius:12px;font-weight:700;font-size:0.875rem;text-decoration:none;box-shadow:0 4px 20px rgba(0,0,0,0.20);">
                        <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Daftar Akaun Baharu
                    </a>
                    <a href="{{ route('login') }}" class="btn-glass">
                        Log Masuk
                        <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
                @endguest

                <div class="mt-12 pt-8 flex flex-wrap gap-x-8 gap-y-3" style="border-top:1px solid rgba(255,255,255,0.10);">
                    <span class="flex items-center gap-2 text-blue-300 text-sm font-medium">
                        <svg style="width:15px;height:15px;color:#38bdf8;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Di bawah pengurusan NACSA
                    </span>
                    <span class="flex items-center gap-2 text-blue-300 text-sm font-medium">
                        <svg style="width:15px;height:15px;color:#38bdf8;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/></svg>
                        Inisiatif Kebangsaan 2025–2030
                    </span>
                    <span class="flex items-center gap-2 text-blue-300 text-sm font-medium">
                        <svg style="width:15px;height:15px;color:#38bdf8;" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/></svg>
                        Syarikat &amp; Agensi Malaysia
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- KELAYAKAN & OBJEKTIF -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="pill-light">Maklumat Program</span>
                <h2 class="mt-4 text-3xl md:text-4xl font-black text-slate-900 tracking-tight">Kelayakan &amp; Objektif</h2>
                <p class="mt-3 text-slate-500 max-w-md mx-auto text-base">Kriteria kelayakan dan matlamat utama program Sandbox POC PQC 2026.</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-8">
                <div class="info-card">
                    <div class="flex items-center gap-4 mb-7">
                        <div style="width:48px;height:48px;border-radius:14px;background:linear-gradient(135deg,#eff6ff,#dbeafe);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <svg style="width:22px;height:22px;color:#1d4ed8;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900">Siapa Yang Layak</h3>
                    </div>
                    <div class="space-y-3">
                        <div class="accent-card"><p class="text-slate-700 text-sm leading-relaxed">Syarikat berdaftar di Malaysia atau agensi Malaysia.</p></div>
                        <div class="accent-card"><p class="text-slate-700 text-sm leading-relaxed">Pakar dalam keselamatan ICT, kriptografi, atau sistem maklumat.</p></div>
                        <div class="accent-card"><p class="text-slate-700 text-sm leading-relaxed">Mempunyai produk atau teknologi komersial yang sedia dikomersialkan <strong class="text-slate-800 font-semibold">(TRL 4+)</strong>.</p></div>
                    </div>
                </div>

                <div class="info-card">
                    <div class="flex items-center gap-4 mb-7">
                        <div style="width:48px;height:48px;border-radius:14px;background:linear-gradient(135deg,#f0fdf4,#dcfce7);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <svg style="width:22px;height:22px;color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v18m0-16h11l-1.5 3L16 11H5"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900">Objektif Program</h3>
                    </div>
                    <div class="space-y-3">
                        <div class="accent-card-green"><p class="text-slate-700 text-sm leading-relaxed">Melaksanakan piawaian PQC cadangan antarabangsa serta calon PQC MySEAL pada teknologi organisasi.</p></div>
                        <div class="accent-card-green"><p class="text-slate-700 text-sm leading-relaxed">Menilai prestasi pada teknologi yang dicadangkan oleh organisasi.</p></div>
                        <div class="accent-card-green"><p class="text-slate-700 text-sm leading-relaxed">Membina kerjasama dengan pakar keselamatan siber merentas pelbagai sektor.</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SKOP PROGRAM -->
    <section style="padding:80px 0;background:linear-gradient(180deg,#f1f5f9 0%,#e8eef7 100%);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="pill-light">Skop Pelaksanaan</span>
                <h2 class="mt-4 text-3xl md:text-4xl font-black text-slate-900 tracking-tight">Skop Program</h2>
                <p class="mt-3 text-slate-500 max-w-md mx-auto text-base">Tiga aktiviti teras yang akan dilaksanakan sepanjang program berjalan.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="skop-card">
                    <div class="flex items-center justify-between mb-5">
                        <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#dbeafe,#bfdbfe);display:flex;align-items:center;justify-content:center;">
                            <svg style="width:20px;height:20px;color:#1d4ed8;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                        </div>
                        <span style="font-size:2rem;font-weight:900;color:#60a5fa;letter-spacing:-1px;opacity:0.55;text-shadow:0 1px 0 rgba(255,255,255,0.65);">01</span>
                    </div>
                    <h4 class="font-bold text-slate-900 mb-3 text-base">Persekitaran Sandbox</h4>
                    <p class="text-slate-500 text-sm leading-relaxed">Membangunkan persekitaran sandbox yang menjalankan piawaian PQC cadangan antarabangsa serta calon PQC MySEAL pada teknologi yang dicadangkan oleh organisasi.</p>
                </div>

                <div class="skop-card" style="background:linear-gradient(145deg,#f0f4ff 0%,#fff 100%);border-color:#c7d7fe;">
                    <div class="flex items-center justify-between mb-5">
                        <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#e0e7ff,#c7d2fe);display:flex;align-items:center;justify-content:center;">
                            <svg style="width:20px;height:20px;color:#4338ca;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <span style="font-size:2rem;font-weight:900;color:#818cf8;letter-spacing:-1px;opacity:0.55;text-shadow:0 1px 0 rgba(255,255,255,0.65);">02</span>
                    </div>
                    <h4 class="font-bold text-slate-900 mb-3 text-base">Analisis &amp; Penilaian</h4>
                    <p class="text-slate-500 text-sm leading-relaxed">Melaksanakan analisis dan penilaian terhadap piawaian PQC cadangan antarabangsa serta calon PQC MySEAL pada teknologi yang dicadangkan oleh organisasi.</p>
                </div>

                <div class="skop-card" style="background:linear-gradient(145deg,#f0fffe 0%,#fff 100%);border-color:#99f6e4;">
                    <div class="flex items-center justify-between mb-5">
                        <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#ccfbf1,#99f6e4);display:flex;align-items:center;justify-content:center;">
                            <svg style="width:20px;height:20px;color:#0f766e;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <span style="font-size:2rem;font-weight:900;color:#2dd4bf;letter-spacing:-1px;opacity:0.55;text-shadow:0 1px 0 rgba(255,255,255,0.65);">03</span>
                    </div>
                    <h4 class="font-bold text-slate-900 mb-3 text-base">Laporan Analisis</h4>
                    <p class="text-slate-500 text-sm leading-relaxed">Menghasilkan laporan analisis dan penilaian komprehensif bagi setiap organisasi yang menyertai program ini.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    @guest
    <section class="relative overflow-hidden" style="padding:80px 0; background: radial-gradient(ellipse 80% 60% at 70% 40%, rgba(6,182,212,0.14) 0%, transparent 60%), radial-gradient(ellipse 60% 80% at 15% 80%, rgba(59,130,246,0.14) 0%, transparent 55%), linear-gradient(150deg, #050b1f 0%, #0b1d47 30%, #0a3264 62%, #07496f 100%); background-image: linear-gradient(rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.045) 1px, transparent 1px), radial-gradient(ellipse 80% 60% at 70% 40%, rgba(6,182,212,0.14) 0%, transparent 60%), radial-gradient(ellipse 60% 80% at 15% 80%, rgba(59,130,246,0.14) 0%, transparent 55%), linear-gradient(150deg, #050b1f 0%, #0b1d47 30%, #0a3264 62%, #07496f 100%); background-size: 60px 60px, 60px 60px, auto, auto, auto;">
        <div style="position:absolute;top:-60px;right:-40px;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(56,189,248,0.12),transparent 65%);pointer-events:none;"></div>
        <div style="position:absolute;bottom:-40px;left:5%;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(99,102,241,0.08),transparent 65%);pointer-events:none;"></div>
        <div class="relative max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="pill-dark">Mulakan Perjalanan Anda</span>
            <h2 class="mt-6 text-3xl md:text-4xl font-black text-white tracking-tight">Sedia Untuk Menyertai?</h2>
            <p class="mt-4 text-blue-200 leading-relaxed" style="font-size:1.05rem;">Daftar akaun baharu dengan maklumat asas organisasi anda dan mulakan proses permohonan hari ini.</p>
            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="{{ route('register') }}" style="display:inline-flex;align-items:center;gap:8px;background:#fff;color:#1e3a8a;padding:14px 32px;border-radius:12px;font-weight:700;font-size:0.875rem;text-decoration:none;box-shadow:0 6px 24px rgba(0,0,0,0.22);">
                    <svg style="width:17px;height:17px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Daftar Akaun Baharu
                </a>
                <a href="{{ route('login') }}" class="btn-glass" style="padding:14px 32px;">
                    Sudah Ada Akaun?
                    <svg style="width:17px;height:17px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </section>
    @endguest

    <!-- FOOTER -->
    <footer style="background:#060d24;padding:28px 0;border-top:1px solid rgba(255,255,255,0.06);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div style="width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#1d4ed8,#0c3d72);display:flex;align-items:center;justify-content:center;">
                        <span style="color:#fff;font-weight:900;font-size:9px;">SP3</span>
                    </div>
                    <span style="color:#94a3b8;font-size:0.8rem;font-weight:500;">Program POC PQC Inisiatif Sandbox &mdash; Pelan Migrasi PQC Kebangsaan</span>
                </div>
                <p style="color:#64748b;font-size:0.8rem;">&copy; 2026 PTPKM &middot; NACSA. Hak cipta terpelihara.</p>
            </div>
        </div>
    </footer>

</body>
</html>
