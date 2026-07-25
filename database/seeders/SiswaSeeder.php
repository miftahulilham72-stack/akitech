<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        // Nonaktifkan foreign key check SEMENTARA
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Hapus data lama
        Siswa::truncate();
        
        // Aktifkan kembali foreign key check
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Buat data baru
        Siswa::create([
            'nisn' => '1234567890',
            'nis' => '1001',
            'nama_lengkap' => 'Ahmad Fauzi',
            'kelas' => 'VIII-A',
            'email' => 'ahmad@email.com',
            'password' => Hash::make('siswa123'),
        ]);

        Siswa::create([
            'nisn' => '1234567891',
            'nis' => '1002',
            'nama_lengkap' => 'Siti Rahma',
            'kelas' => 'VIII-B',
            'email' => 'siti@email.com',
            'password' => Hash::make('siswa123'),
        ]);

        Siswa::create([
            'nisn' => '1234567892',
            'nis' => '1003',
            'nama_lengkap' => 'Muhammad Rizki',
            'kelas' => 'IX-A',
            'email' => 'rizki@email.com',
            'password' => Hash::make('siswa123'),
        ]);
    }
}