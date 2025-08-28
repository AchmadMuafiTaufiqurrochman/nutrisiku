<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Nutrisiku') }} - @yield('title', 'Deteksi Nutrisi Makanan')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Custom CSS -->
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }

        .feature-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .stats-section {
            background-color: #f8f9fa;
        }

        .rank-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .rank-bronze { background-color: #cd7f32; color: white; }
        .rank-silver { background-color: #c0c0c0; color: black; }
        .rank-gold { background-color: #ffd700; color: black; }
        .rank-platinum { background-color: #e5e4e2; color: black; }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }

        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #5a6fd8, #6a4190);
        }
        
        /* Footer Styles */
        footer {
            background-color: #1a1a1a !important;
        }
        
        footer a.text-light:hover {
            color: #ffffff !important;
            text-decoration: underline !important;
            transition: all 0.3s ease;
        }
        
        footer .social-link {
            transition: color 0.3s ease, transform 0.3s ease;
            padding: 8px;
            border-radius: 50%;
        }
        
        footer .social-link:hover {
            color: #667eea !important;
            transform: scale(1.1);
            background-color: rgba(102, 126, 234, 0.1);
        }
        
        footer .border-light {
            border-color: #444 !important;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-heart-pulse text-primary"></i>
                Nutrisiku
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/blogs') }}">Blog Kesehatan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/leaderboard') }}">Leaderboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/vouchers') }}">Voucher</a>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm ms-2" href="{{ route('register') }}">Daftar</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <span class="rank-badge rank-{{ strtolower(Auth::user()->rank) }}">
                                    {{ Auth::user()->rank }}
                                </span>
                                {{ Auth::user()->name }}
                                <small class="text-muted">({{ Auth::user()->points }} poin)</small>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5 class="text-white"><i class="bi bi-heart-pulse"></i> Nutrisiku</h5>
                    <p class="text-light">Aplikasi deteksi nutrisi makanan dengan AI untuk hidup yang lebih sehat.</p>
                </div>
                <div class="col-md-2">
                    <h6 class="text-white">Fitur</h6>
                    <ul class="list-unstyled text-light">
                        <li><a href="#" class="text-light text-decoration-none">Deteksi Nutrisi</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Blog Kesehatan</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Leaderboard</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Voucher UMKM</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h6 class="text-white">Bantuan</h6>
                    <ul class="list-unstyled text-light">
                        <li><a href="#" class="text-light text-decoration-none">FAQ</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Kontak</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="text-white">Ikuti Kami</h6>
                    <div class="d-flex gap-2">
                        <a href="#" class="text-white social-link"><i class="bi bi-facebook fs-4"></i></a>
                        <a href="#" class="text-white social-link"><i class="bi bi-instagram fs-4"></i></a>
                        <a href="#" class="text-white social-link"><i class="bi bi-twitter fs-4"></i></a>
                        <a href="#" class="text-white social-link"><i class="bi bi-youtube fs-4"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4 border-light">
            <div class="row">
                <div class="col-md-6">
                    <p class="text-light mb-0">&copy; 2025 Nutrisiku. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-light mb-0">Made with <i class="bi bi-heart-fill text-danger"></i> in Indonesia</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
