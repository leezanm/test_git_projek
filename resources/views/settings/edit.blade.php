@extends('layouts.app')

@section('title', __('ui.settings') . ' - SP3-POC PQC')
@section('page_title', __('ui.settings'))

@section('extra_css')
    @include('permohonan._form_wizard_styles')
    <style>
        #account-section,
        #security-section {
            scroll-margin-top: 7rem;
        }
    </style>
@endsection

@section('content')
@php
    $settingsTheme = match (auth()->user()->role) {
        'admin' => [
            'header' => 'from-slate-700 to-slate-900',
            'subText' => 'text-slate-100',
            'focus' => 'focus:ring-slate-500',
            'button' => 'bg-slate-600 hover:bg-slate-700',
            'tab' => 'bg-slate-700 text-white',
            'softTab' => 'bg-slate-100 text-slate-700',
            'panel' => 'bg-slate-50 border-slate-200',
        ],
        'sekretariat' => [
            'header' => 'from-teal-700 to-cyan-700',
            'subText' => 'text-teal-100',
            'focus' => 'focus:ring-teal-500',
            'button' => 'bg-teal-600 hover:bg-teal-700',
            'tab' => 'bg-teal-700 text-white',
            'softTab' => 'bg-teal-50 text-teal-700',
            'panel' => 'bg-teal-50 border-teal-200',
        ],
        'ketua_pmo' => [
            'header' => 'from-rose-700 to-fuchsia-800',
            'subText' => 'text-rose-100',
            'focus' => 'focus:ring-rose-500',
            'button' => 'bg-rose-600 hover:bg-rose-700',
            'tab' => 'bg-rose-700 text-white',
            'softTab' => 'bg-rose-50 text-rose-700',
            'panel' => 'bg-rose-50 border-rose-200',
        ],
        'pengarah' => [
            'header' => 'from-emerald-700 to-green-800',
            'subText' => 'text-emerald-100',
            'focus' => 'focus:ring-emerald-500',
            'button' => 'bg-emerald-600 hover:bg-emerald-700',
            'tab' => 'bg-emerald-700 text-white',
            'softTab' => 'bg-emerald-50 text-emerald-700',
            'panel' => 'bg-emerald-50 border-emerald-200',
        ],
        'panel_penilai' => [
            'header' => 'from-violet-700 to-purple-800',
            'subText' => 'text-violet-100',
            'focus' => 'focus:ring-violet-500',
            'button' => 'bg-violet-600 hover:bg-violet-700',
            'tab' => 'bg-violet-700 text-white',
            'softTab' => 'bg-violet-50 text-violet-700',
            'panel' => 'bg-violet-50 border-violet-200',
        ],
        default => [
            'header' => 'from-blue-700 to-indigo-900',
            'subText' => 'text-blue-100',
            'focus' => 'focus:ring-blue-600',
            'button' => 'bg-blue-700 hover:bg-blue-800',
            'tab' => 'bg-blue-700 text-white',
            'softTab' => 'bg-blue-50 text-blue-700',
            'panel' => 'bg-blue-50 border-blue-200',
        ],
    };

    $roleLabel = match ($user->role) {
        'admin' => 'Admin',
        'sekretariat' => 'Sekretariat',
        'ketua_pmo' => 'Ketua PMO',
        'pengarah' => 'Pengarah',
        'panel_penilai' => 'Panel Penilai',
        'participant' => 'Peserta',
        default => ucfirst(str_replace('_', ' ', (string) $user->role)),
    };

    $themeLabel = ($user->theme_preference ?? 'light') === 'dark'
        ? (app()->getLocale() === 'ms' ? 'Gelap' : 'Dark')
        : (app()->getLocale() === 'ms' ? 'Cerah' : 'Light');
    $languageLabel = ($user->locale_preference ?? 'ms') === 'en' ? 'English' : 'Bahasa Melayu';
    $accountSectionTitle = app()->getLocale() === 'ms' ? 'Maklumat Akaun' : 'Account Information';
    $accountSectionSubtitle = app()->getLocale() === 'ms'
        ? 'Susunan halaman ini mengikuti modul permohonan lama, dengan maklumat akaun dipaparkan dahulu sebelum tindakan keselamatan.'
        : 'This page follows the old application module arrangement, showing account details before security actions.';
    $securitySectionTitle = app()->getLocale() === 'ms' ? 'Tukar Kata Laluan' : 'Change Password';
    $securitySectionSubtitle = app()->getLocale() === 'ms'
        ? 'Masukkan kata laluan semasa dan kata laluan baharu untuk mengemas kini akses akaun anda.'
        : 'Enter your current and new passwords to update your account access.';
    $preferencesNote = app()->getLocale() === 'ms'
        ? 'Tema paparan dan bahasa antaramuka masih diurus terus daripada navbar seperti dalam aliran sistem semasa.'
        : 'Theme and language preferences are still managed directly from the navbar in the current system flow.';
    $hasPasswordErrors = $errors->has('current_password') || $errors->has('new_password') || $errors->has('new_password_confirmation');
