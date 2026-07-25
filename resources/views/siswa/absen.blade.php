@extends('layouts.app')

@section('title', 'Absensi - AKITECH')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center py-3">
                <h4 class="mb-0">
                    <i class="fas fa-fingerprint me-2"></i> Absensi Digital
                </h4>
                <small>Al-Khoeriyah Attendance System</small>
            </div>
            <div class="card-body p-4">
                <!-- Status Sesi -->
                @if(!$pertemuan)
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-clock fa-2x d-block mb-2"></i>
                        <h5>Tidak ada sesi aktif</h5>
                        <p class="mb-0">Silakan tunggu guru membuka sesi absen.</p>
                    </div>
                @elseif($sudahAbsen)
                    <div class="alert alert-success text-center">
                        <i class="fas fa-check-circle fa-3x d-block mb-2 text-success"></i>
                        <h5>✅ Anda sudah absen hari ini!</h5>
                        <p class="mb-0">Terima kasih, {{ Auth::guard('siswa')->user()->nama_lengkap }}!</p>
                        <small class="text-muted">Pertemuan ke-{{ $pertemuan->minggu_ke }}</small>
                    </div>
                @else
                    <!-- Form Absensi -->
                    <div class="text-center mb-4">
                        <h5>Pertemuan ke-{{ $pertemuan->minggu_ke }}</h5>
                        <p class="text-muted">{{ \Carbon\Carbon::parse($pertemuan->tanggal)->format('l, d F Y') }}</p>
                    </div>

                    <form id="formAbsen">
                        @csrf
                        <div class="mb-3">
                            <label for="nisn" class="form-label">Nomor Induk Siswa (NISN)</label>
                            <input type="text" class="form-control form-control-lg" id="nisn" 
                                   value="{{ Auth::guard('siswa')->user()->nisn }}" readonly>
                            <small class="text-muted">NISN akan terisi otomatis</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control form-control-lg" 
                                   value="{{ Auth::guard('siswa')->user()->nama_lengkap }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanda Tangan Digital</label>
                            <p class="text-muted small">Gunakan jari atau mouse untuk menandatangani</p>
                            <canvas id="signature-pad" class="border rounded w-100" 
                                    style="height: 150px; touch-action: none; background: white;"></canvas>
                            <button type="button" id="clear-signature" class="btn btn-outline-danger btn-sm mt-2">
                                <i class="fas fa-undo me-1"></i> Reset Coretan
                            </button>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100" id="btnAbsen">
                            <i class="fas fa-check-circle me-2"></i> KONFIRMASI KEHADIRAN
                        </button>
                    </form>
                @endif

                <div class="text-center mt-3">
                    <a href="{{ route('siswa.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
            <div class="card-footer text-center text-muted small py-2">
                v1.0.0 | Al-Khoeriyah IT Club © {{ date('Y') }}
            </div>
        </div>
    </div>
</div>

