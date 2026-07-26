<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\ImportSiswaController;
use Illuminate\Support\Facades\Route;

// ============================================
// HALAMAN UTAMA (redirect ke login)
// ============================================
Route::get('/', [AuthController::class, 'showLogin'])->name('home');

// ============================================
// AUTHENTICATION (Login/Logout)
// ============================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');

// Logout
Route::get('/guru/logout', [AuthController::class, 'logoutGuru'])->name('guru.logout');
Route::get('/siswa/logout', [AuthController::class, 'logoutSiswa'])->name('siswa.logout');

// ============================================
// GOOGLE LOGIN
// ============================================
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

// ============================================
// DASHBOARD GURU
// ============================================
Route::get('/guru/dashboard', [GuruController::class, 'dashboard'])
    ->middleware('auth:guru')
    ->name('guru.dashboard');

// ============================================
// DASHBOARD SISWA
// ============================================
Route::get('/siswa/dashboard', [SiswaController::class, 'dashboard'])
    ->middleware('auth:siswa')
    ->name('siswa.dashboard');

// ============================================
// ABSENSI
// ============================================
Route::get('/absen', [AbsensiController::class, 'index'])
    ->middleware('auth:siswa')
    ->name('absen.index');

Route::post('/absen/proses', [AbsensiController::class, 'prosesAbsen'])
    ->middleware('auth:siswa')
    ->name('absen.proses');

// API untuk guru
Route::get('/api/status-sesi', [AbsensiController::class, 'statusSesi'])
    ->middleware('auth:guru')
    ->name('api.status-sesi');

Route::post('/api/toggle-sesi', [AbsensiController::class, 'toggleSesi'])
    ->middleware('auth:guru')
    ->name('api.toggle-sesi');

Route::get('/api/siswa-absen', [AbsensiController::class, 'getSiswaAbsen'])
    ->middleware('auth:guru')
    ->name('api.siswa-absen');

// ============================================
// TUGAS - GURU
// ============================================
Route::get('/guru/tugas', [TugasController::class, 'indexGuru'])
    ->middleware('auth:guru')
    ->name('guru.tugas');

Route::post('/guru/tugas/store', [TugasController::class, 'storeTugas'])
    ->middleware('auth:guru')
    ->name('guru.tugas.store');

Route::get('/guru/tugas/{id}', [TugasController::class, 'detailTugas'])
    ->middleware('auth:guru')
    ->name('guru.tugas.detail');

Route::post('/guru/tugas/nilai/{id}', [TugasController::class, 'nilaiTugas'])
    ->middleware('auth:guru')
    ->name('guru.tugas.nilai');

Route::get('/guru/tugas/download/{id}', [TugasController::class, 'downloadFile'])
    ->middleware('auth:guru')
    ->name('guru.tugas.download');

// ============================================
// TUGAS - SISWA
// ============================================
Route::get('/siswa/tugas', [TugasController::class, 'indexSiswa'])
    ->middleware('auth:siswa')
    ->name('siswa.tugas');

Route::post('/siswa/tugas/upload/{id}', [TugasController::class, 'uploadTugas'])
    ->middleware('auth:siswa')
    ->name('siswa.tugas.upload');

Route::get('/siswa/tugas/download/{id}', [TugasController::class, 'downloadTugasSiswa'])
    ->middleware('auth:siswa')
    ->name('siswa.tugas.download');

// ============================================
// IMPORT SISWA
// ============================================
Route::get('/import-siswa', [ImportSiswaController::class, 'index'])
    ->middleware('auth:guru')
    ->name('import.index');

Route::post('/import-siswa', [ImportSiswaController::class, 'import'])
    ->middleware('auth:guru')
    ->name('import.proses');