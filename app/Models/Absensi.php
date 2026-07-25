<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';

    protected $fillable = [
        'siswa_id',
        'pertemuan_id',
        'status',
        'ttd_path',
        'waktu_absen',
    ];

    // Relasi: Absensi milik satu siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Relasi: Absensi milik satu pertemuan
    public function pertemuan()
    {
        return $this->belongsTo(Pertemuan::class);
    }
}