<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Siswa extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'siswa';

    protected $fillable = [
        'nisn',
        'nis',
        'nama_lengkap',
        'kelas',
        'jurusan',
        'email',
        'password',
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // METHOD UNTUK LOGIN (CARI USER BERDASARKAN NISN ATAU EMAIL)
    public static function cariLogin($username)
    {
        return self::where('nisn', $username)
            ->orWhere('email', $username)
            ->first();
    }

    // Relasi: Siswa punya banyak absensi
    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    // Relasi: Siswa punya banyak pengumpulan tugas
    public function pengumpulanTugas()
    {
        return $this->hasMany(PengumpulanTugas::class);
    }

    // Relasi: Siswa punya satu nilai akhir
    public function nilaiAkhir()
    {
        return $this->hasOne(NilaiAkhir::class);
    }

    // Relasi: Siswa bisa di banyak sesi (many-to-many)
    public function sesi()
    {
        return $this->belongsToMany(SesiEkskul::class, 'siswa_sesi');
    }
}