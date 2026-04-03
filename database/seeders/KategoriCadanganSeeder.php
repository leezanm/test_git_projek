<?php

namespace Database\Seeders;

use App\Models\KategoriCadangan;
use Illuminate\Database\Seeder;

class KategoriCadanganSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $kategori = [
            'Cloud Services',
            'Postal / ID Management',
            'Smart Metering',
            'Fleet Card',
            'Fully Homomorphic Encryption Solution',
            'IoT',
            'Secure Communication',
            'FinTech',
            'Secure Storage SSD',
            'Data Certificate',
            'HSM / HSE',
            'Others',
        ];

        foreach ($kategori as $index => $nama) {
            KategoriCadangan::updateOrCreate(
                ['nama' => $nama],
                [
                    'susunan' => $index + 1,
                    'aktif' => true,
                ]
            );
        }
    }
}
