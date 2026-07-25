<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pertemuan extends Model
{
    use HasFactory;

    protected $table = 'pertemuan';

    protected $fillable = [
        'minggu_ke',
        'tanggal',
        'status',
        'materi',
    ];

    // Relasi: Pertemuan punya banyak absensi
    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    // Relasi: Pertemuan punya banyak tugas
    public function tugas()
    {
        return $this->hasMany(Tugas::class);
    }
}