@if($pertemuan && !$sudahAbsen)
@push('scripts')
<!-- Signature Pad Library -->
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // 1. Inisialisasi Signature Pad
    const canvas = document.getElementById('signature-pad');
    const signaturePad = new SignaturePad(canvas, {
        backgroundColor: 'rgb(255, 255, 255)',
        penColor: 'rgb(0, 0, 0)',
        minWidth: 1,
        maxWidth: 3,
        dotSize: 2,
    });

    // 2. Tombol Reset
    $('#clear-signature').on('click', function() {
        signaturePad.clear();
    });

    // 3. Submit Form Absen
    $('#formAbsen').on('submit', function(e) {
        e.preventDefault();

        // Cek apakah tanda tangan sudah diisi
        if (signaturePad.isEmpty()) {
            Swal.fire({
                icon: 'warning',
                title: 'Tanda Tangan Kosong!',
                text: 'Silakan tanda tangan terlebih dahulu.',
                confirmButtonColor: '#28a745',
            });
            return;
        }

        // Ambil data tanda tangan
        const signatureData = signaturePad.toDataURL('image/png');

        // Ambil NISN
        const nisn = $('#nisn').val();

        // Tampilkan loading
        $('#btnAbsen').html('<i class="fas fa-spinner fa-spin me-2"></i> Memproses...').prop('disabled', true);

        // Kirim ke server
        $.ajax({
            url: '{{ route("absen.proses") }}',
            method: 'POST',
            data: {
                nisn: nisn,
                tanda_tangan: signatureData,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.status === 'success') {
                    // 🔊 MAINAN SUARA BIP (LANGSUNG PAKAI KODE, TANPA MP3!)
                    playBip();

                    // 🗣️ TEXT-TO-SPEECH
                    speakText('Selamat datang di AKITECH, ' + response.data.nama_siswa + '!');

                    // Tampilkan notifikasi sukses
                    Swal.fire({
                        icon: 'success',
                        title: '✅ Absen Berhasil!',
                        text: 'Selamat datang, ' + response.data.nama_siswa + '!',
                        timer: 3000,
                        showConfirmButton: false,
                        didOpen: () => {
                            // Reset form setelah 3 detik
                            setTimeout(function() {
                                signaturePad.clear();
                                window.location.href = '{{ route("siswa.dashboard") }}';
                            }, 3000);
                        }
                    });
                }
            },
            error: function(xhr) {
                let pesan = 'Terjadi kesalahan!';
                if (xhr.responseJSON && xhr.responseJSON.pesan) {
                    pesan = xhr.responseJSON.pesan;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Absen!',
                    text: pesan,
                    confirmButtonColor: '#dc3545',
                });
                $('#btnAbsen').html('<i class="fas fa-check-circle me-2"></i> KONFIRMASI KEHADIRAN').prop('disabled', false);
            }
        });
    });

    // ==========================================
    // 🔊 FUNGSI SUARA BIP (TANPA FILE MP3!)
    // ==========================================
    function playBip() {
        try {
            // Gunakan Web Audio API untuk menghasilkan suara BIP
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            
            // Buat oscillator (penghasil suara)
            const oscillator = audioCtx.createOscillator();
            const gainNode = audioCtx.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioCtx.destination);
            
            // Set frekuensi 880 Hz (nada A) - suara tegas
            oscillator.frequency.value = 880;
            oscillator.type = 'square'; // 'square' menghasilkan suara tegas seperti BIP
  
            // Volume 30% (cukup keras)
            gainNode.gain.value = 0.3;
            
            // Mulai suara
            oscillator.start();
            
            // Hentikan setelah 0.3 detik
            setTimeout(function() {
                oscillator.stop();
                
                // Tambahan: BIP kedua (lebih pendek) untuk efek tegas
                setTimeout(function() {
                    try {
                        const osc2 = audioCtx.createOscillator();
                        const gain2 = audioCtx.createGain();
                        osc2.connect(gain2);
                        gain2.connect(audioCtx.destination);
                        osc2.frequency.value = 1000;
                        osc2.type = 'square';
                        gain2.gain.value = 0.2;
                        osc2.start();
                        setTimeout(function() {
                            osc2.stop();
                        }, 150);
                    } catch(e) {
                        // Abaikan
                    }
                }, 200);
            }, 300);
            
        } catch(e) {
            console.log('Web Audio API gagal:', e);
            // Fallback: pakai metode lain (vibrasi atau alert)
            fallbackBeep();
        }
    }

    // ==========================================
    // 🔔 FALLBACK BEEP (Jika Web Audio API Gagal)
    // ==========================================
    function fallbackBeep() {
        try {
            // Method 1: Coba pakai AudioContext yang lebih sederhana
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.value = 800;
            osc.type = 'square';
            gain.gain.value = 0.2;
            osc.start();
            setTimeout(function() {
                osc.stop();
            }, 400);
        } catch(e) {
            // Method 2: Vibrasi HP (jika di HP)
            if (navigator.vibrate) {
                navigator.vibrate([100, 50, 100]);
            }
        }
    }

    // ==========================================
    // 🗣️ FUNGSI TEXT-TO-SPEECH
    // ==========================================
    function speakText(text) {
        if ('speechSynthesis' in window) {
            // Hentikan suara sebelumnya agar tidak tumpang tindih
            window.speechSynthesis.cancel();
            
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'id-ID';
            utterance.rate = 0.9;
            utterance.pitch = 1;
            utterance.volume = 1;
            
            // Coba cari suara perempuan Indonesia
            const voices = speechSynthesis.getVoices();
            const femaleVoice = voices.find(voice => 
                voice.lang === 'id-ID' || 
                voice.name.includes('Google UK') || 
                voice.name.includes('Female') ||
                voice.name.includes('Melayu')
            );
            if (femaleVoice) utterance.voice = femaleVoice;
            
            speechSynthesis.speak(utterance);
        } else {
            console.log('Text-to-Speech tidak didukung browser ini.');
        }
    }

    // Preload voices (agar TTS langsung siap)
    if ('speechSynthesis' in window) {
        speechSynthesis.getVoices();
        speechSynthesis.onvoiceschanged = function() {
            speechSynthesis.getVoices();
        };
    }
});
</script>
@endpush
@endif
@endsection