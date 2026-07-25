<?php

namespace Database\Seeders;

use App\Models\GuruPembina;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GuruPembinaSeeder extends Seeder
{
    public function run(): void
    {
        GuruPembina::create([
            'nama_lengkap' => 'Miftahul Ilham',
            'email' => 'miftahulilham72@gmail.com',
            'password' => Hash::make('password123'), // Ganti nanti
            'foto' => null,
        ]);
    }
}