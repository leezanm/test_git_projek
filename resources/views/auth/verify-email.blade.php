@extends('layouts.auth')

@section('title', 'Sahkan E-mel - SP3-POC PQC')

@php
    $verifiedViaLink = $verifiedViaLink ?? false;
@endphp

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 to-blue-200 px-4">
    <div class="w-full max-w-md">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-block bg-white rounded-lg p-4 mb-4">
                <svg class="w-16 h-16 text-blue-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">SP3-POC PQC</h1>
            <p class="text-blue-800">Sistem Pengurusan dan Pemantauan Program</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-8">
                @if ($verifiedViaLink)
                    <h2 class="text-2xl font-bold text-white">E-mel Berjaya Disahkan</h2>
                    <p class="text-blue-100 text-sm mt-1">Tab asal akan dibawa ke dashboard secara automatik</p>
                @else
                    <h2 class="text-2xl font-bold text-white">Sahkan E-mel Anda</h2>
                    <p class="text-blue-100 text-sm mt-1">Satu langkah lagi sebelum mengakses sistem</p>
                @endif
            </div>

            <div class="p-8">
                @if ($verifiedViaLink)
                    <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                        <p class="text-green-800 text-sm font-medium">
                            E-mel anda telah berjaya disahkan. Anda boleh tutup tab ini jika ia tidak tertutup secara automatik.
                        </p>
                    </div>
                @elseif (session('status') == 'verification-link-sent')
                    <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                        <p class="text-green-800 text-sm font-medium">
                            Pautan pengesahan baharu telah dihantar ke alamat e-mel anda.
                        </p>
                    </div>
                @endif

                @if ($verifiedViaLink)
                    <div class="text-gray-600 text-sm leading-relaxed space-y-3">
                        <p>Jika anda masih melihat tab ini, sistem sedang cuba menutupnya. Dashboard akan dibuka pada tab asal secara automatik.</p>
                        <p class="text-xs text-gray-500">Sesetengah pelayar tidak membenarkan tab yang dibuka dari e-mel ditutup secara automatik.</p>
                    </div>
                @else
                    <div class="mb-6 text-gray-600 text-sm leading-relaxed">
                        <p>Terima kasih kerana mendaftar! Sebelum memulakan, sila sahkan alamat e-mel anda dengan mengklik pautan yang telah kami hantar.</p>
                        <p class="mt-3">Pautan pengesahan adalah sah selama 24 jam. Jika anda tidak menerima e-mel tersebut, kami akan menghantar semula.</p>
                    </div>

                    <div class="flex flex-col gap-3">
                        <form method="POST" action="{{ route('verification.send') }}">
                            @csrf
                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200">
                                Hantar Semula E-mel Pengesahan
                            </button>
                        </form>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-4 rounded-lg transition duration-200">
                                Log Keluar
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra_js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const verifiedViaLink = @json($verifiedViaLink);
        let verificationCompleted = false;

        function notifyAndCloseVerificationTab() {
            try {
                localStorage.setItem('sp3_email_verified_at', String(Date.now()));
            } catch (error) {
                // Ignore storage failures.
            }

            window.setTimeout(function () {
                window.close();
            }, 600);
        }

        async function checkVerificationStatus() {
            if (verificationCompleted) {
                return;
            }

            try {
                const response = await fetch('{{ route('verification.status') }}', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                });

                if (!response.ok) {
                    return;
                }

                const payload = await response.json();

                if (payload.verified && payload.redirect_url) {
                    verificationCompleted = true;
                    window.location.replace(payload.redirect_url);
                }
            } catch (error) {
                // Ignore transient polling failures and retry on the next interval.
            }
        }

        window.addEventListener('storage', function (event) {
            if (event.key === 'sp3_email_verified_at') {
                checkVerificationStatus();
            }
        });

        if (verifiedViaLink) {
            notifyAndCloseVerificationTab();
            return;
        }

        checkVerificationStatus();

        const intervalId = window.setInterval(function () {
            checkVerificationStatus();

            if (verificationCompleted) {
                window.clearInterval(intervalId);
            }
        }, 4000);

        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) {
                checkVerificationStatus();
            }
        });
    });
</script>
@endsection
