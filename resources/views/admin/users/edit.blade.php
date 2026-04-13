@extends('layouts.app')

@section('title', 'Kemaskini Akaun - Admin')
@section('page_title', 'Kemaskini Akaun')

@section('content')
<div class="max-w-2xl bg-white rounded-lg shadow p-6">
    <h1 class="text-xl font-bold text-gray-900 mb-1">Kemaskini Akaun</h1>
    <p class="text-sm text-gray-600 mb-6">Kemaskini maklumat akaun pentadbiran.</p>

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

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Penuh</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Peranan</label>
            <select name="role" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                @foreach($roles as $role)
                    <option value="{{ $role }}" {{ old('role', $user->role) === $role ? 'selected' : '' }}>{{ \App\Models\User::roleLabel($role) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Kata Laluan Baru (opsyenal)</label>
            <input type="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg" />
            <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak mahu tukar kata laluan.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Sahkan Kata Laluan Baru</label>
            <input type="password" name="password_confirmation" class="w-full px-4 py-2 border border-gray-300 rounded-lg" />
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800">Simpan Perubahan</button>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">Batal</a>
        </div>
    </form>
</div>
@endsection
