@extends('layouts.app')

@section('title', 'Pengurusan Akaun - Admin')
@section('page_title', 'Pengurusan Akaun')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Akaun Pentadbiran</h1>
        <p class="text-sm text-gray-600">Urus akaun sekretariat, ketua PMO, pengarah, panel penilai dan admin.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800 text-sm font-medium">Cipta Akaun</a>
</div>

@if (session('success'))
    <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 p-3 rounded-lg text-sm">
        {{ session('success') }}
    </div>
@endif

@if($errors->has('user'))
    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 p-3 rounded-lg text-sm">{{ $errors->first('user') }}</div>
@endif

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-700">
            <tr>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Email</th>
                <th class="px-4 py-3 text-left">Peranan</th>
                <th class="px-4 py-3 text-left">Dicipta</th>
                <th class="px-4 py-3 text-right">Tindakan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($users as $user)
                <tr>
                    <td class="px-4 py-3">{{ $user->name }}</td>
                    <td class="px-4 py-3">{{ $user->email }}</td>
                    <td class="px-4 py-3">{{ $user->role_label }}</td>
                    <td class="px-4 py-3">{{ $user->created_at?->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="px-3 py-1.5 text-xs bg-slate-100 text-slate-700 rounded hover:bg-slate-200">Edit</a>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Padam akaun ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 text-xs bg-red-100 text-red-700 rounded hover:bg-red-200">Padam</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-gray-500">Tiada akaun pentadbiran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $users->links() }}</div>
@endsection
