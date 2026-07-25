<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiswaSesi extends Model
{
    use HasFactory;

    protected $table = 'siswa_sesi';

    protected $fillable = [
        'siswa_id',
        'sesi_id',
    ];

    // Relasi: SiswaSesi milik satu siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Relasi: SiswaSesi milik satu sesi
    public function sesiEkskul()
    {
        return $this->belongsTo(SesiEkskul::class, 'sesi_id');
    }
}