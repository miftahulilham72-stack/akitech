@extends('layouts.app')

@section('title', 'Dashboard Siswa - AKITECH')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>
            <i class="fas fa-user-graduate text-success me-2"></i>
            Dashboard Siswa
        </h2>
        <p class="text-muted">Selamat datang, {{ Auth::guard('siswa')->user()->nama_lengkap }}!</p>
        <hr>
    </div>
</div>

<!-- TOMBOL ABSEN -->
<div class="row mb-4">
    <div class="col-12">
        <a href="{{ route('absen.index') }}" class="btn btn-success btn-lg w-100 py-3">
            <i class="fas fa-fingerprint fa-2x me-3"></i> 
            <span class="fs-4">Absen Sekarang</span>
        </a>
    </div>
</div>

<!-- STATISTIK -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">📚 Materi</h5>
                <h2 class="mb-0">0</h2>
                <small>Materi tersedia</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">📝 Tugas</h5>
                <h2 class="mb-0">0</h2>
                <small>Belum dikumpulkan</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">🏆 Nilai Akhir</h5>
                <h2 class="mb-0">-</h2>
                <small>Belum ada nilai</small>
            </div>
        </div>
    </div>
</div>

<!-- PROGRESS KEHADIRAN -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="fas fa-calendar-check me-2"></i> Progress Kehadiran
            </div>
            <div class="card-body text-center py-5">
                <div class="display-1 text-muted">0%</div>
                <p class="text-muted">Hadir 0 dari 0 pertemuan</p>
                <div class="progress" style="height: 25px;">
                    <div class="progress-bar bg-success" style="width: 0%">0%</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <i class="fas fa-bell me-2"></i> Pengumuman
            </div>
            <div class="card-body">
                <p class="text-muted text-center">Belum ada pengumuman</p>
            </div>
        </div>
    </div>
</div>
@endsection