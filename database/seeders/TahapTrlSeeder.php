<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TahapTrlSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tahap = [
            ['kod' => 'TRL 1', 'nama' => 'Prinsip Asas Diperhatikan'],
            ['kod' => 'TRL 2', 'nama' => 'Konsep Teknologi Diformulasikan'],
            ['kod' => 'TRL 3', 'nama' => 'Bukti Konsep Eksperimen'],
            ['kod' => 'TRL 4', 'nama' => 'Teknologi Disahkan di Makmal'],
            ['kod' => 'TRL 5', 'nama' => 'Teknologi Disahkan dalam Persekitaran Berkaitan'],
            ['kod' => 'TRL 6', 'nama' => 'Demonstrasi Teknologi dalam Persekitaran Berkaitan'],
            ['kod' => 'TRL 7', 'nama' => 'Demonstrasi Prototaip Sistem dalam Persekitaran Operasi'],
            ['kod' => 'TRL 8', 'nama' => 'Sistem Lengkap dan Layak'],
            ['kod' => 'TRL 9', 'nama' => 'Sistem Sebenar Terbukti dalam Persekitaran Operasi'],
        ];

        foreach ($tahap as $index => $item) {
            \App\Models\TahapTrl::updateOrCreate(
                ['kod' => $item['kod']],
                [
                    'nama' => $item['nama'],
                    'susunan' => $index + 1,
                    'aktif' => true,
                ]
            );
        }
    }
}
