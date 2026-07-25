<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->string('nisn', 20)->unique();
            $table->string('nis', 20)->unique()->nullable();
            $table->string('nama_lengkap', 100);
            $table->string('kelas', 10);
            $table->string('jurusan', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('password')->nullable(); // Untuk login NISN+Password
            $table->string('foto')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};