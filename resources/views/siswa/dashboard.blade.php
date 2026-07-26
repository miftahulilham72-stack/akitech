@extends('layouts.app')

@section('title', 'Dashboard Siswa - AKITECH')

@section('content')
<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-dark">
            <i class="fas fa-user-graduate text-success me-2"></i>
            Dashboard Siswa
        </h2>
        <p class="text-muted">
            Selamat datang kembali, <span class="fw-semibold text-dark">{{ Auth::guard('siswa')->user()->nama_lengkap }}</span>!
        </p>
    </div>
    <div>
        <span class="badge bg-success-soft text-success px-3 py-2 rounded-pill">
            <i class="fas fa-circle me-1" style="font-size: 8px;"></i> Online
        </span>
    </div>
</div>

<!-- Tombol Absen -->
<div class="row mb-4">
    <div class="col-12">
        <a href="{{ route('absen.index') }}" class="btn btn-success w-100 py-3 rounded-4 shadow-sm hover-scale">
            <i class="fas fa-fingerprint me-3" style="font-size: 24px;"></i>
            <span class="fs-5 fw-bold">Absen Sekarang</span>
        </a>
    </div>
</div>

<!-- Tombol Tugas -->
<div class="row mb-4">
    <div class="col-12">
        <a href="{{ route('siswa.tugas') }}" class="btn btn-primary w-100 py-3 rounded-4 shadow-sm hover-scale">
            <i class="fas fa-tasks me-3" style="font-size: 24px;"></i>
            <span class="fs-5 fw-bold">Lihat Tugas</span>
        </a>
    </div>
</div>

<!-- Statistik -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card card-shadow hover-scale">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-book"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">0</h2>
                    <small class="text-muted">Materi Tersedia</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-shadow hover-scale">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-file-upload"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">0</h2>
                    <small class="text-muted">Belum Dikumpulkan</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-shadow hover-scale">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-trophy"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">-</h2>
                    <small class="text-muted">Nilai Akhir</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Progress Kehadiran & Pengumuman -->
<div class="row g-4">
    <div class="col-md-8">
        <div class="card card-shadow">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="fw-bold">
                    <i class="fas fa-calendar-check text-success me-2"></i>
                    Progress Kehadiran
                </h5>
            </div>
            <div class="card-body text-center py-5">
                <div class="display-1 fw-bold text-muted">0%</div>
                <p class="text-muted">Hadir 0 dari 0 pertemuan</p>
                <div class="progress" style="height: 12px; border-radius: 10px;">
                    <div class="progress-bar bg-success" style="width: 0%; border-radius: 10px;"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-shadow">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="fw-bold">
                    <i class="fas fa-bell text-info me-2"></i>
                    Pengumuman
                </h5>
            </div>
            <div class="card-body text-center py-5">
                <i class="fas fa-inbox text-muted" style="font-size: 40px;"></i>
                <p class="text-muted mt-3">Belum ada pengumuman</p>
            </div>
        </div>
    </div>
</div>
@endsection