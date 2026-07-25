<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengumpulanTugas extends Model
{
    use HasFactory;

    protected $table = 'pengumpulan_tugas';

    protected $fillable = [
        'siswa_id',
        'tugas_id',
        'file_path',
        'nilai',
        'status',
        'catatan_guru',
    ];

    // Relasi: PengumpulanTugas milik satu siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Relasi: PengumpulanTugas milik satu tugas
    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }
}