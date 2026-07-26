@extends('layouts.app')

@section('title', 'Dashboard Guru - AKITECH')

@section('content')
<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-dark">
            <i class="fas fa-chalkboard-teacher text-success me-2"></i>
            Dashboard Guru
        </h2>
        <p class="text-muted">
            Selamat datang kembali, <span class="fw-semibold text-dark">{{ Auth::guard('guru')->user()->nama_lengkap }}</span>!
        </p>
    </div>
    <div>
        <span class="badge bg-success-soft text-success px-3 py-2 rounded-pill">
            <i class="fas fa-circle me-1" style="font-size: 8px;"></i> Online
        </span>
    </div>
</div>

<!-- Tombol Aksi Cepat -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="{{ route('guru.tugas') }}" class="btn btn-primary w-100 py-3 rounded-4 shadow-sm hover-scale">
            <i class="fas fa-tasks me-2"></i> Kelola Tugas
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('import.index') }}" class="btn btn-info w-100 py-3 rounded-4 shadow-sm hover-scale text-white">
            <i class="fas fa-file-import me-2"></i> Import Siswa
        </a>
    </div>
    <div class="col-md-4">
        <button class="btn btn-success w-100 py-3 rounded-4 shadow-sm hover-scale" id="btnMulaiAbsenHeader">
            <i class="fas fa-play me-2"></i> Mulai Absen
        </button>
    </div>
</div>

<!-- Statistik Card -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card card-shadow hover-scale">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">{{ \App\Models\Siswa::count() }}</h2>
                    <small class="text-muted">Total Siswa</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-shadow hover-scale">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0" id="hadirHariIni">0</h2>
                    <small class="text-muted">Hadir Hari Ini</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-shadow hover-scale">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0" id="belumAbsen">0</h2>
                    <small class="text-muted">Belum Absen</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-shadow hover-scale">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">0</h2>
                    <small class="text-muted">Tugas Perlu Dinilai</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik & Status -->
