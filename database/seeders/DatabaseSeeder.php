<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Permohonan;
use App\Models\AhliProjek;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(KategoriCadanganSeeder::class);
        $this->call(KategoriSyarikatSeeder::class);
        $this->call(TahapTrlSeeder::class);

        // Admin User
        User::firstOrCreate(
            ['email' => 'admin@ptpkm.gov.my'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'no_ssm' => null,
                'company_name' => null,
                'role' => 'admin',
            ]
        );

        // =============== PARTICIPANT 1: DRAF STATUS ===============
        $user1 = User::firstOrCreate(
            ['email' => 'ahmad.karim@tech.com.my'],
            [
                'name' => 'Encik Ahmad Karim',
                'password' => Hash::make('password'),
                'no_ssm' => 'SSM001122',
                'pqc_id' => User::generatePqcId('SSM001122'),
                'company_name' => 'TechNext Solutions Sdn Bhd',
                'role' => 'participant',
            ]
        );

        $application1 = Permohonan::create([
            'user_id' => $user1->id,
            'nama_syarikat' => 'TechNext Solutions Sdn Bhd',
            'no_pendaftaran_syarikat' => 'SSM-001122',
            'tahun_penubuhan' => 2015,
            'alamat_syarikat' => '123 Jalan Teknologi, Kuala Lumpur 50000, Malaysia',
            'kategori_syarikat' => 'Bumiputera',
            'bidang_perniagaan' => 'Information Technology & Cybersecurity Solutions',
            'ketua_nama' => 'Encik Ahmad Karim',
            'ketua_nokp' => '851125101234',
            'ketua_jawatan' => 'Chief Executive Officer',
            'ketua_emel' => 'ahmad.karim@tech.com.my',
            'ketua_telefon' => '012-3456789',
            'ketua_hp' => '012-9876543',
            'pengalaman_teknologi_kuantum' => 'Kami memiliki pengalaman 5 tahun dalam bidang keselamatan siber.',
            'projects_data' => json_encode([
                [
                    'tahun' => 2021,
                    'nama' => 'Sistem Enkripsi Data Enterprise',
                    'status' => 'Selesai',
                ],
                [
                    'tahun' => 2022,
                    'nama' => 'Platform Keselamatan Siber Terintegrasi',
                    'status' => 'Aktif',
                ],
            ]),
            'tajuk_cadangan' => 'Post-Quantum Cryptography Implementation for Enterprise Data Protection',
            'tahap_trl' => 'TRL 6',
            'skop_projek' => 'Keselamatan Data',
            'objektif_projek' => 'Melaksanakan solusi kriptografi quantum-resistant untuk melindungi data sensitif enterprise dari ancaman keselamatan siber masa depan.',
            'hasil_dijangka' => 'Sistem keselamatan data yang tahan terhadap komputer kuantum, meningkatkan perlindungan data hingga 99.9%.',
            'kategori_cadangan' => 'Cloud Services',
            'perlukan_geran' => true,
            'jumlah_geran' => 150000.00,
            'sumber_sokongan' => 'Kerjasama dengan universiti terkemuka di Malaysia dan Singapura.',
            'keperluan_khas' => 'Akses ke fasilitas testing keselamatan tingkat tinggi dan konsultan keselamatan siber bersertifikat.',
            'nama_penandatangan' => 'Encik Ahmad Karim',
            'jawatan_penandatangan' => 'CEO',
            'status' => 'Draf',
            'tahun_penglibatan' => 5,
            'bulan_penglibatan' => 3,
        ]);

        AhliProjek::create([
            'permohonan_id' => $application1->id,
            'nama' => 'Dr Fatimah binti Hassan',
            'nokp' => '850215061234',
            'jawatan' => 'Head of Security Research',
            'emel' => 'fatimah.hassan@tech.com.my',
            'hp' => '012-5551234',
        ]);

        AhliProjek::create([
            'permohonan_id' => $application1->id,
            'nama' => 'Tuan Muhammad Aziz',
            'nokp' => '860730091234',
            'jawatan' => 'Lead Cryptographer',
            'emel' => 'aziz.muhd@tech.com.my',
            'hp' => '012-5555678',
        ]);

        // =============== PARTICIPANT 2: SUBMITTED STATUS ===============
        $user2 = User::firstOrCreate(
            ['email' => 'siti.nurhaliza@innovation.com.my'],
            [
                'name' => 'Puan Siti Nurhaliza',
                'password' => Hash::make('password'),
                'no_ssm' => 'SSM003344',
                'pqc_id' => User::generatePqcId('SSM003344'),
                'company_name' => 'Innovation Labs Malaysia Sdn Bhd',
                'role' => 'participant',
            ]
        );

        $application2 = Permohonan::create([
            'user_id' => $user2->id,
            'nama_syarikat' => 'Innovation Labs Malaysia Sdn Bhd',
            'no_pendaftaran_syarikat' => 'SSMM003344',
            'tahun_penubuhan' => 2018,
            'alamat_syarikat' => '456 Jalan Inovasi, Petaling Jaya 46000, Selangor, Malaysia',
            'kategori_syarikat' => 'GLC',
            'bidang_perniagaan' => 'Research & Development - Quantum Computing',
            'ketua_nama' => 'Puan Siti Nurhaliza',
            'ketua_nokp' => '870320051234',
            'ketua_jawatan' => 'Managing Director',
            'ketua_emel' => 'siti.nurhaliza@innovation.com.my',
            'ketua_telefon' => '031-2345678',
            'ketua_hp' => '011-8765432',
            'pengalaman_teknologi_kuantum' => 'Kami memiliki 6 tahun pengalaman dalam research kriptografi dan keselamatan quantum.',
            'projects_data' => json_encode([
                [
                    'tahun' => 2020,
                    'nama' => 'Quantum Key Distribution Protocol Research',
                    'status' => 'Selesai',
                ],
                [
                    'tahun' => 2023,
                    'nama' => 'Hybrid Cryptography Framework Development',
                    'status' => 'Aktif',
                ],
                [
                    'tahun' => 2024,
                    'nama' => 'Post-Quantum Algorithm Optimization',
                    'status' => 'Aktif',
                ],
            ]),
            'tajuk_cadangan' => 'Lattice-Based Cryptography Solutions for Government Infrastructure',
            'tahap_trl' => 'TRL 7',
            'skop_projek' => 'Komunikasi Selamat',
            'objektif_projek' => 'Mengembangkan dan menguji solusi kriptografi berbasis lattice untuk infrastruktur kerajaan yang aman terhadap serangan quantum computing.',
            'hasil_dijangka' => 'Implementasi sistem komunikasi selamat yang tahan quantum dengan dokumentasi penuh dan panduan integrasi.',
            'kategori_cadangan' => 'Secure Communication',
            'perlukan_geran' => true,
            'jumlah_geran' => 250000.00,
            'sumber_sokongan' => 'Kerjasama dengan MIMOS Berhad dan universiti penyelidikan.',
            'keperluan_khas' => 'Laboratorium keselamatan tingkat tinggi, komputer berkonfigurasi khusus untuk pengujian kriptografi.',
            'nama_penandatangan' => 'Puan Siti Nurhaliza',
            'jawatan_penandatangan' => 'Managing Director',
            'status' => 'Dikemukakan',
            'tahun_penglibatan' => 6,
            'bulan_penglibatan' => 2,
        ]);

        AhliProjek::create([
            'permohonan_id' => $application2->id,
            'nama' => 'Prof Dr Hamid Abdullah',
            'nokp' => '660415021234',
            'jawatan' => 'Principal Investigator',
            'emel' => 'hamid.abdullah@innovation.com.my',
            'hp' => '019-1234567',
        ]);

        AhliProjek::create([
            'permohonan_id' => $application2->id,
            'nama' => 'Dr Deepak Kumar',
            'nokp' => '820810031234',
            'jawatan' => 'Research Scientist',
            'emel' => 'deepak.kumar@innovation.com.my',
            'hp' => '019-8765432',
        ]);

        AhliProjek::create([
            'permohonan_id' => $application2->id,
            'nama' => 'Cik Nurul Aina',
            'nokp' => '900505041234',
            'jawatan' => 'Research Engineer',
            'emel' => 'nurul.aina@innovation.com.my',
            'hp' => '019-5555555',
        ]);

        // =============== PARTICIPANT 3: IN PROGRESS STATUS ===============
        $user3 = User::firstOrCreate(
            ['email' => 'ravi.shankar@quantum.com.my'],
            [
                'name' => 'Tuan Ravi Shankar',
                'password' => Hash::make('password'),
                'no_ssm' => 'SSM-005566',
                'pqc_id' => User::generatePqcId('SSM-005566'),
                'company_name' => 'Quantum Secure Technologies Sdn Bhd',
                'role' => 'participant',
            ]
        );

        $application3 = Permohonan::create([
            'user_id' => $user3->id,
            'nama_syarikat' => 'Quantum Secure Technologies Sdn Bhd',
            'no_pendaftaran_syarikat' => 'SSM-005566',
            'tahun_penubuhan' => 2019,
            'alamat_syarikat' => '789 Quantum Park, Cyberjaya 63000, Selangor, Malaysia',
            'kategori_syarikat' => 'Bumiputera',
            'bidang_perniagaan' => 'Quantum Computing & Cryptography Services',
            'ketua_nama' => 'Tuan Ravi Shankar',
            'ketua_nokp' => '800725061234',
            'ketua_jawatan' => 'Director of Technology',
            'ketua_emel' => 'ravi.shankar@quantum.com.my',
            'ketua_telefon' => '089-2222222',
            'ketua_hp' => '011-2222222',
            'pengalaman_teknologi_kuantum' => 'Pengalaman 7 tahun dalam quantum cryptography dan keselamatan data enterprise.',
            'projects_data' => json_encode([
                [
                    'tahun' => 2021,
                    'nama' => 'Quantum Random Number Generator Implementation',
                    'status' => 'Selesai',
                ],
                [
                    'tahun' => 2023,
                    'nama' => 'Quantum-Safe VPN Solution',
                    'status' => 'Aktif',
                ],
            ]),
            'tajuk_cadangan' => 'Quantum-Safe Network Security Suite Development',
            'tahap_trl' => 'TRL 5',
            'skop_projek' => 'Kriptografi',
            'objektif_projek' => 'Membangun suite keselamatan jaringan yang tahan quantum untuk melindungi infrastruktur komunikasi modern.',
            'hasil_dijangka' => 'Suite keselamatan jaringan lengkap dengan dokumentasi teknikal dan platform pengujian.',
            'kategori_cadangan' => 'IoT',
            'perlukan_geran' => true,
            'jumlah_geran' => 200000.00,
            'sumber_sokongan' => 'Investasi internal dan kerjasama dengan institusi penelitian.',
            'keperluan_khas' => 'Akses ke fasilitas cloud computing dan server testing berkecepatan tinggi.',
            'nama_penandatangan' => 'Tuan Ravi Shankar',
            'jawatan_penandatangan' => 'Director',
            'status' => 'Semakan',
            'tahun_penglibatan' => 7,
            'bulan_penglibatan' => 1,
        ]);

        AhliProjek::create([
            'permohonan_id' => $application3->id,
            'nama' => 'Dr Priya Patel',
            'nokp' => '850612071234',
            'jawatan' => 'Quantum Security Lead',
            'emel' => 'priya.patel@quantum.com.my',
            'hp' => '016-1111111',
        ]);

        AhliProjek::create([
            'permohonan_id' => $application3->id,
            'nama' => 'Tuan Lim Joon Hao',
            'nokp' => '880930081234',
            'jawatan' => 'Network Engineer',
            'emel' => 'joon.hao@quantum.com.my',
            'hp' => '016-3333333',
        ]);

        echo "\n✅ Dummy data created successfully!\n";
        echo "📊 Created:\n";
        echo "  - 1 Admin user (admin@ptpkm.gov.my / password)\n";
        echo "  - 3 Participant users with different application statuses:\n";
        echo "    1. Ahmad Karim (Draf) - ahmad.karim@tech.com.my / password\n";
        echo "    2. Siti Nurhaliza (Telah Dihantar) - siti.nurhaliza@innovation.com.my / password\n";
        echo "    3. Ravi Shankar (Sedang Diproses) - ravi.shankar@quantum.com.my / password\n";
        echo "  - 3 Applications with different statuses\n";
        echo "  - 8 Team members (AhliProjek records)\n\n";
    }
}
