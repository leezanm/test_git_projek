<!DOCTYPE html>
<html lang="{{ session('guest_locale', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SP3-POC PQC')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @php
        $guestTheme = session('guest_theme', 'light');
    @endphp
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body[data-theme='dark'] {
            background: linear-gradient(135deg, #020617 0%, #0f172a 55%, #1e293b 100%);
            color: #e2e8f0;
        }

        body[data-theme='dark'] .guest-topbar-button {
            background: #1e293b !important;
            color: #e2e8f0 !important;
            border-color: #334155 !important;
        }

        body[data-theme='dark'] .guest-auth-shell {
            background: linear-gradient(135deg, #020617 0%, #0f172a 55%, #1e293b 100%) !important;
        }

        body[data-theme='dark'] .guest-auth-heading,
        body[data-theme='dark'] .guest-auth-subheading,
        body[data-theme='dark'] .guest-auth-footer {
            color: #cbd5e1 !important;
        }

        body[data-theme='dark'] .guest-auth-card {
            background: #0f172a !important;
            color: #e2e8f0 !important;
            border: 1px solid #1e293b !important;
        }

        body[data-theme='dark'] .guest-auth-card-muted,
        body[data-theme='dark'] .guest-auth-card .text-gray-600,
        body[data-theme='dark'] .guest-auth-card .text-gray-500,
        body[data-theme='dark'] .guest-auth-card .text-gray-700 {
            color: #cbd5e1 !important;
        }

        body[data-theme='dark'] .guest-auth-card .border-gray-300,
        body[data-theme='dark'] .guest-auth-card .border-gray-200 {
            border-color: #334155 !important;
        }

        body[data-theme='dark'] .guest-auth-card .bg-blue-50 {
            background: rgba(30, 64, 175, 0.18) !important;
            border-color: rgba(96, 165, 250, 0.25) !important;
            color: #bfdbfe !important;
        }

        body[data-theme='dark'] .guest-auth-card input {
            background: #0b1220 !important;
            color: #e2e8f0 !important;
            border-color: #334155 !important;
        }

        body[data-theme='dark'] .guest-auth-card input::placeholder {
            color: #64748b !important;
        }
    </style>
    @yield('extra_css')
</head>
<body data-theme="{{ $guestTheme }}">
    <div class="fixed right-4 top-4 z-50 flex items-center gap-3">
        <form action="{{ route('guest.preferences.theme.toggle') }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="guest-topbar-button flex h-11 w-11 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-700 shadow-sm transition hover:bg-gray-50" title="{{ $guestTheme === 'dark' ? __('ui.light_mode') : __('ui.dark_mode') }}">
                @if($guestTheme === 'dark')
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-10h-1M4.34 12h-1m15.02 6.36l-.7-.7M6.34 6.34l-.7-.7m12.72 0l-.7.7M6.34 17.66l-.7.7M12 8a4 4 0 100 8 4 4 0 000-8z"></path></svg>
                @else
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3c0 .24-.01.48-.01.72A9 9 0 0021 12.79z"></path></svg>
                @endif
            </button>
        </form>
        <form action="{{ route('guest.preferences.language.toggle') }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="guest-topbar-button flex h-11 min-w-11 items-center justify-center rounded-full border border-gray-200 bg-white px-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50" title="{{ __('ui.language') }}">
                {{ strtoupper(session('guest_locale', app()->getLocale())) }}
            </button>
        </form>
    </div>
    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @yield('extra_js')
</body>
</html>
