<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengumpulan_tugas', function (Blueprint $table) {
            $table->datetime('notifikasi_guru_at')->nullable();
            $table->datetime('notifikasi_siswa_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pengumpulan_tugas', function (Blueprint $table) {
            $table->dropColumn(['notifikasi_guru_at', 'notifikasi_siswa_at']);
        });
    }
};