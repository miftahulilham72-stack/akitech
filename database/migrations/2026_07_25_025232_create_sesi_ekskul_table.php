<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi_ekskul', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sesi', 50)->default('Sesi 1');
            $table->enum('hari', ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'])->default('Sabtu');
            $table->time('jam_mulai')->default('08:00:00');
            $table->time('jam_selesai')->default('10:00:00');
            $table->integer('kuota')->default(30);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_ekskul');
    }
};