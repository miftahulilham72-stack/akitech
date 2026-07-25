<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Pertemuan;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    // TAMPILAN HALAMAN ABSENSI UNTUK SISWA
    public function index()
    {
        $pertemuan = Pertemuan::where('tanggal', Carbon::today())
            ->where('status', 'aktif')
            ->first();

        $sudahAbsen = false;
        if ($pertemuan && Auth::guard('siswa')->check()) {
            $sudahAbsen = Absensi::where('siswa_id', Auth::guard('siswa')->id())
                ->where('pertemuan_id', $pertemuan->id)
                ->exists();
        }

        return view('siswa.absen', compact('pertemuan', 'sudahAbsen'));
    }

    // PROSES ABSENSI SISWA
    public function prosesAbsen(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string',
            'tanda_tangan' => 'required|string',
        ]);

        $siswa = Siswa::where('nisn', $request->nisn)->first();
        if (!$siswa) {
            return response()->json([
                'status' => 'error',
                'pesan' => 'Siswa dengan NISN tersebut tidak ditemukan!'
            ], 404);
        }

        if (Auth::guard('siswa')->id() != $siswa->id) {
            return response()->json([
                'status' => 'error',
                'pesan' => 'Anda tidak memiliki akses untuk absen atas nama siswa lain!'
            ], 403);
        }

        $pertemuan = Pertemuan::where('tanggal', Carbon::today())
            ->where('status', 'aktif')
            ->first();

        if (!$pertemuan) {
            return response()->json([
                'status' => 'error',
                'pesan' => 'Tidak ada sesi absen aktif hari ini!'
            ], 404);
        }

        $sudahAbsen = Absensi::where('siswa_id', $siswa->id)
            ->where('pertemuan_id', $pertemuan->id)
            ->exists();

        if ($sudahAbsen) {
            return response()->json([
                'status' => 'error',
                'pesan' => 'Anda sudah absen hari ini!'
            ], 400);
        }

        // Simpan tanda tangan
        $ttdData = $request->tanda_tangan;
        $ttdData = str_replace('data:image/png;base64,', '', $ttdData);
        $ttdData = str_replace(' ', '+', $ttdData);
        $ttdImage = base64_decode($ttdData);

        $ttdPath = 'ttd/' . $siswa->nisn . '_' . Carbon::now()->format('Ymd_His') . '.png';
        Storage::disk('public')->put($ttdPath, $ttdImage);

        Absensi::create([
            'siswa_id' => $siswa->id,
            'pertemuan_id' => $pertemuan->id,
            'status' => 'hadir',
            'ttd_path' => $ttdPath,
            'waktu_absen' => Carbon::now(),
        ]);

        return response()->json([
            'status' => 'success',
            'pesan' => 'Absensi berhasil!',
            'data' => [
                'nama_siswa' => $siswa->nama_lengkap,
                'waktu' => Carbon::now()->format('H:i:s'),
            ]
        ]);
    }

    // DASHBOARD GURU - CEK STATUS SESI
    public function statusSesi()
    {
        $pertemuan = Pertemuan::where('tanggal', Carbon::today())
            ->where('status', 'aktif')
            ->first();

        if (!$pertemuan) {
            return response()->json([
                'status' => 'inactive',
                'pesan' => 'Tidak ada sesi aktif'
            ]);
        }

        $totalSiswa = Siswa::count();
        $sudahAbsen = Absensi::where('pertemuan_id', $pertemuan->id)->count();
        $belumAbsen = $totalSiswa - $sudahAbsen;

        return response()->json([
            'status' => 'active',
            'pertemuan' => $pertemuan,
            'total_siswa' => $totalSiswa,
            'sudah_absen' => $sudahAbsen,
            'belum_absen' => $belumAbsen,
        ]);
    }

    // GURU - MULAI/MATIKAN SESI ABSEN
    public function toggleSesi(Request $request)
    {
        $request->validate([
            'status' => 'required|in:aktif,selesai'
        ]);

        $pertemuan = Pertemuan::where('tanggal', Carbon::today())->first();

        if (!$pertemuan) {
            return response()->json([
                'status' => 'error',
                'pesan' => 'Tidak ada pertemuan untuk hari ini!'
            ], 404);
        }

        $pertemuan->update(['status' => $request->status]);

        return response()->json([
            'status' => 'success',
            'pesan' => 'Sesi ' . ($request->status == 'aktif' ? 'dibuka' : 'ditutup') . '!',
            'data' => $pertemuan
        ]);
    }

    // GET DAFTAR SISWA YANG SUDAH ABSEN (UNTUK DASHBOARD GURU)
    public function getSiswaAbsen()
    {
        $pertemuan = Pertemuan::where('tanggal', Carbon::today())
            ->where('status', 'aktif')
            ->first();

        if (!$pertemuan) {
            return response()->json([]);
        }

        $siswaAbsen = Absensi::where('pertemuan_id', $pertemuan->id)
            ->pluck('siswa_id')
            ->toArray();

        return response()->json($siswaAbsen);
    }
}