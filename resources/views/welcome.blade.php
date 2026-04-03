<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SP3-POC PQC - Sistem Pengurusan dan Pemantauan Program</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        .gradient-text {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
        }

        .float-animation {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
        }
    </style>
</head>
<body class="bg-white text-gray-900">
    <!-- Navigation Bar -->
    <nav class="sticky top-0 z-50 bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-800 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-lg">SP</span>
                    </div>
                    <span class="font-bold text-xl text-gray-900">SP3-POC PQC</span>
                </div>

                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login.selection') }}" class="text-blue-600 hover:text-blue-700 font-medium transition">
                            Log Masuk
                        </a>
                        <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition">
                            Pendaftaran
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Carousel Section -->
    <section id="carousel-section" class="relative bg-gradient-to-br from-blue-50 to-blue-100 min-h-[500px] flex items-center overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-12">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="animate-fade-in-up">
                    <!-- Carousel Content -->
                    <div id="carousel" class="space-y-6">
                        <!-- Slide 1 -->
                        <div class="carousel-slide active">
                            <div class="inline-block bg-blue-200 text-blue-800 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                                Slide 1 dari 3
                            </div>
                            <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                                Sistem Pengurusan <br />
                                <span class="gradient-text">Program POC PQC</span>
                            </h1>
                            <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                                Platform bersepadu untuk menguruskan dan memantau permohonan program POC PQC dengan mudah, cepat dan sistematik.
                            </p>
                        </div>

                        <!-- Slide 2 -->
                        <div class="carousel-slide hidden">
                            <div class="inline-block bg-green-200 text-green-800 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                                Slide 2 dari 3
                            </div>
                            <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                                Kemudahan <br />
                                <span class="gradient-text">Pendaftaran & Pemantauan</span>
                            </h1>
                            <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                                Daftar permohonan dengan hanya beberapa klik dan pantau status secara real-time melalui dashboard interaktif kami.
                            </p>
                        </div>

                        <!-- Slide 3 -->
                        <div class="carousel-slide hidden">
                            <div class="inline-block bg-purple-200 text-purple-800 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                                Slide 3 dari 3
                            </div>
                            <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                                Keselamatan & <br />
                                <span class="gradient-text">Kepercayaan Data</span>
                            </h1>
                            <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                                Data anda dilindungi dengan enkripsi tingkat industri dan protokol keselamatan terkini untuk menjamin keselamatan informasi.
                            </p>
                        </div>
                    </div>

                    <!-- Carousel Controls -->
                    <div class="flex gap-4 mt-8">
                        <button id="prev-btn" class="bg-white border-2 border-blue-600 text-blue-600 hover:bg-blue-50 px-6 py-3 rounded-lg font-semibold transition">← Sebelumnya</button>
                        <button id="next-btn" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">Seterusnya →</button>
                    </div>

                    <div class="mt-12 pt-8 border-t border-blue-200">
                        <p class="text-sm text-gray-600 font-medium mb-4">Dipercayai oleh pengguna di:</p>
                        <div class="flex gap-8 text-gray-500 text-sm">
                            <span>Sektor Awam</span>
                            <span>Institusi Pendidikan</span>
                            <span>Organisasi Swasta</span>
                        </div>
                    </div>
                </div>

                <div class="relative hidden md:block">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl opacity-10"></div>
                    <div class="relative bg-blue-600 rounded-2xl p-8 text-white shadow-2xl">
                        <div class="space-y-4">
                            <div class="bg-blue-500 rounded-lg p-4">
                                <div class="text-sm font-medium mb-2">Jumlah Permohonan</div>
                                <div class="text-3xl font-bold">1,234</div>
                            </div>
                            <div class="bg-blue-500 rounded-lg p-4">
                                <div class="text-sm font-medium mb-2">Diluluskan</div>
                                <div class="text-3xl font-bold text-green-300">856</div>
                            </div>
                            <div class="bg-blue-500 rounded-lg p-4">
                                <div class="text-sm font-medium mb-2">Dalam Proses</div>
                                <div class="text-3xl font-bold text-yellow-300">248</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Info Cards Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Maklumat Program POC PQC</h2>
                <p class="text-xl text-gray-600">Pelajari tentang keistimewaan dan faedah program kami</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-8 hover:shadow-xl transition transform hover:scale-105">
                    <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Pendaftaran Termudah</h3>
                    <p class="text-gray-600 mb-4">Proses pendaftaran permohonan yang ringkas dan mudah diikuti. Hanya memerlukan maklumat asas dan dokumen sokongan.</p>
                    <ul class="space-y-2 text-sm text-gray-700">
                        <li>✓ Isnin - Jumaat 9am - 5pm</li>
                        <li>✓ Jawab balas dalam 5 hari kerja</li>
                        <li>✓ Dokumen dijaga dengan selamat</li>
                    </ul>
                </div>

                <!-- Card 2 -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-8 hover:shadow-xl transition transform hover:scale-105">
                    <div class="w-12 h-12 bg-green-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Pemantauan Real-Time</h3>
                    <p class="text-gray-600 mb-4">Pantau status permohonan anda setiap masa melalui dashboard yang interaktif dan mudah difahami.</p>
                    <ul class="space-y-2 text-sm text-gray-700">
                        <li>✓ Notifikasi terkini setiap hari</li>
                        <li>✓ Muat laporan pemantauan</li>
                        <li>✓ Analitik terperinsi</li>
                    </ul>
                </div>

                <!-- Card 3 -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-8 hover:shadow-xl transition transform hover:scale-105">
                    <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Keselamatan Data Tinggi</h3>
                    <p class="text-gray-600 mb-4">Semua data diasingkan dan dikodkan dengan teknologi enkripsi terkini untuk melindungi privasi anda.</p>
                    <ul class="space-y-2 text-sm text-gray-700">
                        <li>✓ Enkripsi SSL 256-bit</li>
                        <li>✓ Backup harian</li>
                        <li>✓ Sertifikasi keamanan</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Details Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">Keuntungan Program POC PQC</h2>
                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white">
                                    <span>1</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Peluang Pendanaan Penuh</h3>
                                <p class="text-gray-600 mt-2">Dapatkan hingga 100% pembiayaan untuk projek inovatif anda dalam sektor teknologi.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white">
                                    <span>2</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Bimbingan Teknikal</h3>
                                <p class="text-gray-600 mt-2">Dapatkan sokongan daripada pakar industri sepanjang tempoh pelaksanaan projek.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white">
                                    <span>3</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Pemasaran Bersama</h3>
                                <p class="text-gray-600 mt-2">Manfaatkan platform pemasaran kami untuk mempromosikan produk inovasi anda.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="space-y-6">
                        <div class="border-l-4 border-blue-600 pl-6">
                            <h3 class="font-bold text-gray-900 mb-2">Tempoh Permohonan</h3>
                            <p class="text-gray-600">Sepanjang tahun (Rolling Basis)</p>
                        </div>
                        <div class="border-l-4 border-green-600 pl-6">
                            <h3 class="font-bold text-gray-900 mb-2">Jumlah Pembiayaan</h3>
                            <p class="text-gray-600">Sehingga RM 500,000 setiap projek</p>
                        </div>
                        <div class="border-l-4 border-purple-600 pl-6">
                            <h3 class="font-bold text-gray-900 mb-2">Tempoh Projek</h3>
                            <p class="text-gray-600">12 hingga 24 bulan</p>
                        </div>
                        <div class="border-l-4 border-orange-600 pl-6">
                            <h3 class="font-bold text-gray-900 mb-2">Kategori Syarikat</h3>
                            <p class="text-gray-600">Startup hingga SME termasuk non-bumiputera</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Login & Register Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Mula Perjalanan Anda</h2>
                <p class="text-xl text-gray-600">Daftar akaun baru atau log masuk ke akaun sedia ada</p>
            </div>

            <div class="grid md:grid-cols-2 gap-12">
                <!-- Register Card -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl shadow-lg p-8">
                    <div class="text-center mb-8">
                        <div class="inline-block bg-blue-600 text-white rounded-full p-4 mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m0 0h6m-6-6h6m0 0h6"></path>
                            </svg>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-2">Daftar Akaun Baru</h3>
                        <p class="text-gray-600">Jika anda baru pertama kali, daftarkan akaun anda sekarang</p>
                    </div>

                    <div class="space-y-4 mb-8">
                        <div class="flex gap-3">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-600 text-white flex-shrink-0">✓</span>
                            <span class="text-gray-700">Proses pendaftaran cepat dan mudah</span>
                        </div>
                        <div class="flex gap-3">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-600 text-white flex-shrink-0">✓</span>
                            <span class="text-gray-700">Hanya memerlukan SSM dan maklumat asas</span>
                        </div>
                        <div class="flex gap-3">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-600 text-white flex-shrink-0">✓</span>
                            <span class="text-gray-700">Dapatkan akses segera ke sistem</span>
                        </div>
                        <div class="flex gap-3">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-600 text-white flex-shrink-0">✓</span>
                            <span class="text-gray-700">Sokongan pelanggan 24/7</span>
                        </div>
                    </div>

                    @guest
                        <a href="{{ route('register') }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-lg font-bold transition text-center transform hover:scale-105">
                            Daftar Sekarang
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-lg font-bold transition text-center">
                            Pergi ke Dashboard
                        </a>
                    @endguest
                </div>

                <!-- Login Card -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl shadow-lg p-8">
                    <div class="text-center mb-8">
                        <div class="inline-block bg-green-600 text-white rounded-full p-4 mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-2">Daftar Masuk</h3>
                        <p class="text-gray-600">Sudah ada akaun? Log masuk untuk mengakses sistem</p>
                    </div>

                    <div class="space-y-4 mb-8">
                        <div class="flex gap-3">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-600 text-white flex-shrink-0">✓</span>
                            <span class="text-gray-700">Akses ke dashboard peribadi anda</span>
                        </div>
                        <div class="flex gap-3">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-600 text-white flex-shrink-0">✓</span>
                            <span class="text-gray-700">Pantau status permohonan secara real-time</span>
                        </div>
                        <div class="flex gap-3">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-600 text-white flex-shrink-0">✓</span>
                            <span class="text-gray-700">Kelola dokumen dan permohonan anda</span>
                        </div>
                        <div class="flex gap-3">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-600 text-white flex-shrink-0">✓</span>
                            <span class="text-gray-700">Komunikasi langsung dengan pentadbir</span>
                        </div>
                    </div>

                    @guest
                        <a href="{{ route('login.selection') }}" class="block w-full bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-lg font-bold transition text-center transform hover:scale-105">
                            Log Masuk Sekarang
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="block w-full bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-lg font-bold transition text-center">
                            Pergi ke Dashboard
                        </a>
                    @endguest
                </div>
            </div>

            <!-- Additional Info -->
            <div class="mt-16 pt-16 border-t border-gray-200">
                <div class="grid md:grid-cols-3 gap-8 text-center">
                    <div>
                        <div class="text-4xl font-bold text-blue-600 mb-2">1000+</div>
                        <p class="text-gray-600">Pengguna Aktif</p>
                    </div>
                    <div>
                        <div class="text-4xl font-bold text-blue-600 mb-2">500+</div>
                        <p class="text-gray-600">Permohonan Diluluskan</p>
                    </div>
                    <div>
                        <div class="text-4xl font-bold text-blue-600 mb-2">99.9%</div>
                        <p class="text-gray-600">Sistem Uptime</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-lg">SP</span>
                        </div>
                        <span class="font-bold text-lg">SP3-POC PQC</span>
                    </div>
                    <p class="text-gray-400">Sistem Pengurusan dan Pemantauan Program</p>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-4">Pautan Pantas</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Laman Utama</a></li>
                        <li><a href="#" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="{{ route('login.selection') }}" class="hover:text-white transition">Daftar Masuk</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Daftar Akaun</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-4">Maklumat</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Panduan Pengguna</a></li>
                        <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                        <li><a href="#" class="hover:text-white transition">Syarat & Syarat</a></li>
                        <li><a href="#" class="hover:text-white transition">Privasi</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-4">Hubungi Kami</h4>
                    <div class="text-gray-400 space-y-2">
                        <p>Email: support@sp3pocpqc.gov.my</p>
                        <p>Telefon: +603-1234-5678</p>
                        <p>Jam Operasi: Isnin - Jumaat, 9am - 5pm</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2024 SP3-POC PQC. Semua hak terpelihara.</p>
                <p class="mt-2 text-sm">Versi 1.0.0 | Dikemaskini: Januari 2026</p>
            </div>
        </div>
    </footer>
</body>
</html>

    <script>
        // Carousel functionality
        let currentSlide = 0;
        const slides = document.querySelectorAll('.carousel-slide');
        const totalSlides = slides.length;

        function showSlide(n) {
            slides.forEach(slide => slide.classList.add('hidden'));
            slides[n].classList.remove('hidden');
        }

        document.getElementById('next-btn').addEventListener('click', () => {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        });

        document.getElementById('prev-btn').addEventListener('click', () => {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            showSlide(currentSlide);
        });

        // Auto-advance carousel every 8 seconds
        setInterval(() => {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }, 8000);
    </script>
