@extends('layouts.app')

@section('title', 'Manajemen Tugas - AKITECH')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>
            <i class="fas fa-tasks text-success me-2"></i>
            Manajemen Tugas
        </h2>
        <hr>
    </div>
</div>

<!-- Form Tambah Tugas -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="fas fa-plus me-2"></i> Tambah Tugas Baru
            </div>
            <div class="card-body">
                <form action="{{ route('guru.tugas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Judul Tugas</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pertemuan</label>
                        <select name="pertemuan_id" class="form-control" required>
                            <option value="">Pilih Pertemuan</option>
                            @foreach($pertemuan as $p)
                                <option value="{{ $p->id }}">Minggu ke-{{ $p->minggu_ke }} ({{ $p->tanggal }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deadline</label>
                        <input type="datetime-local" name="deadline" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-save me-1"></i> Simpan Tugas
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Daftar Tugas -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <i class="fas fa-list me-2"></i> Daftar Tugas
            </div>
            <div class="card-body">
                @if($tugas->count() > 0)
                    @foreach($tugas as $t)
                        <div class="border-bottom py-2">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>{{ $t->judul }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        🗓️ Deadline: {{ \Carbon\Carbon::parse($t->deadline)->format('d M Y, H:i') }}
                                    </small>
                                    <br>
                                    <span class="badge {{ $t->status == 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $t->status }}
                                    </span>
                                </div>
                                <div>
                                    <a href="{{ route('guru.tugas.detail', $t->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Belum ada tugas.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection