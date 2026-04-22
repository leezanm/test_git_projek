@extends('layouts.app')

@section('title', 'Pengurusan Sistem - Admin')
@section('page_title', 'Pengurusan Sistem')

@section('extra_css')
<style>
    .system-management-page {
        color: #0f172a;
    }

    .system-anchor {
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }

    .system-anchor:hover {
        border-color: #cbd5e1;
    }

    .system-card {
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .system-form {
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .system-input {
        transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
    }

    .system-table tbody tr {
        transition: background-color 0.2s ease;
    }

    .system-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .system-danger-btn {
        transition: all 0.2s ease;
    }

    .system-danger-btn:hover {
        transform: translateY(-1px);
    }

    body[data-theme='dark'] .system-management-page {
        color: #e2e8f0;
    }

    body[data-theme='dark'] .system-anchor {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }

    body[data-theme='dark'] .system-anchor:hover {
        background-color: #334155 !important;
        border-color: #475569 !important;
        color: #f8fafc !important;
    }

    body[data-theme='dark'] .system-card {
        background-color: #111827 !important;
        border-color: #334155 !important;
        box-shadow: 0 14px 34px rgba(2, 6, 23, 0.3);
    }

    body[data-theme='dark'] .system-card-head {
        border-color: #334155 !important;
        background: linear-gradient(180deg, rgba(30, 41, 59, 0.55), rgba(17, 24, 39, 0.2));
    }

    body[data-theme='dark'] .system-form {
        background-color: #0b1220 !important;
        border-color: #334155 !important;
    }

    body[data-theme='dark'] .system-input {
        background-color: #0f172a !important;
        border-color: #475569 !important;
        color: #f8fafc !important;
    }

    body[data-theme='dark'] .system-input::placeholder {
        color: #94a3b8;
    }

    body[data-theme='dark'] .system-input:focus {
        border-color: #60a5fa !important;
        box-shadow: 0 0 0 2px rgba(96, 165, 250, 0.25) !important;
    }

    body[data-theme='dark'] .system-table-wrap {
        border: 1px solid #334155;
        border-radius: 0.85rem;
        background-color: #0f172a;
    }

    body[data-theme='dark'] .system-table-head {
        background-color: #1e293b !important;
        color: #cbd5e1 !important;
    }

    body[data-theme='dark'] .system-table-body {
        color: #e2e8f0;
    }

    body[data-theme='dark'] .system-table-body tr {
        border-color: #334155 !important;
    }

    body[data-theme='dark'] .system-table-body tr:hover {
        background-color: #1e293b;
    }

    body[data-theme='dark'] .system-danger-btn {
        background-color: #7f1d1d !important;
        color: #fee2e2 !important;
    }

    body[data-theme='dark'] .system-danger-btn:hover {
        background-color: #991b1b !important;
        color: #fff1f2 !important;
    }

    body[data-theme='dark'] .system-success-alert {
        border-color: rgba(16, 185, 129, 0.45) !important;
        background-color: rgba(6, 78, 59, 0.35) !important;
        color: #a7f3d0 !important;
    }

    body[data-theme='dark'] .system-error-alert {
        border-color: rgba(248, 113, 113, 0.45) !important;
        background-color: rgba(127, 29, 29, 0.35) !important;
        color: #fecaca !important;
    }
</style>
@endsection

@section('content')
<div class="system-management-page space-y-6">
    <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pengurusan Sistem</h1>
            <p class="text-sm text-gray-600">Urus jadual rujukan sistem untuk Tahap TRL, Kategori Cadangan, dan Kategori Syarikat.</p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <a href="#tahap-trl" class="system-anchor rounded-full bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">Tahap TRL</a>
            <a href="#kategori-cadangan" class="system-anchor rounded-full bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">Kategori Cadangan</a>
            <a href="#kategori-syarikat" class="system-anchor rounded-full bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">Kategori Syarikat</a>
        </div>
    </div>

    @if (session('success'))
        <div class="system-success-alert rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="system-error-alert rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <section id="tahap-trl" class="system-card rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="system-card-head border-b border-gray-100 px-6 py-5">
            <h2 class="text-lg font-semibold text-gray-900">Tahap TRL</h2>
            <p class="mt-1 text-sm text-gray-500">Tambah atau padam rujukan Tahap TRL yang digunakan dalam borang permohonan.</p>
        </div>
        <div class="grid gap-6 px-6 py-6 xl:grid-cols-[22rem_minmax(0,1fr)]">
            <form action="{{ route('admin.system-management.tahap-trl.store') }}" method="POST" class="system-form space-y-4 rounded-xl border border-gray-200 bg-gray-50 p-4">
                @csrf
                <div>
                    <label for="tahap_trl_kod" class="mb-2 block text-sm font-medium text-gray-700">Kod</label>
                    <input id="tahap_trl_kod" name="tahap_trl_kod" type="text" value="{{ old('tahap_trl_kod') }}" class="system-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Contoh: TRL 10">
                    @if($errors->tahapTrl->has('tahap_trl_kod'))
                        <p class="mt-1 text-xs text-red-600">{{ $errors->tahapTrl->first('tahap_trl_kod') }}</p>
                    @endif
                </div>
                <div>
                    <label for="tahap_trl_nama" class="mb-2 block text-sm font-medium text-gray-700">Nama</label>
                    <input id="tahap_trl_nama" name="tahap_trl_nama" type="text" value="{{ old('tahap_trl_nama') }}" class="system-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Penerangan tahap TRL">
                    @if($errors->tahapTrl->has('tahap_trl_nama'))
                        <p class="mt-1 text-xs text-red-600">{{ $errors->tahapTrl->first('tahap_trl_nama') }}</p>
                    @endif
                </div>
                <div>
                    <label for="tahap_trl_susunan" class="mb-2 block text-sm font-medium text-gray-700">Susunan</label>
                    <input id="tahap_trl_susunan" name="tahap_trl_susunan" type="number" min="0" value="{{ old('tahap_trl_susunan', 0) }}" class="system-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
                    @if($errors->tahapTrl->has('tahap_trl_susunan'))
                        <p class="mt-1 text-xs text-red-600">{{ $errors->tahapTrl->first('tahap_trl_susunan') }}</p>
                    @endif
                </div>
                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input name="tahap_trl_aktif" type="checkbox" value="1" {{ old('tahap_trl_aktif', '1') ? 'checked' : '' }} class="rounded border-gray-300 text-slate-700 focus:ring-slate-500">
                    Aktif
                </label>
                <button type="submit" class="inline-flex items-center rounded-lg bg-slate-700 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Tambah Tahap TRL</button>
            </form>

            <div class="system-table-wrap overflow-x-auto">
                <table class="system-table min-w-full text-sm">
                    <thead class="system-table-head bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left">ID</th>
                            <th class="px-4 py-3 text-left">Kod</th>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left">Susunan</th>
                            <th class="px-4 py-3 text-left">Aktif</th>
                            <th class="px-4 py-3 text-left">Dicipta</th>
                            <th class="px-4 py-3 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="system-table-body divide-y divide-gray-100">
                        @forelse($tahapTrl as $item)
                            <tr>
                                <td class="px-4 py-3">{{ $item->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $item->kod }}</td>
                                <td class="px-4 py-3">{{ $item->nama }}</td>
                                <td class="px-4 py-3">{{ $item->susunan }}</td>
                                <td class="px-4 py-3">{{ $item->aktif ? 'Ya' : 'Tidak' }}</td>
                                <td class="px-4 py-3">{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('admin.system-management.tahap-trl.destroy', $item) }}" method="POST" onsubmit="return confirm('Padam tahap TRL ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="system-danger-btn rounded bg-red-100 px-3 py-1.5 text-xs text-red-700 hover:bg-red-200">Padam</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500">Tiada rekod tahap TRL.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="kategori-cadangan" class="system-card rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="system-card-head border-b border-gray-100 px-6 py-5">
            <h2 class="text-lg font-semibold text-gray-900">Kategori Cadangan</h2>
            <p class="mt-1 text-sm text-gray-500">Urus senarai kategori cadangan yang dipaparkan dalam permohonan.</p>
        </div>
        <div class="grid gap-6 px-6 py-6 xl:grid-cols-[22rem_minmax(0,1fr)]">
            <form action="{{ route('admin.system-management.kategori-cadangan.store') }}" method="POST" class="system-form space-y-4 rounded-xl border border-gray-200 bg-gray-50 p-4">
                @csrf
                <div>
                    <label for="kategori_cadangan_nama" class="mb-2 block text-sm font-medium text-gray-700">Nama</label>
                    <input id="kategori_cadangan_nama" name="kategori_cadangan_nama" type="text" value="{{ old('kategori_cadangan_nama') }}" class="system-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Nama kategori cadangan">
                    @if($errors->kategoriCadangan->has('kategori_cadangan_nama'))
                        <p class="mt-1 text-xs text-red-600">{{ $errors->kategoriCadangan->first('kategori_cadangan_nama') }}</p>
                    @endif
                </div>
                <div>
                    <label for="kategori_cadangan_susunan" class="mb-2 block text-sm font-medium text-gray-700">Susunan</label>
                    <input id="kategori_cadangan_susunan" name="kategori_cadangan_susunan" type="number" min="0" value="{{ old('kategori_cadangan_susunan', 0) }}" class="system-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
                    @if($errors->kategoriCadangan->has('kategori_cadangan_susunan'))
                        <p class="mt-1 text-xs text-red-600">{{ $errors->kategoriCadangan->first('kategori_cadangan_susunan') }}</p>
                    @endif
                </div>
                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input name="kategori_cadangan_aktif" type="checkbox" value="1" {{ old('kategori_cadangan_aktif', '1') ? 'checked' : '' }} class="rounded border-gray-300 text-slate-700 focus:ring-slate-500">
                    Aktif
                </label>
                <button type="submit" class="inline-flex items-center rounded-lg bg-slate-700 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Tambah Kategori</button>
            </form>

            <div class="system-table-wrap overflow-x-auto">
                <table class="system-table min-w-full text-sm">
                    <thead class="system-table-head bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left">ID</th>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left">Susunan</th>
                            <th class="px-4 py-3 text-left">Aktif</th>
                            <th class="px-4 py-3 text-left">Dicipta</th>
                            <th class="px-4 py-3 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="system-table-body divide-y divide-gray-100">
                        @forelse($kategoriCadangan as $item)
                            <tr>
                                <td class="px-4 py-3">{{ $item->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $item->nama }}</td>
                                <td class="px-4 py-3">{{ $item->susunan }}</td>
                                <td class="px-4 py-3">{{ $item->aktif ? 'Ya' : 'Tidak' }}</td>
                                <td class="px-4 py-3">{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('admin.system-management.kategori-cadangan.destroy', $item) }}" method="POST" onsubmit="return confirm('Padam kategori cadangan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="system-danger-btn rounded bg-red-100 px-3 py-1.5 text-xs text-red-700 hover:bg-red-200">Padam</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Tiada kategori cadangan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="kategori-syarikat" class="system-card rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="system-card-head border-b border-gray-100 px-6 py-5">
            <h2 class="text-lg font-semibold text-gray-900">Kategori Syarikat</h2>
            <p class="mt-1 text-sm text-gray-500">Urus kategori syarikat yang digunakan dalam borang permohonan.</p>
        </div>
        <div class="grid gap-6 px-6 py-6 xl:grid-cols-[22rem_minmax(0,1fr)]">
            <form action="{{ route('admin.system-management.kategori-syarikat.store') }}" method="POST" class="system-form space-y-4 rounded-xl border border-gray-200 bg-gray-50 p-4">
                @csrf
                <div>
                    <label for="kategori_syarikat_nama" class="mb-2 block text-sm font-medium text-gray-700">Nama</label>
                    <input id="kategori_syarikat_nama" name="kategori_syarikat_nama" type="text" value="{{ old('kategori_syarikat_nama') }}" class="system-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Nama kategori syarikat">
                    @if($errors->kategoriSyarikat->has('kategori_syarikat_nama'))
                        <p class="mt-1 text-xs text-red-600">{{ $errors->kategoriSyarikat->first('kategori_syarikat_nama') }}</p>
                    @endif
                </div>
                <div>
                    <label for="kategori_syarikat_susunan" class="mb-2 block text-sm font-medium text-gray-700">Susunan</label>
                    <input id="kategori_syarikat_susunan" name="kategori_syarikat_susunan" type="number" min="0" value="{{ old('kategori_syarikat_susunan', 0) }}" class="system-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
                    @if($errors->kategoriSyarikat->has('kategori_syarikat_susunan'))
                        <p class="mt-1 text-xs text-red-600">{{ $errors->kategoriSyarikat->first('kategori_syarikat_susunan') }}</p>
                    @endif
                </div>
                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input name="kategori_syarikat_aktif" type="checkbox" value="1" {{ old('kategori_syarikat_aktif', '1') ? 'checked' : '' }} class="rounded border-gray-300 text-slate-700 focus:ring-slate-500">
                    Aktif
                </label>
                <button type="submit" class="inline-flex items-center rounded-lg bg-slate-700 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Tambah Kategori</button>
            </form>

            <div class="system-table-wrap overflow-x-auto">
                <table class="system-table min-w-full text-sm">
                    <thead class="system-table-head bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left">ID</th>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left">Susunan</th>
                            <th class="px-4 py-3 text-left">Aktif</th>
                            <th class="px-4 py-3 text-left">Dicipta</th>
                            <th class="px-4 py-3 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="system-table-body divide-y divide-gray-100">
                        @forelse($kategoriSyarikat as $item)
                            <tr>
                                <td class="px-4 py-3">{{ $item->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $item->nama }}</td>
                                <td class="px-4 py-3">{{ $item->susunan }}</td>
                                <td class="px-4 py-3">{{ $item->aktif ? 'Ya' : 'Tidak' }}</td>
                                <td class="px-4 py-3">{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('admin.system-management.kategori-syarikat.destroy', $item) }}" method="POST" onsubmit="return confirm('Padam kategori syarikat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="system-danger-btn rounded bg-red-100 px-3 py-1.5 text-xs text-red-700 hover:bg-red-200">Padam</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Tiada kategori syarikat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
@endsection
