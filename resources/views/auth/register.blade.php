@extends('layouts.auth')

@section('title', 'Pendaftaran - SP3-POC PQC')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 to-blue-200 px-4 py-8">
    <div class="w-full max-w-md">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-block bg-white rounded-lg p-4 mb-4">
                <svg class="w-16 h-16 text-blue-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">SP3-POC PQC</h1>
            <p class="text-blue-100">Daftar Akaun Baru</p>
        </div>

        <!-- Register Card -->
        <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-8">
                <h2 class="text-2xl font-bold text-white">Pendaftaran</h2>
                <p class="text-blue-100 text-sm mt-1">Daftar menggunakan No. SSM, e-mel dan kata laluan</p>
            </div>

            <div class="p-8">
                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                        <h3 class="text-red-800 font-semibold mb-2">Kesilapan</h3>
                        <ul class="list-disc list-inside text-red-700 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" class="space-y-5">
                    @csrf



                    <!-- No. SSM -->
                    <div>
                        <label for="no_ssm" class="block text-sm font-medium text-gray-700 mb-2">No. SSM (Baru)</label>
                        <input
                            type="text"
                            id="no_ssm"
                            name="no_ssm"
                            value="{{ old('no_ssm') }}"
                            required
                            pattern="[a-zA-Z0-9]*"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition"
                            placeholder="e.g., 123456ABB1234"
                        >
                        <p class="text-xs text-gray-500 mt-1">No SSM digunakan untuk penjanaan ID PQC. Satu syarikat hanya boleh mendaftar sekali sahaja.</p>
                    </div>

                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-3 text-sm text-blue-800">
                        ID PQC akan dijana secara automatik selepas pendaftaran berjaya. Gunakan ID PQC tersebut untuk log masuk sebagai peserta.
                    </div>

                    <!-- Nama Syarikat -->
                    <div>
                        <label for="company_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Syarikat</label>
                        <input
                            type="text"
                            id="company_name"
                            name="company_name"
                            value="{{ old('company_name') }}"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition"
                            placeholder="PT. Teknologi Inovatif Sdn Bhd"
                        >
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat E-mel</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition"
                            placeholder="nama@example.com"
                        >
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Kata Laluan</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition"
                            placeholder="Masukkan kata laluan (min. 8 aksara)"
                        >
                        <p class="text-xs text-gray-500 mt-1">Minimal 8 aksara</p>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Sahkan Kata Laluan</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition"
                            placeholder="Ketik semula kata laluan"
                        >
                    </div>

                    <!-- Register Button -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 ease-in-out transform hover:scale-105 flex items-center justify-center text-sm"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                        Daftar Akaun
                    </button>
                </form>

                <!-- Footer -->
                <div class="mt-6 text-center border-t pt-6">
                    <p class="text-gray-600 text-sm">
                        Sudah mempunyai akaun?
                        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                            Daftar masuk
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer Info -->
        <div class="mt-8 text-center text-blue-100 text-xs">
            <p>BAHAGIAN PENGURUSAN PROJEK | PTPKM@CSCDC</p>
            <p class="mt-2">© 2026 Sistem SP3-POC PQC. Semua hak terpelihara.</p>
        </div>
    </div>
</div>
@endsection