@endphp

<div class="container mx-auto px-4 py-6 permohonan-form-page">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ __('ui.settings_title') }}</h1>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ __('ui.settings_password_only_subtitle') }}</p>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 dark:border-green-900 dark:bg-green-900/20">
            <h3 class="mb-1 font-semibold text-green-800 dark:text-green-400">{{ app()->getLocale() === 'ms' ? 'Tindakan berjaya' : 'Action completed' }}</h3>
            <p class="text-sm text-green-700 dark:text-green-300">{{ session('success') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-900 dark:bg-red-900/20">
            <h3 class="mb-2 font-semibold text-red-800 dark:text-red-400">{{ app()->getLocale() === 'ms' ? 'Sila betulkan kesilapan berikut:' : 'Please correct the following errors:' }}</h3>
            <ul class="list-disc list-inside text-sm text-red-700 dark:text-red-300">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="permohonan-form-wizard overflow-hidden rounded-lg bg-white shadow-lg dark:bg-gray-900 dark:text-gray-100" data-settings-tabs data-initial-panel="{{ $hasPasswordErrors ? 'security' : 'account' }}">
        <div class="bg-gradient-to-r {{ $settingsTheme['header'] }} px-6 py-4">
            <div class="mb-3 flex items-center justify-between gap-4">
                <div>
                    <h2 class="font-semibold text-white">{{ __('ui.settings') }}</h2>
                    <p class="mt-1 text-sm {{ $settingsTheme['subText'] }}">{{ $accountSectionSubtitle }}</p>
                </div>
                <span class="text-sm font-medium {{ $settingsTheme['subText'] }}">
                    {{ app()->getLocale() === 'ms' ? 'Langkah 1 dari 2' : 'Step 1 of 2' }}
                </span>
            </div>
            <div class="h-2 w-full rounded-full bg-slate-900/30">
                <div class="h-2 w-full rounded-full bg-white"></div>
            </div>
        </div>

        <div class="overflow-x-auto border-b border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800">
            <div class="flex min-w-min gap-2 px-4 py-2" role="tablist" aria-label="Settings sections">
                <button type="button" class="rounded-t-lg px-4 py-3 text-sm font-medium transition dark:text-gray-300" data-settings-tab="account" role="tab" aria-controls="account-section" aria-selected="false" data-active-class="{{ $settingsTheme['tab'] }}" data-inactive-class="{{ $settingsTheme['softTab'] }}">
                    {{ $accountSectionTitle }}
                </button>
                <button type="button" class="rounded-t-lg px-4 py-3 text-sm font-medium transition dark:text-gray-300" data-settings-tab="security" role="tab" aria-controls="security-section" aria-selected="false" data-active-class="{{ $settingsTheme['tab'] }}" data-inactive-class="{{ $settingsTheme['softTab'] }}">
                    {{ $securitySectionTitle }}
                </button>
            </div>
        </div>

        <div class="p-8 dark:bg-gray-900">
            <section id="account-section" data-settings-panel="account">
                <h2 class="mb-6 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $accountSectionTitle }}</h2>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ app()->getLocale() === 'ms' ? 'Nama Pengguna' : 'User Name' }}</label>
                        <input type="text" value="{{ $user->name }}" readonly class="w-full cursor-not-allowed rounded-lg border border-gray-300 bg-gray-100 px-4 py-2 text-gray-700 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ app()->getLocale() === 'ms' ? 'E-mel' : 'Email' }}</label>
                        <input type="text" value="{{ $user->email }}" readonly class="w-full cursor-not-allowed rounded-lg border border-gray-300 bg-gray-100 px-4 py-2 text-gray-700 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300">
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ app()->getLocale() === 'ms' ? 'Syarikat / Organisasi' : 'Company / Organization' }}</label>
                        <input type="text" value="{{ $user->company_name ?: '-' }}" readonly class="w-full cursor-not-allowed rounded-lg border border-gray-300 bg-gray-100 px-4 py-2 text-gray-700 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ app()->getLocale() === 'ms' ? 'Peranan' : 'Role' }}</label>
                        <input type="text" value="{{ $roleLabel }}" readonly class="w-full cursor-not-allowed rounded-lg border border-gray-300 bg-gray-100 px-4 py-2 text-gray-700 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300">
                    </div>
                </div>

                <div class="mt-6 rounded-lg border p-5 {{ $settingsTheme['panel'] }} dark:bg-gray-800 dark:border-gray-700">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-gray-600 dark:text-gray-300">{{ app()->getLocale() === 'ms' ? 'Tema' : 'Theme' }}</p>
                            <p class="mt-2 text-base font-semibold text-gray-900 dark:text-white">{{ $themeLabel }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-gray-600 dark:text-gray-300">{{ app()->getLocale() === 'ms' ? 'Bahasa' : 'Language' }}</p>
                            <p class="mt-2 text-base font-semibold text-gray-900 dark:text-white">{{ $languageLabel }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-gray-600 dark:text-gray-300">{{ app()->getLocale() === 'ms' ? 'Status Keselamatan' : 'Security Status' }}</p>
                            <p class="mt-2 text-base font-semibold text-gray-900 dark:text-white">{{ app()->getLocale() === 'ms' ? 'Kata laluan aktif' : 'Password active' }}</p>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-gray-600 dark:text-gray-300">{{ $preferencesNote }}</p>
                </div>
            </section>

            <section id="security-section" data-settings-panel="security" class="hidden">
                <h2 class="mb-2 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $securitySectionTitle }}</h2>
                <p class="mb-6 text-sm text-gray-600 dark:text-gray-400">{{ $securitySectionSubtitle }}</p>

                <form action="{{ route('settings.password.update') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label for="current_password" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('ui.current_password') }}</label>
                            <input id="current_password" name="current_password" type="password" required class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-100 {{ $settingsTheme['focus'] }}">
                            @error('current_password')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="new_password" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('ui.new_password') }}</label>
                            <input id="new_password" name="new_password" type="password" required class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-100 {{ $settingsTheme['focus'] }}">
                            @error('new_password')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="new_password_confirmation" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('ui.confirm_new_password') }}</label>
                            <input id="new_password_confirmation" name="new_password_confirmation" type="password" required class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-100">
                        </div>
                    </div>
                    <div class="mt-8 flex flex-col gap-3 border-t border-gray-200 bg-gray-50 px-8 py-5 dark:border-gray-700 dark:bg-gray-800 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ app()->getLocale() === 'ms' ? 'Gunakan susunan ini seperti modul permohonan lama: semak maklumat akaun dahulu, kemudian simpan perubahan keselamatan.' : 'Use this flow like the old application module: review account information first, then save security changes.' }}
                        </p>
                        <button type="submit" class="rounded-lg px-6 py-2.5 font-medium text-white transition {{ $settingsTheme['button'] }}">
                            {{ __('ui.save_password') }}
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const root = document.querySelector('[data-settings-tabs]');
    if (!root) {
        return;
    }

    const tabs = Array.from(root.querySelectorAll('[data-settings-tab]'));
    const panels = Array.from(root.querySelectorAll('[data-settings-panel]'));

    const showPanel = function (panelName, updateHash = true) {
        tabs.forEach(function (tab) {
            const isActive = tab.dataset.settingsTab === panelName;
            const activeClass = tab.dataset.activeClass || '';
            const inactiveClass = tab.dataset.inactiveClass || '';
            tab.className = 'rounded-t-lg px-4 py-3 text-sm font-medium transition ' + (isActive ? activeClass : inactiveClass);
            tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });

        panels.forEach(function (panel) {
            const isActive = panel.dataset.settingsPanel === panelName;
            panel.classList.toggle('hidden', !isActive);
        });

        if (updateHash) {
            const hash = panelName === 'security' ? '#security-section' : '#account-section';
            history.replaceState(null, '', hash);
        }
    };

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            showPanel(tab.dataset.settingsTab);
        });
    });

    const hashPanel = window.location.hash === '#security-section'
        ? 'security'
        : (window.location.hash === '#account-section' ? 'account' : null);

    showPanel(hashPanel || root.dataset.initialPanel || 'account', false);
});
</script>
@endsection