<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="card card-shadow">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="fw-bold">
                    <i class="fas fa-chart-bar text-success me-2"></i>
                    Grafik Kehadiran Per Minggu
                </h5>
            </div>
            <div class="card-body text-center py-5">
                <div class="py-4">
                    <i class="fas fa-chart-line text-muted" style="font-size: 60px;"></i>
                    <p class="text-muted mt-3">Grafik kehadiran akan tampil di sini</p>
                    <small class="text-muted">(Belum ada data absensi)</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-shadow">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="fw-bold">
                    <i class="fas fa-clock text-info me-2"></i>
                    Status Sesi
                </h5>
            </div>
            <div class="card-body text-center">
                <div id="statusSesi" class="mb-3">
                    <span class="badge bg-warning text-dark px-4 py-2 rounded-pill fs-6">
                        <i class="fas fa-spinner fa-spin me-2"></i> Memuat...
                    </span>
                </div>
                <div id="infoSesi" class="text-muted small mb-3">
                    <i class="fas fa-info-circle me-1"></i> Menunggu sesi aktif
                </div>
                <div class="d-grid gap-2">
                    <button class="btn btn-success rounded-4 hover-scale" id="btnMulaiAbsen">
                        <i class="fas fa-play me-1"></i> Mulai Absen
                    </button>
                    <button class="btn btn-danger rounded-4 hover-scale" id="btnTutupAbsen" style="display:none;">
                        <i class="fas fa-stop me-1"></i> Tutup Absen
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Siswa -->
<div class="card card-shadow">
    <div class="card-header bg-white border-0 pt-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">
            <i class="fas fa-users text-success me-2"></i>
            Daftar Siswa AKITECH
        </h5>
        <span class="badge bg-primary rounded-pill px-3 py-2">
            {{ \App\Models\Siswa::count() }} Siswa
        </span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Status Absen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="daftarSiswa">
                    @php $siswaList = \App\Models\Siswa::all(); @endphp
                    @if($siswaList->count() > 0)
                        @foreach($siswaList as $index => $s)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="fw-semibold">{{ $s->nisn }}</span></td>
                            <td>{{ $s->nama_lengkap }}</td>
                            <td><span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $s->kelas }}</span></td>
                            <td id="status-{{ $s->id }}">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                    <i class="fas fa-circle me-1" style="font-size: 6px;"></i> Belum absen
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-success rounded-4" disabled>
                                    <i class="fas fa-check"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-info-circle me-2"></i>
                                Belum ada data siswa. Import data siswa terlebih dahulu!
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // ==========================================
    // CEK STATUS SESI
    // ==========================================
    function cekStatusSesi() {
        $.ajax({
            url: '{{ route("api.status-sesi") }}',
            method: 'GET',
            success: function(response) {
                if (response.status === 'active') {
                    $('#statusSesi').html(`
                        <span class="badge bg-success text-white px-4 py-2 rounded-pill fs-6">
                            <i class="fas fa-circle me-2" style="font-size: 10px;"></i> Sesi Aktif
                        </span>
                        <small class="d-block mt-2 text-muted">Pertemuan ke-${response.pertemuan.minggu_ke}</small>
                    `);
                    $('#btnMulaiAbsen').hide();
                    $('#btnTutupAbsen').show();
                    $('#infoSesi').html(`
                        <i class="fas fa-user-check text-success me-1"></i>
                        ${response.sudah_absen} dari ${response.total_siswa} siswa sudah absen
                    `);
                    $('#hadirHariIni').text(response.sudah_absen);
                    $('#belumAbsen').text(response.belum_absen);
                    updateStatusSiswa();
                } else {
                    $('#statusSesi').html(`
                        <span class="badge bg-secondary text-white px-4 py-2 rounded-pill fs-6">
                            <i class="fas fa-circle me-2" style="font-size: 8px;"></i> Tidak Aktif
                        </span>
                    `);
                    $('#btnMulaiAbsen').show();
                    $('#btnTutupAbsen').hide();
                    $('#infoSesi').html(`<i class="fas fa-clock me-1"></i> Belum ada sesi aktif hari ini`);
                }
            },
            error: function() {
                $('#statusSesi').html(`
                    <span class="badge bg-danger text-white px-4 py-2 rounded-pill fs-6">
                        <i class="fas fa-exclamation-circle me-2"></i> Error
                    </span>
                `);
            }
        });
    }

    // ==========================================
    // UPDATE STATUS SISWA
    // ==========================================
    function updateStatusSiswa() {
        $.ajax({
            url: '{{ route("api.siswa-absen") }}',
            method: 'GET',
            success: function(data) {
                if (data && data.length > 0) {
                    $('td[id^="status-"]').html(`
                        <span class="badge bg-secondary bg-opacity-10 text-secondary">
                            <i class="fas fa-circle me-1" style="font-size: 6px;"></i> Belum absen
                        </span>
                    `);
                    data.forEach(function(siswaId) {
                        $('#status-' + siswaId).html(`
                            <span class="badge bg-success bg-opacity-10 text-success">
                                <i class="fas fa-check-circle me-1"></i> Hadir
                            </span>
                        `);
                    });
                }
            }
        });
    }

    // ==========================================
    // MULAI ABSEN
    // ==========================================
    $('#btnMulaiAbsen, #btnMulaiAbsenHeader').on('click', function() {
        const btn = $(this);
        btn.html('<i class="fas fa-spinner fa-spin me-1"></i> Memproses...').prop('disabled', true);

        $.ajax({
            url: '{{ route("api.toggle-sesi") }}',
            method: 'POST',
            data: {
                status: 'aktif',
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: '✅ Sesi Dibuka!',
                    text: 'Siswa sekarang bisa melakukan absen.',
                    timer: 2000,
                    showConfirmButton: false
                });
                cekStatusSesi();
                btn.html('<i class="fas fa-play me-1"></i> Mulai Absen').prop('disabled', false);
            },
            error: function(xhr) {
                let pesan = 'Gagal membuka sesi!';
                if (xhr.responseJSON && xhr.responseJSON.pesan) {
                    pesan = xhr.responseJSON.pesan;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: pesan,
                });
                btn.html('<i class="fas fa-play me-1"></i> Mulai Absen').prop('disabled', false);
            }
        });
    });

    // ==========================================
    // TUTUP ABSEN
    // ==========================================
    $('#btnTutupAbsen').on('click', function() {
        const btn = $(this);
        btn.html('<i class="fas fa-spinner fa-spin me-1"></i> Memproses...').prop('disabled', true);

        $.ajax({
            url: '{{ route("api.toggle-sesi") }}',
            method: 'POST',
            data: {
                status: 'selesai',
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                Swal.fire({
                    icon: 'info',
                    title: '⏹️ Sesi Ditutup!',
                    text: 'Siswa tidak bisa absen lagi.',
                    timer: 2000,
                    showConfirmButton: false
                });
                cekStatusSesi();
                btn.html('<i class="fas fa-stop me-1"></i> Tutup Absen').prop('disabled', false);
            },
            error: function(xhr) {
                let pesan = 'Gagal menutup sesi!';
                if (xhr.responseJSON && xhr.responseJSON.pesan) {
                    pesan = xhr.responseJSON.pesan;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: pesan,
                });
                btn.html('<i class="fas fa-stop me-1"></i> Tutup Absen').prop('disabled', false);
            }
        });
    });

    // ==========================================
    // JALANKAN
    // ==========================================
    cekStatusSesi();
    setInterval(cekStatusSesi, 5000);
});
</script>
@endpush
@endsection