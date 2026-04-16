@extends('layouts.app')

@section('title', __('ui.profile_title') . ' - SP3-POC PQC')
@section('page_title', __('ui.profile_title'))

@section('content')
@php
    $profileTheme = match (auth()->user()->role) {
        'admin' => [
            'header' => 'from-slate-700 to-slate-900',
            'subtleBorder' => 'border-slate-200',
            'accentText' => 'text-slate-700',
        ],
        'sekretariat' => [
            'header' => 'from-teal-700 to-cyan-800',
            'subtleBorder' => 'border-teal-200',
            'accentText' => 'text-teal-700',
        ],
        'ketua_pmo' => [
            'header' => 'from-rose-700 to-fuchsia-800',
            'subtleBorder' => 'border-rose-200',
            'accentText' => 'text-rose-700',
        ],
        'pengarah' => [
            'header' => 'from-emerald-700 to-green-900',
            'subtleBorder' => 'border-emerald-200',
            'accentText' => 'text-emerald-700',
        ],
        'panel_penilai' => [
            'header' => 'from-violet-700 to-purple-900',
            'subtleBorder' => 'border-violet-200',
            'accentText' => 'text-violet-700',
        ],
        default => [
            'header' => 'from-blue-700 to-indigo-900',
            'subtleBorder' => 'border-blue-200',
            'accentText' => 'text-blue-700',
        ],
    };
@endphp
<div class="container mx-auto px-4 py-6 space-y-6">
    <div class="bg-gradient-to-r {{ $profileTheme['header'] }} rounded-lg shadow-lg p-6 text-white">
        <h1 class="text-2xl font-bold">{{ __('ui.profile_title') }}, {{ $user->company_name ?: $user->name }}</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6 lg:col-span-1 border {{ $profileTheme['subtleBorder'] }}">
            <h2 class="text-lg font-semibold text-gray-900 mb-4 {{ $profileTheme['accentText'] }}">{{ __('ui.company_info') }}</h2>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-500">{{ __('ui.company_name') }}</p>
                    <p class="font-medium text-gray-900">{{ $user->company_name ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">{{ __('ui.ssm_no') }}</p>
                    <p class="font-medium text-gray-900">{{ $user->no_ssm ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">{{ __('ui.pqc_id') }}</p>
                    <p class="font-medium text-gray-900">{{ $user->pqc_id ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">{{ __('ui.email') }}</p>
                    <p class="font-medium text-gray-900">{{ $user->email }}</p>
                </div>

            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 lg:col-span-2 border {{ $profileTheme['subtleBorder'] }}">
            <h2 class="text-lg font-semibold text-gray-900 mb-4 {{ $profileTheme['accentText'] }}">{{ __('ui.background') }}</h2>

            @if($permohonan)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">{{ __('ui.proposal_title') }}</p>
                        <p class="font-medium text-gray-900">{{ $permohonan->tajuk_cadangan ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">{{ __('ui.business_field') }}</p>
                        <p class="font-medium text-gray-900">{{ $permohonan->bidang_perniagaan ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">{{ __('ui.company_category') }}</p>
                        <p class="font-medium text-gray-900">{{ $permohonan->kategori_syarikat ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">{{ __('ui.established_year') }}</p>
                        <p class="font-medium text-gray-900">{{ $permohonan->tahun_penubuhan ?: '-' }}</p>
                    </div>
                </div>

                <div class="mt-4">
                    <p class="text-gray-500 text-sm">{{ __('ui.quantum_experience') }}</p>
                    <p class="font-medium text-gray-900 mt-1">{{ $permohonan->pengalaman_teknologi_kuantum ?: '-' }}</p>
                </div>
            @else
                <p class="text-sm text-gray-600">{{ __('ui.background_not_available') }}</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border {{ $profileTheme['subtleBorder'] }}">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 {{ $profileTheme['accentText'] }}">{{ __('ui.project_members') }}</h2>

        @if($permohonan && $permohonan->ahliProjek->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-left text-gray-600">
                            <th class="py-2 pr-4">{{ __('ui.name') }}</th>
                            <th class="py-2 pr-4">{{ __('ui.ic_no') }}</th>
                            <th class="py-2 pr-4">{{ __('ui.position') }}</th>
                            <th class="py-2 pr-4">{{ __('ui.email') }}</th>
                            <th class="py-2">{{ __('ui.phone_no') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permohonan->ahliProjek as $ahli)
                            <tr class="border-b border-gray-100">
                                <td class="py-2 pr-4 font-medium text-gray-900">{{ $ahli->nama ?: '-' }}</td>
                                <td class="py-2 pr-4">{{ $ahli->nokp ?: '-' }}</td>
                                <td class="py-2 pr-4">{{ $ahli->jawatan ?: '-' }}</td>
                                <td class="py-2 pr-4">{{ $ahli->emel ?: '-' }}</td>
                                <td class="py-2">{{ $ahli->hp ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-gray-600">{{ __('ui.no_project_members') }}</p>
        @endif
    </div>
</div>
@endsection
