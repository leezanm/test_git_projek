@extends('layouts.app')

@section('title', 'Pengurusan Sistem - Admin')
@section('page_title', 'Pengurusan Sistem')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pengurusan Sistem</h1>
            <p class="text-sm text-gray-600">Urus jadual rujukan sistem untuk Tahap TRL, Kategori Cadangan, dan Kategori Syarikat.</p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <a href="#tahap-trl" class="rounded-full bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">Tahap TRL</a>
            <a href="#kategori-cadangan" class="rounded-full bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">Kategori Cadangan</a>
            <a href="#kategori-syarikat" class="rounded-full bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">Kategori Syarikat</a>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <section id="tahap-trl" class="rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="text-lg font-semibold text-gray-900">Tahap TRL</h2>
            <p class="mt-1 text-sm text-gray-500">Tambah atau padam rujukan Tahap TRL yang digunakan dalam borang permohonan.</p>
        </div>
        <div class="grid gap-6 px-6 py-6 xl:grid-cols-[22rem_minmax(0,1fr)]">
            <form action="{{ route('admin.system-management.tahap-trl.store') }}" method="POST" class="space-y-4 rounded-xl border border-gray-200 bg-gray-50 p-4">
                @csrf
                <div>
                    <label for="tahap_trl_kod" class="mb-2 block text-sm font-medium text-gray-700">Kod</label>
                    <input id="tahap_trl_kod" name="tahap_trl_kod" type="text" value="{{ old('tahap_trl_kod') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Contoh: TRL 10">
                    @if($errors->tahapTrl->has('tahap_trl_kod'))
                        <p class="mt-1 text-xs text-red-600">{{ $errors->tahapTrl->first('tahap_trl_kod') }}</p>
                    @endif
                </div>
                <div>
                    <label for="tahap_trl_nama" class="mb-2 block text-sm font-medium text-gray-700">Nama</label>
                    <input id="tahap_trl_nama" name="tahap_trl_nama" type="text" value="{{ old('tahap_trl_nama') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Penerangan tahap TRL">
                    @if($errors->tahapTrl->has('tahap_trl_nama'))
                        <p class="mt-1 text-xs text-red-600">{{ $errors->tahapTrl->first('tahap_trl_nama') }}</p>
                    @endif
                </div>
                <div>
                    <label for="tahap_trl_susunan" class="mb-2 block text-sm font-medium text-gray-700">Susunan</label>
                    <input id="tahap_trl_susunan" name="tahap_trl_susunan" type="number" min="0" value="{{ old('tahap_trl_susunan', 0) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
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

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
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
                    <tbody class="divide-y divide-gray-100">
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
                                        <button type="submit" class="rounded bg-red-100 px-3 py-1.5 text-xs text-red-700 hover:bg-red-200">Padam</button>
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

    <section id="kategori-cadangan" class="rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="text-lg font-semibold text-gray-900">Kategori Cadangan</h2>
            <p class="mt-1 text-sm text-gray-500">Urus senarai kategori cadangan yang dipaparkan dalam permohonan.</p>
        </div>
        <div class="grid gap-6 px-6 py-6 xl:grid-cols-[22rem_minmax(0,1fr)]">
            <form action="{{ route('admin.system-management.kategori-cadangan.store') }}" method="POST" class="space-y-4 rounded-xl border border-gray-200 bg-gray-50 p-4">
                @csrf
                <div>
                    <label for="kategori_cadangan_nama" class="mb-2 block text-sm font-medium text-gray-700">Nama</label>
                    <input id="kategori_cadangan_nama" name="kategori_cadangan_nama" type="text" value="{{ old('kategori_cadangan_nama') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Nama kategori cadangan">
                    @if($errors->kategoriCadangan->has('kategori_cadangan_nama'))
                        <p class="mt-1 text-xs text-red-600">{{ $errors->kategoriCadangan->first('kategori_cadangan_nama') }}</p>
                    @endif
                </div>
                <div>
                    <label for="kategori_cadangan_susunan" class="mb-2 block text-sm font-medium text-gray-700">Susunan</label>
                    <input id="kategori_cadangan_susunan" name="kategori_cadangan_susunan" type="number" min="0" value="{{ old('kategori_cadangan_susunan', 0) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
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

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left">ID</th>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left">Susunan</th>
                            <th class="px-4 py-3 text-left">Aktif</th>
                            <th class="px-4 py-3 text-left">Dicipta</th>
                            <th class="px-4 py-3 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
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
                                        <button type="submit" class="rounded bg-red-100 px-3 py-1.5 text-xs text-red-700 hover:bg-red-200">Padam</button>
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

    <section id="kategori-syarikat" class="rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="text-lg font-semibold text-gray-900">Kategori Syarikat</h2>
            <p class="mt-1 text-sm text-gray-500">Urus kategori syarikat yang digunakan dalam borang permohonan.</p>
        </div>
        <div class="grid gap-6 px-6 py-6 xl:grid-cols-[22rem_minmax(0,1fr)]">
            <form action="{{ route('admin.system-management.kategori-syarikat.store') }}" method="POST" class="space-y-4 rounded-xl border border-gray-200 bg-gray-50 p-4">
                @csrf
                <div>
                    <label for="kategori_syarikat_nama" class="mb-2 block text-sm font-medium text-gray-700">Nama</label>
                    <input id="kategori_syarikat_nama" name="kategori_syarikat_nama" type="text" value="{{ old('kategori_syarikat_nama') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Nama kategori syarikat">
                    @if($errors->kategoriSyarikat->has('kategori_syarikat_nama'))
                        <p class="mt-1 text-xs text-red-600">{{ $errors->kategoriSyarikat->first('kategori_syarikat_nama') }}</p>
                    @endif
                </div>
                <div>
                    <label for="kategori_syarikat_susunan" class="mb-2 block text-sm font-medium text-gray-700">Susunan</label>
                    <input id="kategori_syarikat_susunan" name="kategori_syarikat_susunan" type="number" min="0" value="{{ old('kategori_syarikat_susunan', 0) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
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

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left">ID</th>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left">Susunan</th>
                            <th class="px-4 py-3 text-left">Aktif</th>
                            <th class="px-4 py-3 text-left">Dicipta</th>
                            <th class="px-4 py-3 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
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
                                        <button type="submit" class="rounded bg-red-100 px-3 py-1.5 text-xs text-red-700 hover:bg-red-200">Padam</button>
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
