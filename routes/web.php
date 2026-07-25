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
// DASHBOARD GURU (Butuh login sebagai guru)
// ============================================
Route::get('/guru/dashboard', [GuruController::class, 'dashboard'])
    ->middleware('auth:guru')
    ->name('guru.dashboard');

// ============================================
// DASHBOARD SISWA (Butuh login sebagai siswa)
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

// API untuk guru (cek status sesi)
Route::get('/api/status-sesi', [AbsensiController::class, 'statusSesi'])
    ->middleware('auth:guru')
    ->name('api.status-sesi');

// API untuk guru (toggle sesi)
Route::post('/api/toggle-sesi', [AbsensiController::class, 'toggleSesi'])
    ->middleware('auth:guru')
    ->name('api.toggle-sesi');

// API untuk guru (cek siswa yang sudah absen)
Route::get('/api/siswa-absen', [AbsensiController::class, 'getSiswaAbsen'])
    ->middleware('auth:guru')
    ->name('api.siswa-absen');

// ============================================
// TUGAS
// ============================================
Route::get('/tugas', [TugasController::class, 'index'])
    ->middleware('auth:siswa')
    ->name('tugas.index');

// ============================================
// IMPORT SISWA
// ============================================
Route::get('/import-siswa', [ImportSiswaController::class, 'index'])
    ->middleware('auth:guru')
    ->name('import.index');