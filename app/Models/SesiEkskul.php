<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SesiEkskul extends Model
{
    use HasFactory;

    protected $table = 'sesi_ekskul';

    protected $fillable = [
        'nama_sesi',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'kuota',
        'is_active',
    ];

    // Relasi: Sesi punya banyak siswa (many-to-many)
    public function siswa()
    {
        return $this->belongsToMany(Siswa::class, 'siswa_sesi');
    }
}