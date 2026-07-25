<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiAkhir extends Model
{
    use HasFactory;

    protected $table = 'nilai_akhir';

    protected $fillable = [
        'siswa_id',
        'nilai_hadir',
        'nilai_tugas',
        'nilai_akhir',
        'predikat',
    ];

    // Relasi: NilaiAkhir milik satu siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}