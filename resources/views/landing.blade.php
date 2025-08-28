@extends('layouts.landing')

@section('title', 'Deteksi Nutrisi Makanan dengan AI')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">
                    Ketahui Nutrisi Makananmu dengan <span class="text-warning">AI</span>
                </h1>
                <p class="lead mb-4">
                    Upload foto makanan dan dapatkan informasi nutrisi lengkap secara instan.
                    Raih poin, naik rank, dan dapatkan voucher menarik dari UMKM!
                </p>
                <div class="d-flex gap-3 mb-4">
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-4">
                            <i class="bi bi-camera"></i> Mulai Deteksi
                        </a>
                        <a href="#features" class="btn btn-outline-light btn-lg px-4">
                            Pelajari Lebih
                        </a>
                    @else
                        <a href="{{ url('/dashboard') }}" class="btn btn-warning btn-lg px-4">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                        <a href="{{ url('/detection') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-camera"></i> Deteksi Makanan
                        </a>
                    @endguest
                </div>

                <!-- Quick Stats -->
                <div class="row text-center">
                    <div class="col-4">
                        <h3 class="fw-bold">{{ number_format($totalUsers) }}</h3>
                        <small>Pengguna Aktif</small>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold">{{ number_format($totalDetections) }}</h3>
                        <small>Makanan Terdeteksi</small>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold">99%</h3>
                        <small>Akurasi AI</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <img src="{{ asset('storage/images/food-detection-hero.svg') }}"
                         alt="Food Detection AI" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Fitur Unggulan Nutrisiku</h2>
            <p class="text-muted">Solusi lengkap untuk gaya hidup sehat dengan teknologi AI</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-camera-fill text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Deteksi AI Instan</h5>
                    <p class="card-text text-muted">
                        Upload foto makanan dan dapatkan informasi nutrisi lengkap dalam hitungan detik
                        menggunakan teknologi Gemini AI.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-trophy-fill text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Sistem Gamifikasi</h5>
                    <p class="card-text text-muted">
                        Kumpulkan poin setiap deteksi, naik rank dari Bronze ke Platinum,
                        dan bersaing di leaderboard global.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-gift-fill text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Voucher UMKM</h5>
                    <p class="card-text text-muted">
                        Dapatkan voucher diskon dari UMKM lokal sesuai rank Anda.
                        Semakin tinggi rank, semakin besar diskonnya!
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-journal-medical text-info" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Blog Kesehatan</h5>
                    <p class="card-text text-muted">
                        Baca artikel terbaru seputar nutrisi, kesehatan, dan tips hidup sehat
                        dari para ahli.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-bar-chart-fill text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Tracking Nutrisi</h5>
                    <p class="card-text text-muted">
                        Pantau asupan nutrisi harian Anda dengan grafik dan analisis mendalam
                        untuk hidup lebih sehat.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-people-fill text-purple" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Komunitas Sehat</h5>
                    <p class="card-text text-muted">
                        Bergabung dengan komunitas pengguna yang peduli kesehatan,
                        berbagi tips dan pengalaman.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Cara Kerja Nutrisiku</h2>
            <p class="text-muted">Hanya 3 langkah mudah untuk mendapatkan informasi nutrisi</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                         style="width: 80px; height: 80px;">
                        <span class="fs-2 fw-bold">1</span>
                    </div>
                </div>
                <h5>Upload Foto</h5>
                <p class="text-muted">Ambil atau upload foto makanan yang ingin Anda ketahui nutrisinya</p>
            </div>

            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                         style="width: 80px; height: 80px;">
                        <span class="fs-2 fw-bold">2</span>
                    </div>
                </div>
                <h5>Analisis AI</h5>
                <p class="text-muted">AI Gemini akan menganalisis foto dan menghitung kandungan nutrisi</p>
            </div>

            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                         style="width: 80px; height: 80px;">
                        <span class="fs-2 fw-bold">3</span>
                    </div>
                </div>
                <h5>Dapatkan Hasil</h5>
                <p class="text-muted">Lihat informasi nutrisi lengkap dan dapatkan poin reward</p>
            </div>
        </div>
    </div>
