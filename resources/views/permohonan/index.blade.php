@extends('layouts.app')

@section('extra_css')
<style>
    body[data-theme='dark'] .permohonan-staff-panel {
        background: #1e293b !important;
        border-color: #334155 !important;
        box-shadow: 0 20px 60px rgba(2, 6, 23, 0.35) !important;
    }

    body[data-theme='dark'] .permohonan-staff-toolbar {
        background: linear-gradient(90deg, #1e293b 0%, #0f172a 55%, #111827 100%) !important;
        border-color: #334155 !important;
    }

    body[data-theme='dark'] .permohonan-staff-table {
        background: #1e293b !important;
    }

    body[data-theme='dark'] .permohonan-staff-table thead {
        background: #334155 !important;
    }

    body[data-theme='dark'] .permohonan-staff-table tbody {
        background: #1e293b !important;
    }

    body[data-theme='dark'] .permohonan-staff-table tbody tr:hover {
        background: #243244 !important;
    }

    body[data-theme='dark'] .permohonan-staff-table .permohonan-staff-code {
        background: #0f172a !important;
        color: #e2e8f0 !important;
    }

    body[data-theme='dark'] .permohonan-staff-table .permohonan-staff-meta {
        color: #94a3b8 !important;
    }

    body[data-theme='dark'] .permohonan-staff-table .permohonan-staff-pill-neutral {
        background: #0f172a !important;
        color: #cbd5e1 !important;
    }
</style>
@endsection

@section('content')
@php
    $user = auth()->user();
    $isStaffTableRole = in_array($user->role, ['sekretariat', 'ketua_pmo', 'pengarah', 'admin'], true);
    $staffTheme = match ($user->role) {
        'admin' => [
            'header' => 'from-slate-700 via-slate-800 to-slate-900',
            'accent' => 'text-slate-700',
            'soft' => 'bg-slate-100 text-slate-700',
            'button' => 'bg-slate-900 hover:bg-slate-800',
        ],
        'sekretariat' => [
            'header' => 'from-teal-600 via-cyan-700 to-sky-800',
            'accent' => 'text-teal-700',
            'soft' => 'bg-teal-100 text-teal-700',
            'button' => 'bg-teal-700 hover:bg-teal-800',
        ],
        'ketua_pmo' => [
            'header' => 'from-amber-500 via-orange-600 to-orange-700',
            'accent' => 'text-orange-700',
            'soft' => 'bg-orange-100 text-orange-700',
            'button' => 'bg-orange-700 hover:bg-orange-800',
        ],
        'pengarah' => [
            'header' => 'from-emerald-600 via-green-700 to-emerald-800',
            'accent' => 'text-emerald-700',
            'soft' => 'bg-emerald-100 text-emerald-700',
            'button' => 'bg-emerald-700 hover:bg-emerald-800',
        ],
        default => [
            'header' => 'from-blue-600 via-blue-700 to-indigo-800',
            'accent' => 'text-blue-700',
            'soft' => 'bg-blue-100 text-blue-700',
            'button' => 'bg-blue-700 hover:bg-blue-800',
        ],
    };
    $statusClasses = [
        'Draf' => 'bg-gray-100 text-gray-800',
        'Baru' => 'bg-blue-100 text-blue-800',
        'Sedang Diproses' => 'bg-yellow-100 text-yellow-800',
        'Menunggu Pengesahan' => 'bg-orange-100 text-orange-800',
        'Menunggu Kelulusan' => 'bg-purple-100 text-purple-800',
        'Diluluskan' => 'bg-green-100 text-green-800',
        'Ditolak' => 'bg-red-100 text-red-800',
        'Ditolak (Pembetulan)' => 'bg-red-100 text-red-800',
        'Menunggu Dokumen Perjanjian' => 'bg-indigo-100 text-indigo-800',
        'Menunggu Surat Tawaran MKN' => 'bg-purple-100 text-purple-800',
        'Semakan Perjanjian' => 'bg-amber-100 text-amber-800',
        'Selesai Perjanjian' => 'bg-green-100 text-green-800',
    ];
    $statusLabels = [
        'Draf' => 'Draf',
        'Baru' => 'Baru',
        'Sedang Diproses' => 'Diproses',
        'Menunggu Pengesahan' => 'Pengesahan',
        'Menunggu Kelulusan' => 'Kelulusan',
        'Diluluskan' => 'Lulus',
        'Ditolak' => 'Ditolak',
        'Ditolak (Pembetulan)' => 'Pembetulan',
        'Menunggu Dokumen Perjanjian' => 'Dokumen',
        'Menunggu Surat Tawaran MKN' => 'Surat MKN',
        'Semakan Perjanjian' => 'Semakan',
        'Selesai Perjanjian' => 'Selesai',
    ];
    $pageCollection = $permohonan->getCollection();
    $urgentStatuses = ['Baru', 'Sedang Diproses', 'Menunggu Pengesahan'];
    $activeStatuses = ['Diluluskan', 'Menunggu Dokumen Perjanjian', 'Semakan Perjanjian', 'Selesai Perjanjian'];
@endphp

<div class="container mx-auto px-4 py-6">
    @if($isStaffTableRole)
        <div class="mb-8 overflow-hidden rounded-3xl bg-gradient-to-r {{ $staffTheme['header'] }} shadow-xl">
            <div class="flex flex-col gap-6 px-6 py-8 text-white lg:flex-row lg:items-end lg:justify-between lg:px-8">
                <div class="max-w-2xl">
                    <span class="inline-flex rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-white/90">Pusat Semakan</span>
                    <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">Senarai Permohonan</h1>
                    <p class="mt-3 text-sm text-white/80 sm:text-base">Semakan pantas untuk {{ $user->role_label }}.</p>
                </div>
                <div class="grid w-full gap-3 sm:grid-cols-3 lg:max-w-2xl">
                    <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-white/70">Jumlah Rekod</p>
                        <p class="mt-3 text-3xl font-bold">{{ $permohonan->total() }}</p>
                        <p class="mt-1 text-sm text-white/75">Semua rekod</p>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-white/70">Perlu Tindakan</p>
                        <p class="mt-3 text-3xl font-bold">{{ $pageCollection->whereIn('status', $urgentStatuses)->count() }}</p>
                        <p class="mt-1 text-sm text-white/75">Halaman ini</p>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-white/70">Fasa Aktif</p>
                        <p class="mt-3 text-3xl font-bold">{{ $pageCollection->whereIn('status', $activeStatuses)->count() }}</p>
                        <p class="mt-1 text-sm text-white/75">Aktif kini</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Permohonan Saya</h1>
        </div>
    @endif

    @if ($permohonan->count() > 0)
        @if ($isStaffTableRole)
            <div class="permohonan-staff-panel overflow-hidden rounded-3xl border border-gray-200/80 bg-white shadow-[0_20px_60px_rgba(15,23,42,0.08)]">
                <div class="permohonan-staff-toolbar flex flex-col gap-4 border-b border-gray-100 bg-gradient-to-r from-white via-gray-50 to-white px-6 py-5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Paparan Rekod</p>
                        <p class="mt-1 text-sm text-gray-500">{{ $permohonan->firstItem() }} - {{ $permohonan->lastItem() }} / {{ $permohonan->total() }} rekod</p>
                    </div>
                    <div class="flex flex-wrap gap-2 text-xs font-medium">
                        <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-gray-600">TRL</span>
                        <span class="inline-flex items-center rounded-full {{ $staffTheme['soft'] }} px-3 py-1">{{ $user->role_label }}</span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="permohonan-staff-table min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50/80">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-[0.18em] text-gray-500">No. Pendaftaran</th>
                                <th scope="col" class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-[0.18em] text-gray-500">Syarikat</th>
                                <th scope="col" class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-[0.18em] text-gray-500">Permohonan</th>
                                <th scope="col" class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-[0.18em] text-gray-500">Tahap TRL</th>
                                <th scope="col" class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-[0.18em] text-gray-500">Geran</th>
                                <th scope="col" class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-[0.18em] text-gray-500">Tarikh</th>
                                <th scope="col" class="px-6 py-4 text-left text-[11px] font-semibold uppercase tracking-[0.18em] text-gray-500">Status</th>
                                <th scope="col" class="px-6 py-4 text-right text-[11px] font-semibold uppercase tracking-[0.18em] text-gray-500">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @foreach ($permohonan as $item)
                                <tr class="group align-top transition hover:bg-slate-50/70">
                                    <td class="px-6 py-4">
                                        <span class="permohonan-staff-code inline-flex rounded-xl bg-gray-100 px-3 py-2 text-sm font-semibold tracking-wide text-gray-700">{{ $item->no_pendaftaran_syarikat }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-semibold text-gray-800">{{ $item->nama_syarikat }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="min-w-0">
                                            <div class="max-w-xs text-base font-semibold leading-6 text-gray-900">{{ $item->tajuk_cadangan }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="max-w-[16rem] text-sm leading-6 text-gray-700">{{ $item->tahap_trl_label }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $item->perlukan_geran ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-rose-50 text-rose-700 ring-1 ring-rose-200' }}">{{ $item->perlukan_geran ? 'Ya' : 'Tidak' }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-semibold text-gray-800">{{ $item->created_at->format('d/m/Y') }}</div>
                                        <div class="permohonan-staff-meta mt-1 text-xs text-gray-400">{{ $item->created_at->diffForHumans() }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex whitespace-nowrap rounded-full px-4 py-2 text-sm font-semibold shadow-sm {{ $statusClasses[$item->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ $statusLabels[$item->status] ?? $item->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('permohonan.show', $item->id) }}" class="inline-flex whitespace-nowrap items-center rounded-xl {{ $staffTheme['button'] }} px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition group-hover:translate-x-0.5">
                                            Lihat
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 gap-4">
                @foreach ($permohonan as $item)
                    <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h2 class="text-xl font-semibold text-gray-900">{{ $item->tajuk_cadangan }}</h2>
                                    <p class="text-sm text-gray-600">{{ $item->nama_syarikat }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $statusClasses[$item->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $item->status }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                                <div>
                                    <p class="text-gray-600">No. Pendaftaran</p>
                                    <p class="font-medium">{{ $item->no_pendaftaran_syarikat }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Tahap TRL</p>
                                    <p class="font-medium">{{ $item->tahap_trl_label }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Perlukan Geran</p>
                                    <p class="font-medium">{{ $item->perlukan_geran ? 'Ya' : 'Tidak' }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Tarikh Dikemukakan</p>
                                    <p class="font-medium">{{ $item->created_at->format('d/m/Y') }}</p>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <a href="{{ route('permohonan.show', $item->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                                    Lihat Butiran
                                </a>
                                @if ($item->status === 'Draf')
                                    <a href="{{ route('permohonan.edit', $item->id) }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-sm">
                                        Kemaskini
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-6">
            {{ $permohonan->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-600 mb-4">Tiada permohonan ditemui</p>

        </div>
    @endif

 @if ($user->role == 'participant' && $permohonan->count() === 0)
    <div class="mt-6">
        <a href="{{ route('permohonan.create') }}" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium inline-block">
            + Permohonan Baru
        </a>
    </div>
@endif
</div>
@endsection
