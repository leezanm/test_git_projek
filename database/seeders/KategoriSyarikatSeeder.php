<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSyarikatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = [
            'Bumiputera',
            'GLC',
            'Akademik',
            'Badan Berkanun',
            'Agensi Kerajaan',
            'Lain-lain',
        ];

        foreach ($kategori as $index => $nama) {
            \App\Models\KategoriSyarikat::updateOrCreate(
                ['nama' => $nama],
                [
                    'susunan' => $index + 1,
                    'aktif' => true,
                ]
            );
        }
    }
}
