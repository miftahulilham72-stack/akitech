@extends('layouts.app')

@section('title', 'Dashboard Guru - AKITECH')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>
            <i class="fas fa-chalkboard-teacher text-success me-2"></i>
            Dashboard Guru
        </h2>
        <p class="text-muted">Selamat datang, {{ Auth::guard('guru')->user()->nama_lengkap }}!</p>
        <hr>
    </div>
</div>

<!-- Statistik Card -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Siswa</h5>
                <h2 class="mb-0">0</h2>
                <small>Terdaftar di AKITECH</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Hadir Hari Ini</h5>
                <h2 class="mb-0">0</h2>
                <small>Dari total siswa</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Belum Absen</h5>
                <h2 class="mb-0">0</h2>
                <small>Perlu diingatkan</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">Tugas Perlu Dinilai</h5>
                <h2 class="mb-0">0</h2>
                <small>Menunggu penilaian</small>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Kehadiran -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="fas fa-chart-bar me-2"></i> Grafik Kehadiran Per Minggu
            </div>
            <div class="card-body text-center py-5">
                <p class="text-muted">📊 Grafik kehadiran akan tampil di sini</p>
                <small class="text-muted">(Belum ada data absensi)</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <i class="fas fa-clock me-2"></i> Status Sesi
            </div>
            <div class="card-body text-center">
                <span class="badge bg-warning text-dark fs-6">⏳ Belum ada sesi aktif</span>
                <br>
                <button class="btn btn-success mt-3" disabled>
                    <i class="fas fa-play me-1"></i> Mulai Absen
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Siswa -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-users me-2"></i> Daftar Siswa AKITECH
                <a href="#" class="btn btn-primary btn-sm float-end">
                    <i class="fas fa-file-import me-1"></i> Import Siswa
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>NISN</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Status Absen</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    <i class="fas fa-info-circle me-1"></i> 
                                    Belum ada data siswa. Import data siswa terlebih dahulu!
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection