@extends('layouts.app')

@section('title', 'Cipta Akaun - Admin')
@section('page_title', 'Cipta Akaun')

@section('content')
<div class="max-w-2xl bg-white rounded-lg shadow p-6">
    <h1 class="text-xl font-bold text-gray-900 mb-1">Cipta Akaun Baharu</h1>
    <p class="text-sm text-gray-600 mb-6">Admin boleh cipta akaun untuk sekretariat, ketua PMO, pengarah, panel penilai dan admin.</p>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
            <h3 class="text-red-800 font-semibold mb-2">Semakan diperlukan</h3>
            <ul class="list-disc list-inside text-red-700 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Penuh</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Peranan</label>
            <select name="role" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">-- Pilih Peranan --</option>
                @foreach($roles as $role)
                    <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>{{ \App\Models\User::roleLabel($role) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Kata Laluan</label>
            <input type="password" name="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg" />
            <p class="text-xs text-gray-500 mt-1">Minimum 12 aksara.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Sahkan Kata Laluan</label>
            <input type="password" name="password_confirmation" required class="w-full px-4 py-2 border border-gray-300 rounded-lg" />
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800">Simpan Akaun</button>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">Batal</a>
        </div>
    </form>
</div>
@endsection
