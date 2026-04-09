@extends('layouts.auth')

@section('title', 'Daftar Masuk - SP3-POC PQC')

@section('content')
{{-- <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-600 to-blue-800 px-4"> --}}
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 to-blue-200 px-4">
    <div class="w-full max-w-md">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-block bg-white rounded-lg p-4 mb-4">
                <svg class="w-16 h-16 text-blue-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">SP3-POC PQC</h1>
            <p class="text-blue-800">Sistem Pengurusan dan Pemantauan Program</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-8">
                <h2 class="text-2xl font-bold text-white">Daftar Masuk</h2>
                <p class="text-blue-100 text-sm mt-1">Gunakan akaun anda untuk mengakses sistem</p>
            </div>

            <div class="p-8">
                <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-amber-900">
                    <p class="text-sm font-semibold">Peringatan Format ID Login Peserta</p>
                    <p class="mt-1 text-sm">Masukkan ID dalam format <strong>PQC + No SSM</strong> (contoh: <strong>PQC5555555A</strong>).</p>
                    <p class="mt-1 text-xs">No SSM sahaja tanpa awalan PQC tidak boleh digunakan untuk log masuk.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                        <h3 class="text-red-800 font-semibold mb-2 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                            Kesilapan
                        </h3>
                        <ul class="list-disc list-inside text-red-700 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- ID PQC -->
                    <div>
                        <label for="pqc_id" class="block text-sm font-medium text-gray-700 mb-2">ID PQC</label>
                        <input
                            type="text"
                            id="pqc_id"
                            name="pqc_id"
                            value="{{ old('pqc_id') }}"
                            required
                            autofocus
                            pattern="[Pp][Qq][Cc][a-zA-Z0-9]+"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition"
                            placeholder="Contoh: PQC5555555A"
                        >
                        <p class="text-xs text-gray-500 mt-1">Format wajib: PQC + No SSM (contoh: PQC5555555A).</p>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Kata Laluan</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition"
                            placeholder="Masukkan kata laluan anda"
                        >
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            class="w-4 h-4 text-blue-600 rounded focus:ring-2 focus:ring-blue-600"
                        >
                        <label for="remember" class="ml-2 text-sm text-gray-600">
                            Ingat saya
                        </label>
                    </div>

                    <!-- Login Button -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 ease-in-out transform hover:scale-105 flex items-center justify-center"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v2a2 2 0 01-2 2H7a2 2 0 01-2-2v-2m14-4V7a2 2 0 00-2-2H7a2 2 0 00-2 2v5m14 0a2 2 0 01-2 2H7a2 2 0 01-2-2m14 0V5a2 2 0 00-2-2H7a2 2 0 00-2 2v10"></path>
                        </svg>
                        Daftar Masuk
                    </button>
                </form>

                <!-- Footer -->
                <div class="mt-6 text-center border-t pt-6">
                    <p class="text-gray-600 text-sm mb-4">
                        Belum mempunyai akaun?
                        <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                            Daftar di sini
                        </a>
                    </p>
                    <p class="text-gray-600 text-sm">
                        <a href="{{ route('login.selection') }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                            ← Kembali ke pilihan daftar masuk
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer Info -->
        <div class="mt-8 text-center text-gray-800 text-xs">
            <p>BAHAGIAN PENGURUSAN PROJEK | PTPKM@CSCDC</p>
            <p class="mt-2">© 2026 Sistem SP3-POC PQC. Semua hak terpelihara.</p>
        </div>
    </div>
</div>
@endsection