</section>

<!-- Rank System Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Sistem Ranking & Reward</h2>
            <p class="text-muted">Semakin aktif, semakin banyak keuntungan yang didapat</p>
        </div>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="rank-badge rank-bronze fs-5">Bronze</span>
                        </div>
                        <h5>0+ Poin</h5>
                        <p class="text-muted small">Rank pemula untuk semua pengguna baru</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center h-100 border-primary">
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="rank-badge rank-silver fs-5">Silver</span>
                        </div>
                        <h5>100+ Poin</h5>
                        <p class="text-muted small">Voucher diskon 5% dari UMKM</p>
                        <span class="badge bg-primary">Popular</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="rank-badge rank-gold fs-5">Gold</span>
                        </div>
                        <h5>500+ Poin</h5>
                        <p class="text-muted small">Voucher diskon 10% dari UMKM</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center h-100 border-warning">
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="rank-badge rank-platinum fs-5">Platinum</span>
                        </div>
                        <h5>1000+ Poin</h5>
                        <p class="text-muted small">Voucher diskon 20% dari UMKM</p>
                        <span class="badge bg-warning text-dark">VIP</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Top Users Section -->
@if($topUsers->count() > 0)
<section class="py-5 stats-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Top Pengguna Minggu Ini</h2>
            <p class="text-muted">Para champion yang paling aktif menggunakan Nutrisiku</p>
        </div>

        <div class="row justify-content-center">
            @foreach($topUsers as $index => $user)
            <div class="col-md-4 mb-3">
                <div class="card text-center {{ $index == 0 ? 'border-warning' : '' }}">
                    <div class="card-body">
                        @if($index == 0)
                            <i class="bi bi-trophy-fill text-warning fs-2 mb-2"></i>
                        @elseif($index == 1)
                            <i class="bi bi-award-fill text-secondary fs-2 mb-2"></i>
                        @else
                            <i class="bi bi-star-fill text-primary fs-2 mb-2"></i>
                        @endif

                        <h5>{{ $user->name }}</h5>
                        <span class="rank-badge rank-{{ strtolower($user->rank) }}">{{ $user->rank }}</span>
                        <p class="mt-2 mb-0"><strong>{{ number_format($user->points) }}</strong> poin</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-4">
            <a href="{{ url('/leaderboard') }}" class="btn btn-outline-primary">
                Lihat Leaderboard Lengkap <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Latest Blogs Section -->
@if($latestBlogs->count() > 0)
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Artikel Terbaru</h2>
            <p class="text-muted">Tips kesehatan dan nutrisi dari para ahli</p>
        </div>

        <div class="row g-4">
            @foreach($latestBlogs as $blog)
            <div class="col-md-4">
                <div class="card h-100">
                    <img src="{{ $blog->featured_image ? asset('storage/' . $blog->featured_image) : asset('storage/images/blog-placeholder.svg') }}"
                         class="card-img-top" alt="{{ $blog->title }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title">{{ Str::limit($blog->title, 60) }}</h6>
                        <p class="card-text text-muted small flex-grow-1">
                            {{ Str::limit($blog->excerpt ?? strip_tags($blog->content), 100) }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="text-muted">{{ $blog->author->name }}</small>
                            <small class="text-muted">{{ $blog->published_at->format('d M Y') }}</small>
                        </div>
                        <a href="{{ url('/blogs/' . $blog->slug) }}" class="btn btn-outline-primary btn-sm mt-2">
                            Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-4">
            <a href="{{ url('/blogs') }}" class="btn btn-primary">
                Lihat Semua Artikel <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Siap Memulai Hidup Sehat?</h2>
        <p class="lead mb-4">Bergabunglah dengan ribuan pengguna yang sudah merasakan manfaat Nutrisiku</p>

        @guest
            <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-5">
                <i class="bi bi-person-plus"></i> Daftar Sekarang Gratis
            </a>
        @else
            <a href="{{ url('/dashboard') }}" class="btn btn-warning btn-lg px-5">
                <i class="bi bi-speedometer2"></i> Mulai Deteksi Sekarang
            </a>
        @endguest
    </div>
</section>
@endsection
