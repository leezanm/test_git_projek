@extends('layouts.app')

@section('title', __('ui.settings') . ' - SP3-POC PQC')
@section('page_title', __('ui.settings'))

@section('content')
@php
    $settingsTheme = match (auth()->user()->role) {
        'admin' => [
            'header' => 'from-slate-700 to-slate-900',
            'subText' => 'text-slate-100',
            'focus' => 'focus:ring-slate-500',
            'button' => 'bg-slate-600 hover:bg-slate-700',
        ],
        'sekretariat' => [
            'header' => 'from-teal-700 to-cyan-700',
            'subText' => 'text-teal-100',
            'focus' => 'focus:ring-teal-500',
            'button' => 'bg-teal-600 hover:bg-teal-700',
        ],
        'ketua_pmo' => [
            'header' => 'from-amber-700 to-orange-700',
            'subText' => 'text-amber-100',
            'focus' => 'focus:ring-amber-500',
            'button' => 'bg-amber-600 hover:bg-amber-700',
        ],
        'pengarah' => [
            'header' => 'from-emerald-700 to-green-800',
            'subText' => 'text-emerald-100',
            'focus' => 'focus:ring-emerald-500',
            'button' => 'bg-emerald-600 hover:bg-emerald-700',
        ],
        'panel_penilai' => [
            'header' => 'from-violet-700 to-purple-800',
            'subText' => 'text-violet-100',
            'focus' => 'focus:ring-violet-500',
            'button' => 'bg-violet-600 hover:bg-violet-700',
        ],
        default => [
            'header' => 'from-blue-600 to-blue-700',
            'subText' => 'text-blue-100',
            'focus' => 'focus:ring-blue-500',
            'button' => 'bg-blue-600 hover:bg-blue-700',
        ],
    };
@endphp

<div class="container mx-auto px-4 py-6 space-y-6">
    <div class="bg-gradient-to-r {{ $settingsTheme['header'] }} rounded-lg shadow-lg p-6 text-white">
        <h1 class="text-2xl font-bold">{{ __('ui.settings_title') }}</h1>
        <p class="{{ $settingsTheme['subText'] }} mt-2">{{ __('ui.settings_password_only_subtitle') }}</p>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __('ui.change_password') }}</h2>

            <form action="{{ route('settings.password.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">{{ __('ui.current_password') }}</label>
                    <input id="current_password" name="current_password" type="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 {{ $settingsTheme['focus'] }} focus:border-transparent">
                    @error('current_password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">{{ __('ui.new_password') }}</label>
                    <input id="new_password" name="new_password" type="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 {{ $settingsTheme['focus'] }} focus:border-transparent">
                    @error('new_password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">{{ __('ui.confirm_new_password') }}</label>
                    <input id="new_password_confirmation" name="new_password_confirmation" type="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 {{ $settingsTheme['focus'] }} focus:border-transparent">
                </div>

                <button type="submit" class="px-5 py-2 {{ $settingsTheme['button'] }} text-white rounded-lg font-medium">
                    {{ __('ui.save_password') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
