@extends('layouts.app')

@section('title', 'Tugas - AKITECH')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>
            <i class="fas fa-tasks text-success me-2"></i>
            Tugas AKITECH
        </h2>
        <hr>
    </div>
</div>

<!-- Tugas Aktif -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="fas fa-clock me-2"></i> Tugas Aktif
            </div>
            <div class="card-body">
                @if($tugas->count() > 0)
                    @foreach($tugas as $t)
                        <div class="border-bottom py-3">
                            <div class="row">
                                <div class="col-md-7">
                                    <h5>{{ $t->judul }}</h5>
                                    <p class="text-muted small">{{ $t->deskripsi }}</p>
                                    <small class="text-muted">
                                        🗓️ Deadline: {{ \Carbon\Carbon::parse($t->deadline)->format('d M Y, H:i') }}
                                    </small>
                                </div>
                                <div class="col-md-5">
                                    @php
                                        $sudahKumpul = $tugasSelesai->where('tugas_id', $t->id)->first();
                                    @endphp

                                    @if($sudahKumpul)
                                        <span class="badge bg-success">
                                            ✅ Sudah dikumpulkan
                                        </span>
                                        @if($sudahKumpul->nilai !== null)
                                            <br>
                                            <span class="badge bg-info">Nilai: {{ $sudahKumpul->nilai }}</span>
                                        @endif
                                    @else
                                        <form action="{{ route('siswa.tugas.upload', $t->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="input-group">
                                                <input type="file" name="file" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.xls,.xlsx" required>
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-upload me-1"></i> Kirim
                                                </button>
                                            </div>
                                            <small class="text-muted">PDF, Word, Excel (Max 5MB)</small>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Tidak ada tugas aktif.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Tugas -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <i class="fas fa-history me-2"></i> Riwayat Tugas
            </div>
            <div class="card-body">
                @if($tugasSelesai->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Status</th>
                                    <th>Nilai</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tugasSelesai as $ts)
                                    <tr>
                                        <td>{{ $ts->tugas->judul ?? 'Tugas dihapus' }}</td>
                                        <td>
                                            @if($ts->status == 'selesai')
                                                <span class="badge bg-success">Selesai</span>
                                            @else
                                                <span class="badge bg-warning">Proses</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($ts->nilai !== null)
                                                {{ $ts->nilai }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('siswa.tugas.download', $ts->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">Belum ada riwayat tugas.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection