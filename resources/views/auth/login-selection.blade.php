@extends('layouts.auth')

@section('title', 'Pilih Jenis Daftar Masuk - SP3-POC PQC')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 to-blue-200 px-4">
    <div class="w-full max-w-4xl">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-block bg-white rounded-lg p-4 mb-4">
                <svg class="w-16 h-16 text-blue-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">SP3-POC PQC</h1>
            <p class="text-blue-800">Sistem Pengurusan dan Pemantauan Program</p>
        </div>

        <!-- Login Options -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Participant Login -->
            <div class="bg-white rounded-xl shadow-2xl overflow-hidden hover:shadow-3xl transition transform hover:scale-105">
                <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-12 text-center">
                    <svg class="w-16 h-16 text-white mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <h2 class="text-2xl font-bold text-white">Peserta</h2>
                    <p class="text-green-100 text-sm mt-2">Daftar masuk sebagai peserta program</p>
                </div>

                <div class="p-8">
                    <p class="text-gray-600 text-sm mb-6">Gunakan No. SSM anda untuk mengakses portal peserta program PQC.</p>
                    <a href="{{ route('login') }}" class="block w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-3 px-4 rounded-lg transition text-center">
                        Masuk Sebagai Peserta
                    </a>
                </div>
            </div>

            <!-- Staff/Admin Login -->
            <div class="bg-white rounded-xl shadow-2xl overflow-hidden hover:shadow-3xl transition transform hover:scale-105">
                <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-12 text-center">
                    <svg class="w-16 h-16 text-white mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                    <h2 class="text-2xl font-bold text-white">Kakitangan & Pentadbir</h2>
                    <p class="text-purple-100 text-sm mt-2">Daftar masuk sebagai pentadbir atau penyemak</p>
                </div>

                <div class="p-8">
                    <p class="text-gray-600 text-sm mb-6">Gunakan alamat emel anda untuk mengakses portal pentadbiran sistem.</p>
                    <a href="{{ route('login.staff') }}" class="block w-full bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white font-semibold py-3 px-4 rounded-lg transition text-center">
                        Masuk Sebagai Kakitangan
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer Info -->
        <div class="mt-12 text-center text-gray-800 text-xs">
            <p>BAHAGIAN PENGURUSAN PROJEK | PTPKM@CSCDC</p>
            <p class="mt-2">© 2026 Sistem SP3-POC PQC. Semua hak terpelihara.</p>
        </div>
    </div>
</div>
@endsection
