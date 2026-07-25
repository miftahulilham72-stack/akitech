<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class GuruPembina extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'guru_pembina';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // METHOD UNTUK LOGIN (CARI GURU BERDASARKAN EMAIL)
    public static function cariLogin($email)
    {
        return self::where('email', $email)->first();
    }
}