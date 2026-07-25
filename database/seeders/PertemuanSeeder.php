<?php

namespace Database\Seeders;

use App\Models\Pertemuan;
use Illuminate\Database\Seeder;

class PertemuanSeeder extends Seeder
{
    public function run(): void
    {
        // Data pertemuan untuk 16 minggu (dimulai dari Sabtu, 2 Agustus 2026)
        $tanggalMulai = '2026-08-01'; // Sesuaikan dengan tanggal mulai ekskul

        for ($i = 1; $i <= 16; $i++) {
            Pertemuan::create([
                'minggu_ke' => $i,
                'tanggal' => date('Y-m-d', strtotime($tanggalMulai . ' + ' . ($i - 1) . ' weeks')),
                'status' => $i == 1 ? 'aktif' : 'aktif',
                'materi' => 'Materi minggu ke-' . $i,
            ]);
        }
    }
}