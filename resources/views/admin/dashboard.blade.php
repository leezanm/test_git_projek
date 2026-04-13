@extends('layouts.app')

@section('title', 'Dashboard Admin - SP3-POC PQC')
@section('page_title', 'Dashboard Admin')

@section('content')
<div class="mb-8">
    <div class="bg-gradient-to-r from-slate-700 to-slate-900 rounded-lg shadow-lg p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Panel Pentadbir Sistem</h1>
        <p class="text-slate-200">Program POC PQC Inisiatif Sandbox Pelan Migrasi PQC Kebangsaan</p>
        <p class="text-slate-300 text-sm mt-4">Tarikh: <strong>{{ now()->format('d/m/Y') }}</strong></p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Jumlah Pengguna</p>
        <p class="text-2xl font-bold text-gray-900">{{ array_sum($userCounts->toArray()) }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Admin</p>
        <p class="text-2xl font-bold text-indigo-700">{{ $userCounts['admin'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Sekretariat</p>
        <p class="text-2xl font-bold text-blue-700">{{ $userCounts['sekretariat'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Ketua PMO</p>
        <p class="text-2xl font-bold text-amber-700">{{ $userCounts['ketua_pmo'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Pengarah</p>
        <p class="text-2xl font-bold text-emerald-700">{{ $userCounts['pengarah'] ?? 0 }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Jumlah Permohonan</p>
        <p class="text-2xl font-bold text-gray-900">{{ $permohonanCounts['total'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Draf</p>
        <p class="text-2xl font-bold text-gray-700">{{ $permohonanCounts['draf'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Dalam Semakan</p>
        <p class="text-2xl font-bold text-yellow-700">{{ $permohonanCounts['dalam_semakan'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Lulus</p>
        <p class="text-2xl font-bold text-green-700">{{ $permohonanCounts['lulus'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm text-gray-500">Gagal</p>
        <p class="text-2xl font-bold text-red-700">{{ $permohonanCounts['gagal'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900">Akaun Terbaru</h3>
            <a href="{{ route('admin.users.index') }}" class="text-sm text-slate-700 hover:text-slate-900 font-medium">Urus Akaun</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Peranan</th>
                        <th class="px-4 py-3 text-left">Tarikh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($latestUsers as $user)
                        <tr>
                            <td class="px-4 py-3">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->role_label }}</td>
                            <td class="px-4 py-3">{{ $user->created_at?->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="font-semibold text-gray-900">Permohonan Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">Syarikat</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Tarikh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($latestPermohonan as $item)
                        <tr>
                            <td class="px-4 py-3">{{ $item->nama_syarikat }}</td>
                            <td class="px-4 py-3">{{ $item->status }}</td>
                            <td class="px-4 py-3">{{ $item->created_at?->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
