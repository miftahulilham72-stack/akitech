<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AKITECH - Al-Khoeriyah IT Club')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS via CDN (utility classes) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #0D47A1 0%, #1B5E20 50%, #0D47A1 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }
        .btn-google {
            background: #fff;
            color: #333;
            border: 1.5px solid #ddd;
            transition: all 0.3s ease;
        }
        .btn-google:hover {
            background: #f8f9fa;
            border-color: #4285F4;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(66, 133, 244, 0.25);
        }
        .btn-google img {
            width: 20px;
            height: 20px;
        }
        .nav-gradient {
            background: linear-gradient(135deg, #0D47A1, #1B5E20);
        }
        .footer-gradient {
            background: linear-gradient(135deg, #0D47A1, #1B5E20);
        }
        .badge-success-soft {
            background: #d4edda;
            color: #155724;
        }
        .badge-warning-soft {
            background: #fff3cd;
            color: #856404;
        }
        .badge-danger-soft {
            background: #f8d7da;
            color: #721c24;
        }
        .hover-scale {
            transition: transform 0.3s ease;
        }
        .hover-scale:hover {
            transform: scale(1.02);
        }
        .card-shadow {
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            border: none;
            border-radius: 16px;
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-light">

    <!-- ========================================== -->
    <!-- NAVBAR MODERN -->
    <!-- ========================================== -->
    <nav class="navbar navbar-expand-lg nav-gradient shadow-lg sticky-top">
        <div class="container">
            <a class="navbar-brand text-white fw-bold fs-4" href="/">
                <i class="fas fa-laptop-code me-2"></i> AKITECH
                <span class="badge bg-warning text-dark ms-2 fs-6">v1.0</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    @auth('siswa')
                        <li class="nav-item">
                            <span class="nav-link text-white-50">
                                <i class="fas fa-user-graduate me-1"></i> 
                                {{ Auth::guard('siswa')->user()->nama_lengkap }}
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('siswa.logout') }}">
                                <i class="fas fa-sign-out-alt me-1"></i> Keluar
                            </a>
                        </li>
                    @endauth
                    @auth('guru')
                        <li class="nav-item">
                            <span class="nav-link text-white-50">
                                <i class="fas fa-chalkboard-teacher me-1"></i> 
                                {{ Auth::guard('guru')->user()->nama_lengkap }}
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('guru.logout') }}">
                                <i class="fas fa-sign-out-alt me-1"></i> Keluar
                            </a>
                        </li>
                    @endauth
                    @guest
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i> Masuk
                            </a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- ========================================== -->
    <!-- CONTENT -->
    <!-- ========================================== -->
    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>

    <!-- ========================================== -->
    <!-- FOOTER MODERN -->
    <!-- ========================================== -->
    <footer class="footer-gradient text-white py-4 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <h6 class="fw-bold mb-1">
                        <i class="fas fa-laptop-code me-2"></i> AKITECH
                    </h6>
                    <small class="text-white-50">
                        Al-Khoeriyah IT Club Learning Platform
                    </small>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <small class="text-white-50">
                        <i class="fas fa-code me-1"></i> v1.0.0 | 
                        <i class="fas fa-calendar-alt me-1"></i> {{ date('Y') }}
                    </small>
                    <br>
                    <small class="text-white-50">
                        <i class="fas fa-heart text-danger me-1"></i> 
                        Built with <i class="fas fa-coffee ms-1"></i>
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>