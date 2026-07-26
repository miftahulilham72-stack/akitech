<?php

namespace App\Http\Controllers;

use App\Models\GuruPembina;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // ==========================================
    // TAMPILKAN HALAMAN LOGIN
    // ==========================================
    public function showLogin()
    {
        return view('auth.login');
    }

    // ==========================================
    // PROSES LOGIN (NISN / EMAIL)
    // ==========================================
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string|min:4',
        ]);

        $username = $request->username;
        $password = $request->password;
        $remember = $request->has('remember');

        // CEK LOGIN SEBAGAI GURU
        $guru = GuruPembina::cariLogin($username);
        if ($guru && Hash::check($password, $guru->password)) {
            Auth::guard('guru')->login($guru, $remember);
            $request->session()->regenerate();
            return redirect()->route('guru.dashboard')
                ->with('success', 'Selamat datang, ' . $guru->nama_lengkap . '!');
        }

        // CEK LOGIN SEBAGAI SISWA
        $siswa = Siswa::cariLogin($username);
        if ($siswa && Hash::check($password, $siswa->password)) {
            Auth::guard('siswa')->login($siswa, $remember);
            $request->session()->regenerate();
            return redirect()->route('siswa.dashboard')
                ->with('success', 'Selamat datang, ' . $siswa->nama_lengkap . '!');
        }

        return back()->withErrors([
            'username' => 'NISN/Email atau password salah.',
        ])->onlyInput('username');
    }

    // ==========================================
    // GOOGLE LOGIN - REDIRECT
    // ==========================================
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // ==========================================
    // GOOGLE LOGIN - CALLBACK
    // ==========================================
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Cek apakah email terdaftar sebagai siswa
            $siswa = Siswa::where('email', $googleUser->getEmail())->first();
            
            if ($siswa) {
                Auth::guard('siswa')->login($siswa);
                return redirect()->route('siswa.dashboard')
                    ->with('success', 'Selamat datang, ' . $siswa->nama_lengkap . '!');
            }
            
            // Cek apakah email terdaftar sebagai guru
            $guru = GuruPembina::where('email', $googleUser->getEmail())->first();
            
            if ($guru) {
                Auth::guard('guru')->login($guru);
                return redirect()->route('guru.dashboard')
                    ->with('success', 'Selamat datang, ' . $guru->nama_lengkap . '!');
            }
            
            // Email tidak terdaftar
            return redirect()->route('login')
                ->with('error', 'Email tidak terdaftar di AKITECH. Silakan hubungi pembina.');
            
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Gagal login dengan Google: ' . $e->getMessage());
        }
    }

    // ==========================================
    // LOGOUT SISWA
    // ==========================================
    public function logoutSiswa(Request $request)
    {
        Auth::guard('siswa')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Berhasil logout!');
    }

    // ==========================================
    // LOGOUT GURU
    // ==========================================
    public function logoutGuru(Request $request)
    {
        Auth::guard('guru')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Berhasil logout!');
    }
}