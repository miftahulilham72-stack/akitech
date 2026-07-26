<?php

namespace App\Imports;

use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class SiswaImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        // Cek apakah siswa sudah ada berdasarkan NISN
        $siswa = Siswa::where('nisn', $row['nisn'])->first();
        
        if ($siswa) {
            // Update data jika sudah ada
            $siswa->update([
                'nama_lengkap' => $row['nama_lengkap'],
                'kelas' => $row['kelas'] ?? $siswa->kelas,
                'email' => $row['email'] ?? $siswa->email,
            ]);
            return null;
        }

        // Buat baru jika belum ada
        return new Siswa([
            'nisn' => $row['nisn'],
            'nis' => $row['nis'] ?? null,
            'nama_lengkap' => $row['nama_lengkap'],
            'kelas' => $row['kelas'] ?? 'VII-A',
            'email' => $row['email'] ?? null,
            'password' => Hash::make('siswa123'), // Default password
        ]);
    }

    public function rules(): array
    {
        return [
            'nisn' => 'required|string',
            'nama_lengkap' => 'required|string',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nisn.required' => 'Kolom NISN wajib diisi!',
            'nama_lengkap.required' => 'Kolom Nama Lengkap wajib diisi!',
        ];
    }
}