@extends('layouts.app')

@section('title', 'Import Siswa - AKITECH')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-shadow">
            <div class="card-header bg-white border-0 pt-4">
                <h4 class="fw-bold">
                    <i class="fas fa-file-import text-success me-2"></i>
                    Import Data Siswa
                </h4>
                <p class="text-muted">Upload file Excel (xlsx, xls, csv) dengan data siswa</p>
            </div>
            <div class="card-body">
                <!-- Format Excel -->
                <div class="alert alert-info rounded-4">
                    <h6 class="fw-bold"><i class="fas fa-info-circle me-2"></i> Format File Excel</h6>
                    <table class="table table-sm table-bordered mt-2">
                        <thead class="table-light">
                            <tr>
                                <th>NISN</th>
                                <th>NIS</th>
                                <th>Nama Lengkap</th>
                                <th>Kelas</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1234567890</td>
                                <td>1001</td>
                                <td>Ahmad Fauzi</td>
                                <td>VIII-A</td>
                                <td>ahmad@email.com</td>
                            </tr>
                            <tr>
                                <td>1234567891</td>
                                <td>1002</td>
                                <td>Siti Rahma</td>
                                <td>VIII-B</td>
                                <td>siti@email.com</td>
                            </tr>
                        </tbody>
                    </table>
                    <small class="text-muted">📌 Kolom NISN dan Nama Lengkap wajib diisi</small>
                </div>

                <!-- Form Upload -->
                <form action="{{ route('import.proses') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Pilih File Excel</label>
                        <input type="file" 
                               name="file" 
                               class="form-control form-control-lg rounded-4 @error('file') is-invalid @enderror" 
                               accept=".xlsx,.xls,.csv" 
                               required>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Maksimal 5MB</small>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-3 rounded-4 hover-scale">
                        <i class="fas fa-upload me-2"></i> Import Data Siswa
                    </button>
                </form>

                <hr class="my-4">

                <!-- Daftar Siswa -->
                <h5 class="fw-bold">
                    <i class="fas fa-users text-success me-2"></i>
                    Daftar Siswa Terdaftar
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>NISN</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $siswaList = \App\Models\Siswa::all(); @endphp
                            @if($siswaList->count() > 0)
                                @foreach($siswaList as $index => $s)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $s->nisn }}</td>
                                    <td>{{ $s->nama_lengkap }}</td>
                                    <td>{{ $s->kelas }}</td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">
                                        <i class="fas fa-info-circle me-1"></i> Belum ada data siswa
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection