<?php

namespace App\Http\Controllers;

use App\Models\GuruPembina;
use App\Models\PengumpulanTugas;
use App\Models\Pertemuan;
use App\Models\Tugas;
use App\Notifications\TugasDikirimKeGuru;
use App\Notifications\TugasTerkirimKeSiswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TugasController extends Controller
{
    // ==========================================
    // GURU: TAMPILAN MANAJEMEN TUGAS
    // ==========================================
    public function indexGuru()
    {
        $tugas = Tugas::with('pertemuan')->orderBy('created_at', 'desc')->get();
        $pertemuan = Pertemuan::orderBy('minggu_ke')->get();
        return view('guru.tugas', compact('tugas', 'pertemuan'));
    }

    // ==========================================
    // GURU: TAMBAH TUGAS BARU
    // ==========================================
    public function storeTugas(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:200',
            'deskripsi' => 'required|string',
            'pertemuan_id' => 'required|exists:pertemuan,id',
            'deadline' => 'required|date|after:now',
        ]);

        $tugas = Tugas::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'pertemuan_id' => $request->pertemuan_id,
            'deadline' => $request->deadline,
            'status' => 'aktif',
        ]);

        return redirect()->back()->with('success', '✅ Tugas berhasil ditambahkan!');
    }

    // ==========================================
    // GURU: LIHAT DETAIL TUGAS + PENGUMPULAN
    // ==========================================
    public function detailTugas($id)
    {
        $tugas = Tugas::with(['pertemuan', 'pengumpulanTugas.siswa'])->findOrFail($id);
        return view('guru.detail_tugas', compact('tugas'));
    }

    // ==========================================
    // GURU: NILAI TUGAS
    // ==========================================
    public function nilaiTugas(Request $request, $id)
    {
        $request->validate([
            'nilai' => 'required|numeric|min:0|max:100',
            'catatan_guru' => 'nullable|string',
        ]);

        $pengumpulan = PengumpulanTugas::findOrFail($id);
        $pengumpulan->update([
            'nilai' => $request->nilai,
            'catatan_guru' => $request->catatan_guru,
            'status' => 'selesai',
        ]);

        return redirect()->back()->with('success', '✅ Nilai berhasil diberikan!');
    }

    // ==========================================
    // GURU: DOWNLOAD FILE TUGAS SISWA
    // ==========================================
    public function downloadFile($id)
    {
        $pengumpulan = PengumpulanTugas::findOrFail($id);
        $filePath = storage_path('app/public/' . $pengumpulan->file_path);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File tidak ditemukan!');
        }

        return response()->download($filePath);
    }

    // ==========================================
    // SISWA: TAMPILAN TUGAS
    // ==========================================
    public function indexSiswa()
    {
        $tugas = Tugas::where('status', 'aktif')
            ->where('deadline', '>=', Carbon::now())
            ->orderBy('deadline', 'asc')
            ->get();

        $tugasSelesai = PengumpulanTugas::where('siswa_id', Auth::guard('siswa')->id())->get();

        return view('siswa.tugas', compact('tugas', 'tugasSelesai'));
    }

    // ==========================================
    // SISWA: UPLOAD TUGAS
    // ==========================================
    public function uploadTugas(Request $request, $tugasId)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:5120', // Max 5MB
        ]);

        $siswa = Auth::guard('siswa')->user();
        $tugas = Tugas::findOrFail($tugasId);

        // Cek apakah sudah mengumpulkan
        $sudahKumpul = PengumpulanTugas::where('siswa_id', $siswa->id)
            ->where('tugas_id', $tugasId)
            ->exists();

        if ($sudahKumpul) {
            return back()->with('error', 'Anda sudah mengumpulkan tugas ini!');
        }

        // Cek deadline
        if (Carbon::now() > $tugas->deadline) {
            return back()->with('error', '⏰ Deadline tugas sudah lewat!');
        }

        // Simpan file
        $file = $request->file('file');
        $fileName = $siswa->nisn . '_' . $tugasId . '_' . time() . '.' . $file->getClientOriginalExtension();
        $filePath = 'tugas/' . $fileName;
        Storage::disk('public')->put($filePath, file_get_contents($file));

        // Simpan ke database
        $pengumpulan = PengumpulanTugas::create([
            'siswa_id' => $siswa->id,
            'tugas_id' => $tugasId,
            'file_path' => $filePath,
            'status' => 'dikirim',
            'notifikasi_guru_at' => null,
            'notifikasi_siswa_at' => null,
        ]);

        // 🔔 KIRIM NOTIFIKASI EMAIL KE GURU
        $guru = GuruPembina::first();
        if ($guru && $guru->email) {
            try {
                $guru->notify(new TugasDikirimKeGuru($pengumpulan));
                $pengumpulan->update(['notifikasi_guru_at' => Carbon::now()]);
            } catch (\Exception $e) {
                // Jika email gagal, tetap lanjutkan
                \Log::error('Email gagal dikirim ke guru: ' . $e->getMessage());
            }
        }

        // 🔔 KIRIM NOTIFIKASI EMAIL KE SISWA
        try {
            $siswa->notify(new TugasTerkirimKeSiswa($pengumpulan));
            $pengumpulan->update(['notifikasi_siswa_at' => Carbon::now()]);
        } catch (\Exception $e) {
            \Log::error('Email gagal dikirim ke siswa: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', '✅ Tugas berhasil dikirim! Guru akan segera menilai.');
    }

    // ==========================================
    // SISWA: DOWNLOAD TUGAS YANG SUDAH DINILAI
    // ==========================================
    public function downloadTugasSiswa($id)
    {
        $pengumpulan = PengumpulanTugas::findOrFail($id);

        // Cek apakah punya akses
        if (Auth::guard('siswa')->id() != $pengumpulan->siswa_id) {
            abort(403, 'Anda tidak memiliki akses!');
        }

        $filePath = storage_path('app/public/' . $pengumpulan->file_path);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File tidak ditemukan!');
        }

        return response()->download($filePath);
    }
}