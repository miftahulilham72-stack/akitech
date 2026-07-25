@extends('layouts.app')

@section('title', 'Login AKITECH')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center py-3">
                <h4 class="mb-0">
                    <i class="fas fa-laptop-code me-2"></i> AKITECH
                </h4>
                <small>Al-Khoeriyah IT Club Learning Platform</small>
            </div>
            <div class="card-body p-4">
                <h5 class="text-center mb-4">🔐 Masuk ke AKITECH</h5>

                <!-- Tombol Login Google -->
                <a href="#" class="btn btn-outline-danger w-100 mb-3">
                    <i class="fab fa-google me-2"></i> Masuk dengan Google
                </a>

                <hr class="my-3">
                <p class="text-center text-muted small">atau lanjutkan dengan</p>

                <!-- Form Login NISN/Email -->
                <form action="{{ route('login.proses') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label">NISN / Email</label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" 
                               id="username" name="username" placeholder="Masukkan NISN atau Email" required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" placeholder="Masukkan password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-sign-in-alt me-2"></i> Masuk
                    </button>
                </form>

                <div class="text-center mt-3">
                    <a href="#" class="text-muted small">Lupa kata sandi?</a>
                </div>

                <hr>
                <p class="text-center text-muted small mb-0">
                    Belum punya akun? Hubungi pembina ekskul.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection