@extends('layouts.app')

@section('title', 'Masuk - AKITECH')

@section('content')
<div class="row justify-content-center align-items-center min-vh-75">
    <div class="col-lg-5 col-md-7">
        <div class="glass-card p-4 p-lg-5">
            
            <!-- Logo -->
            <div class="text-center mb-4">
                <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                    <i class="fas fa-laptop-code text-success" style="font-size: 40px;"></i>
                </div>
                <h3 class="fw-bold text-dark">AKITECH</h3>
                <p class="text-muted small">Al-Khoeriyah IT Club Learning Platform</p>
            </div>

            <h5 class="text-center fw-semibold mb-4">
                <i class="fas fa-lock text-success me-2"></i> Masuk ke AKITECH
            </h5>

            <!-- ========================================== -->
            <!-- TOMBOL LOGIN GOOGLE -->
            <!-- ========================================== -->
            <a href="{{ route('google.login') }}" class="btn btn-google w-100 py-3 rounded-4 d-flex align-items-center justify-content-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 48 48">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                    <path fill="#FBBC05" d="M10.53 28.59A14.5 14.5 0 0 1 9.5 24c0-1.59.36-3.14 1.03-4.59l-7.98-6.19A23.97 23.97 0 0 0 0 24c0 3.84.9 7.48 2.55 10.79l7.98-6.2z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                </svg>
                <span class="fw-semibold">Masuk dengan Google</span>
            </a>

            <div class="d-flex align-items-center my-4">
                <hr class="flex-grow-1">
                <span class="px-3 text-muted small">atau</span>
                <hr class="flex-grow-1">
            </div>

            <!-- ========================================== -->
            <!-- FORM LOGIN NISN / EMAIL -->
            <!-- ========================================== -->
            <form action="{{ route('login.proses') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">NISN / Email</label>
                    <input type="text" 
                           name="username" 
                           class="form-control form-control-lg rounded-4 @error('username') is-invalid @enderror" 
                           placeholder="Masukkan NISN atau Email"
                           value="{{ old('username') }}"
                           required>
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" 
                           name="password" 
                           class="form-control form-control-lg rounded-4 @error('password') is-invalid @enderror" 
                           placeholder="Masukkan password"
                           required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>
                    <a href="#" class="text-decoration-none small text-success">Lupa kata sandi?</a>
                </div>

                <button type="submit" class="btn btn-success w-100 py-3 rounded-4 fw-bold hover-scale">
                    <i class="fas fa-sign-in-alt me-2"></i> Masuk
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted small mb-0">
                    Belum punya akun? 
                    <span class="text-success fw-semibold">Hubungi pembina ekskul</span>
                </p>
            </div>
        </div>
        
        <!-- Footer credit -->
        <div class="text-center mt-4">
            <small class="text-muted">
                <i class="fas fa-shield-alt me-1"></i> Sistem aman & terenkripsi
            </small>
        </div>
    </div>
</div>
@endsection