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
                <h2 class="mb-0">{{ \App\Models\Siswa::count() }}</h2>
                <small>Terdaftar di AKITECH</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Hadir Hari Ini</h5>
                <h2 class="mb-0" id="hadirHariIni">0</h2>
                <small>Dari total siswa</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Belum Absen</h5>
                <h2 class="mb-0" id="belumAbsen">0</h2>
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

<!-- Grafik Kehadiran & Status Sesi -->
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
                <div id="statusSesi">
                    <span class="badge bg-warning text-dark fs-6">⏳ Memuat status...</span>
                </div>
                <div class="mt-3">
                    <button class="btn btn-success" id="btnMulaiAbsen">
                        <i class="fas fa-play me-1"></i> Mulai Absen
                    </button>
                    <button class="btn btn-danger" id="btnTutupAbsen" style="display:none;">
                        <i class="fas fa-stop me-1"></i> Tutup Absen
                    </button>
                </div>
                <div id="infoSesi" class="mt-2 text-muted small"></div>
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
                <a href="{{ route('import.index') }}" class="btn btn-primary btn-sm float-end">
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
                        <tbody id="daftarSiswa">
                            @php $siswaList = \App\Models\Siswa::all(); @endphp
                            @if($siswaList->count() > 0)
                                @foreach($siswaList as $index => $s)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $s->nisn }}</td>
                                    <td>{{ $s->nama_lengkap }}</td>
                                    <td>{{ $s->kelas }}</td>
                                    <td id="status-{{ $s->id }}">
                                        <span class="badge bg-secondary">Belum absen</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-success" disabled>
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        <i class="fas fa-info-circle me-1"></i> 
                                        Belum ada data siswa. Import data siswa terlebih dahulu!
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

@push('scripts')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // ==========================================
    // CEK STATUS SESI SETIAP 5 DETIK
    // ==========================================
    function cekStatusSesi() {
        $.ajax({
            url: '{{ route("api.status-sesi") }}',
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.status === 'active') {
                    $('#statusSesi').html(`
                        <span class="badge bg-success fs-6">
                            <i class="fas fa-circle me-1"></i> Sesi Aktif
                        </span>
                        <br>
                        <small>Pertemuan ke-${response.pertemuan.minggu_ke}</small>
                    `);
                    $('#btnMulaiAbsen').hide();
                    $('#btnTutupAbsen').show();
                    $('#infoSesi').html(`
                        <small>${response.sudah_absen} dari ${response.total_siswa} siswa sudah absen</small>
                    `);
                    $('#hadirHariIni').text(response.sudah_absen);
                    $('#belumAbsen').text(response.belum_absen);
                    
                    // Update status siswa yang sudah absen
                    updateStatusSiswa();
                    
                } else {
                    $('#statusSesi').html(`
                        <span class="badge bg-secondary fs-6">
                            <i class="fas fa-circle me-1"></i> Tidak Aktif
                        </span>
                    `);
                    $('#btnMulaiAbsen').show();
                    $('#btnTutupAbsen').hide();
                    $('#infoSesi').html(`<small>Belum ada sesi aktif hari ini</small>`);
                }
            },
            error: function(xhr) {
                console.log('Error cekStatusSesi:', xhr);
                $('#statusSesi').html(`
                    <span class="badge bg-danger fs-6">
                        <i class="fas fa-exclamation-circle me-1"></i> Error
                    </span>
                `);
                $('#btnMulaiAbsen').show();
                $('#btnTutupAbsen').hide();
            }
        });
    }

    // ==========================================
    // UPDATE STATUS SISWA YANG SUDAH ABSEN
    // ==========================================
    function updateStatusSiswa() {
        $.ajax({
            url: '{{ route("api.siswa-absen") }}',
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(data) {
                if (data && data.length > 0) {
                    // Reset semua status ke "Belum absen" dulu
                    $('td[id^="status-"]').html(`
                        <span class="badge bg-secondary">Belum absen</span>
                    `);
                    
                    // Tandai yang sudah absen
                    data.forEach(function(siswaId) {
                        $('#status-' + siswaId).html(`
                            <span class="badge bg-success">
                                <i class="fas fa-check-circle me-1"></i> Hadir
                            </span>
                        `);
                    });
                }
            },
            error: function(xhr) {
                console.log('Error updateStatusSiswa:', xhr);
            }
        });
    }

    // ==========================================
    // MULAI ABSEN
    // ==========================================
    $('#btnMulaiAbsen').on('click', function() {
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
                    text: 'Siswa tidak bisa absen lagi untuk hari ini.',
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
    // JALANKAN FUNGSI
    // ==========================================
    cekStatusSesi();
    setInterval(cekStatusSesi, 5000);
});
</script>
@endpush
@endsection