<?php

namespace App\Http\Controllers;

use App\Models\GuruPembina;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // TAMPILKAN HALAMAN LOGIN
    public function showLogin()
    {
        return view('auth.login');
    }

    // PROSES LOGIN
    public function prosesLogin(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string|min:4',
        ]);

        $username = $request->username;
        $password = $request->password;
        $remember = $request->has('remember');

        // 2. CEK APAKAH LOGIN SEBAGAI GURU (email)
        $guru = GuruPembina::cariLogin($username);
        if ($guru && Hash::check($password, $guru->password)) {
            Auth::guard('guru')->login($guru, $remember);
            $request->session()->regenerate();
            return redirect()->route('guru.dashboard')
                ->with('success', 'Selamat datang, ' . $guru->nama_lengkap . '!');
        }

        // 3. CEK APAKAH LOGIN SEBAGAI SISWA (NISN atau Email)
        $siswa = Siswa::cariLogin($username);
        if ($siswa && Hash::check($password, $siswa->password)) {
            Auth::guard('siswa')->login($siswa, $remember);
            $request->session()->regenerate();
            return redirect()->route('siswa.dashboard')
                ->with('success', 'Selamat datang, ' . $siswa->nama_lengkap . '!');
        }

        // 4. JIKA TIDAK DITEMUKAN
        return back()->withErrors([
            'username' => 'NISN/Email atau password salah.',
        ])->onlyInput('username');
    }

    // LOGOUT SISWA
    public function logoutSiswa(Request $request)
    {
        Auth::guard('siswa')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Berhasil logout!');
    }

    // LOGOUT GURU
    public function logoutGuru(Request $request)
    {
        Auth::guard('guru')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Berhasil logout!');
    }
}