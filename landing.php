<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir App - Solusi Kasir Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        html { scroll-behavior: smooth; }
        body { overflow-x: hidden; }

        /* NAVBAR */
        .navbar-custom {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            padding: 18px 0;
            transition: all 0.3s;
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: #4f46e5 !important;
            display: flex; align-items: center; gap: 10px;
        }
        .navbar-brand i { font-size: 1.8rem; }
        .nav-link { font-weight: 500; color: #475569 !important; transition: color 0.2s; }
        .nav-link:hover { color: #4f46e5 !important; }

        /* HERO */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 100px 0 60px;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -20%; right: -10%;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 20s ease-in-out infinite;
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%; left: -15%;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 15s ease-in-out infinite reverse;
        }
        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, -30px); }
        }
        .hero-content { position: relative; z-index: 2; color: white; }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 900;
            line-height: 1.15;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }
        .hero p.lead {
            font-size: 1.25rem;
            opacity: 0.95;
            max-width: 550px;
            margin-bottom: 35px;
        }
        .btn-hero {
            padding: 16px 40px;
            font-size: 1.05rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s;
            border: none;
        }
        .btn-hero-primary {
            background: white;
            color: #4f46e5;
        }
        .btn-hero-primary:hover {
            background: #f1f5f9;
            color: #4f46e5;
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        .btn-hero-outline {
            background: transparent;
            color: white;
            border: 2px solid rgba(255,255,255,0.5);
        }
        .btn-hero-outline:hover {
            background: white;
            color: #4f46e5;
            border-color: white;
        }
        .hero-visual {
            position: relative;
            z-index: 2;
        }
        .hero-icon {
            font-size: 18rem;
            opacity: 0.9;
            animation: bounce 4s ease-in-out infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* STATS BAR */
        .stats-bar {
            background: white;
            margin-top: -50px;
            position: relative;
            z-index: 10;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        }
        .stats-item { text-align: center; }
        .stats-item .num {
            font-size: 2.5rem;
            font-weight: 800;
            color: #4f46e5;
            line-height: 1;
        }
        .stats-item .label {
            font-size: 0.9rem;
            color: #64748b;
            margin-top: 8px;
        }

        /* SECTION */
        .section { padding: 100px 0; }
        .section-dark { background: #f8fafc; }
        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 15px;
            letter-spacing: -0.5px;
        }
        .section-subtitle {
            font-size: 1.1rem;
            color: #64748b;
            margin-bottom: 60px;
        }

        /* FEATURE CARD */
        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 35px 30px;
            height: 100%;
            transition: all 0.3s;
            border: 1px solid #e2e8f0;
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 4px;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(79,70,229,0.15);
            border-color: transparent;
        }
        .feature-card:hover::before { transform: scaleX(1); }
        .feature-icon {
            width: 70px; height: 70px;
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem;
            margin-bottom: 22px;
            transition: transform 0.3s;
        }
        .feature-card:hover .feature-icon { transform: scale(1.        .feature-card:hover .feature-icon { transform: scale(1.1) rotate(5deg); }
        .feature-card h5 {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: #1e293b;
        }
        .feature-card p {
            color: #64748b;
            font-size: 0.95rem;
            line-height: 1.6;
            margin: 0;
        }

        /* HOW IT WORKS */
        .step-item {
            text-align: center;
            position: relative;
            padding: 20px;
        }
        .step-number {
            width: 70px; height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            font-weight: 800;
            margin-bottom: 20px;
            box-shadow: 0 10px 25px rgba(79,70,229,0.3);
        }
        .step-item h5 { font-weight: 700; margin-bottom: 10px; }
        .step-item p { color: #64748b; font-size: 0.95rem; }

        /* CTA */
        .cta-section {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%; right: -20%;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        .cta-section h2 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 15px;
        }

        /* FOOTER */
        .footer {
            background: #1e293b;
            color: #94a3b8;
            padding: 60px 0 30px;
        }
        .footer h5 {
            color: white;
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }
        .footer a {
            color: #94a3b8;
            text-decoration: none;
            display: block;
            padding: 5px 0;
            transition: color 0.2s;
        }
        .footer a:hover { color: white; }
        .footer-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: white;
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 15px;
        }
        .footer-brand i { color: #a78bfa; font-size: 1.8rem; }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 25px;
            margin-top: 40px;
            text-align: center;
            font-size: 0.9rem;
        }

        /* ANIMATION */
        .fade-in { opacity: 0; transform: translateY(30px); transition: all 0.8s; }
        .fade-in.visible { opacity: 1; transform: translateY(0); }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .hero h1 { font-size: 2.5rem; }
            .hero-icon { font-size: 12rem; margin-top: 40px; }
            .section-title { font-size: 2rem; }
            .cta-section h2 { font-size: 2rem; }
        }
        @media (max-width: 576px) {
            .hero h1 { font-size: 2rem; }
            .hero p.lead { font-size: 1rem; }
            .btn-hero { padding: 13px 30px; font-size: 0.95rem; }
            .stats-bar { padding: 25px; margin-top: -30px; }
            .stats-item .num { font-size: 1.8rem; }
        }
    </style>
</head>
<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="bi bi-shop"></i> Kasir App
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list fs-2"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                <li class="nav-item"><a class="nav-link" href="#cara-kerja">Cara Kerja</a></li>
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-primary px-4" href="<?= base_url('login') ?>">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <div class="mb-4">
                    <span class="badge bg-white text-primary px-3 py-2 fw-semibold">
                        <i class="bi bi-star-fill"></i> Aplikasi Kasir Modern
                    </span>
                </div>
                <h1>Kelola Toko Anda dengan Lebih Cerdas</h1>
                <p class="lead">
                    Sistem kasir lengkap dengan manajemen stok, laporan penjualan,
                    dan cetak struk. Cocok untuk toko retail, kafe, dan minimarket.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= base_url('login') ?>" class="btn btn-hero btn-hero-primary">
                        <i class="bi bi-rocket-takeoff"></i> Mulai Sekarang
                    </a>
                    <a href="#fitur" class="btn btn-hero btn-hero-outline">
                        <i class="bi bi-play-circle"></i> Lihat Fitur
                    </a>
                </div>
                <div class="mt-5 d-flex align-items-center gap-3 opacity-75">
                    <div>
                        <i class="bi bi-check-circle-fill me-1"></i> Gratis
                    </div>
                    <div>
                        <i class="bi bi-check-circle-fill me-1"></i> Open Source
                    </div>
                    <div>
                        <i class="bi bi-check-circle-fill me-1"></i> Mudah Digunakan
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center hero-visual">
                <i class="bi bi-cash-coin hero-icon text-white"></i>
            </div>
        </div>
    </div>
</section>

<!-- ================= STATS BAR ================= -->
<div class="container">
    <div class="stats-bar row g-3">
        <div class="col-6 col-md-3">
            <div class="stats-item">
                <div class="num">100%</div>
                <div class="label">Gratis Selamanya</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-item">
                <div class="num">∞</div>
                <div class="label">Transaksi</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-item">
                <div class="num">6</div>
                <div class="label">Modul Lengkap</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-item">
                <div class="num">24/7</div>
                <div class="label">Akses Kapan Saja</div>
            </div>
        </div>
    </div>
</div>

<!-- ================= FITUR ================= -->
<section id="fitur" class="section section-dark">
    <div class="container">
        <div class="text-center fade-in">
            <h2 class="section-title">Fitur Unggulan</h2>
            <p class="section-subtitle">Semua yang Anda butuhkan untuk mengelola toko dalam satu aplikasi</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="feature-card">
                    <div class="feature-icon" style="background: #eef2ff; color: #4f46e5;">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <h5>Transaksi Cepat</h5>
                    <p>Buat nota dengan multiple item, diskon, dan perhitungan otomatis. Cetak struk thermal 58mm.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="feature-card">
                    <div class="feature-icon" style="background: #ecfdf5; color: #10b981;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h5>Manajemen Stok</h5>
                    <p>Stok otomatis berkurang saat transaksi. Peringatan visual stok menipis (hijau/kuning/merah).</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="feature-card">
                    <div class="feature-icon" style="background: #fef3c7; color: #f59e0b;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h5>Laporan Lengkap</h5>
                    <p>Laporan penjualan per tanggal & per barang dengan filter. Grafik penjualan di dashboard.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="feature-card">
                    <div class="feature-icon" style="background: #e0f2fe; color: #06b6d4;">
                        <i class="bi bi-printer"></i>
                    </div>
                    <h5>Cetak Struk</h5>
                    <p>Struk thermal 58mm rapi, cocok untuk printer kasir. Format standar toko retail.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="feature-card">
                    <div class="feature-icon" style="background: #fee2e2; color: #ef4444;">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h5>Login Aman</h5>
                    <p>Password ter-hash bcrypt, session-based auth. Proteksi setiap halaman admin.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="feature-card">
                    <div class="feature-icon" style="background: #f3e8ff; color: #7c3aed;">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5>Multi Master Data</h5>
                    <p>Kelola toko, pelanggan, kasir, dan barang dalam satu dashboard terintegrasi.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= CARA KERJA ================= -->
<section id="cara-kerja" class="section">
    <div class="container">
        <div class="text-center fade-in">
            <h2 class="section-title">Cara Kerja</h2>
            <p class="section-subtitle">Mulai dalam 3 langkah mudah</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 fade-in">
                <div class="step-item">
                    <div class="step-number">1</div>
                    <h5>Login ke Aplikasi</h5>
                    <p>Masuk menggunakan akun yang telah disediakan administrator.</p>
                </div>
            </div>
            <div class="col-md-4 fade-in">
                <div class="step-item">
                    <div class="step-number">2</div>
                    <h5>Kelola Master Data</h5>
                    <p>Input data toko, barang, pelanggan, dan kasir yang terlibat.</p>
                </div>
            </div>
            <div class="col-md-4 fade-in">
                <div class="step-item">
                    <div class="step-number">3</div>
                    <h5>Buat Transaksi</h5>
                    <p>Mulai catat penjualan, cetak struk, dan pantau laporan real-time.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= CTA ================= -->
<section id="tentang" class="cta-section">
    <div class="container text-center position-relative">
        <h2>Siap Memulai?</h2>
        <p class="lead mb-4 opacity-90">Masuk sekarang dan rasakan kemudahan mengelola toko Anda.</p>
        <a href="<?= base_url('login') ?>" class="btn btn-light btn-hero" style="color: #4f46e5;">
            <i class="bi bi-box-arrow-in-right"></i> Masuk Sekarang
        </a>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="footer-brand">
                    <i class="bi bi-shop"></i> Kasir App
                </div>
                <p class="small">
                    Aplikasi kasir modern untuk toko retail, kafe, dan minimarket. 
                    Dibangun dengan CodeIgniter 4.
                </p>
            </div>
            <div class="col-md-2">
                <h5>Menu</h5>
                <a href="#fitur">Fitur</a>
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#tentang">Tentang</a>
            </div>
            <div class="col-md-3">
                <h5>Fitur</h5>
                <a href="#">Transaksi</a>
                <a href="#">Manajemen Stok</a>
                <a href="#">Laporan</a>
                <a href="#">Cetak Struk</a>
            </div>
            <div class="col-md-3">
                <h5>Kontak</h5>
                <a href="#"><i class="bi bi-envelope me-2"></i> support@kasirapp.id</a>
                <a href="#"><i class="bi bi-telephone me-2"></i> +62 812-xxxx-xxxx</a>
                <a href="#"><i class="bi bi-geo-alt me-2"></i> Jayapura, Papua</a>
            </div>
        </div>
        <div class="footer-bottom">
            <i class="bi bi-shop"></i> Kasir App &copy; <?= date('Y') ?>. All rights reserved. 
            Built with <i class="bi bi-heart-fill text-danger"></i> using CodeIgniter 4.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const nav = document.querySelector('.navbar-custom');
        if (window.scrollY > 50) {
            nav.style.boxShadow = '0 4px 30px rgba(0,0,0,0.1)';
        } else {
            nav.style.boxShadow = '0 2px 20px rgba(0,0,0,0.05)';
        }
    });

    // Fade-in on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
</script>

</body>
</html>