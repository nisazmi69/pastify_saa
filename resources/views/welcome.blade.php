<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastify — Pembelajaran Sejarah Indonesia Kelas XI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.css" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <style>
        .hero-vanta-section {
            position: relative;
            background: radial-gradient(circle at top right, #7A3A12 0%, #4A2312 58%, #33170B 100%);
            color: #FFFDF9;
            overflow: hidden;
            min-height: 540px;
        }

        .hero-vanta-section::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 20% 50%, rgba(244, 169, 64, 0.14), transparent 55%);
            pointer-events: none;
            z-index: 1;
        }

        .hero-vanta-section .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-subtitle {
            color: #FDEBD2;
        }

        .hero-badge {
            background: rgba(244, 169, 64, 0.18);
            color: #FFD79A;
            border: 1px solid rgba(244, 169, 64, 0.45);
        }

        .feature-accent-gold {
            border-top: 4px solid var(--pastify-gold) !important;
        }

        .feature-accent-brown {
            border-top: 4px solid var(--pastify-brown) !important;
        }

        .feature-accent-terracotta {
            border-top: 4px solid var(--pastify-terracotta) !important;
        }

        .lottie-box {
            width: 135px;
            height: 135px;
            margin: 0 auto 1rem;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    {{-- Navbar Atas --}}
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-2 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold font-serif-history text-pastify-primary fs-4" href="{{ route('home') }}">
                <i class="bi bi-compass me-1 text-warning"></i> Pastify
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNavbar" aria-controls="landingNavbar" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="landingNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#fitur">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#bab">Daftar Bab</a>
                    </li>
                </ul>
                <div class="d-flex flex-wrap gap-2">
                    @auth
                        @php
                            $dashboardUrl = auth()->user()->isGuru() ? route('guru.dashboard') : route('siswa.dashboard');
                        @endphp
                        <a href="{{ $dashboardUrl }}" class="btn btn-primary">
                            <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            <i class="bi bi-person-plus me-1"></i> Daftar Siswa
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section dengan Vanta.js NET & Rough Notation --}}
    <section id="hero-vanta" class="hero-vanta-section d-flex align-items-center py-5">
        <div class="container hero-content py-4 py-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-8">
                    <span class="badge hero-badge rounded-pill px-3 py-2 mb-3 fw-semibold">
                        <i class="bi bi-book-half me-1"></i> Sejarah Indonesia Kelas XI &bull; Kurikulum Merdeka (Fase F)
                    </span>

                    <h1 id="heroTitle" class="display-5 fw-bold font-serif-history lh-base mb-3">
                        Belajar <span id="highlightSejarah" class="px-1">Sejarah Indonesia</span> Kelas XI Jadi <span id="highlightMenarik" class="px-1">Lebih Hidup</span>
                    </h1>

                    <p class="lead hero-subtitle mb-4">
                        Pastify menghadirkan materi terstruktur per bab, QR Code akses cepat, kuis pilihan ganda berdurasi dengan pembahasan lengkap, serta game edukasi sejarah yang seru.
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        @auth
                            <a href="{{ auth()->user()->isGuru() ? route('guru.dashboard') : route('siswa.dashboard') }}" class="btn btn-warning btn-lg px-4">
                                <i class="bi bi-arrow-right-circle me-1"></i> Lanjut ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-warning btn-lg px-4">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">
                                <i class="bi bi-person-plus me-1"></i> Daftar Akun Siswa
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Fitur dengan Animasi Lottie Loop Pelan --}}
    <section id="fitur" class="py-5">
        <div class="container py-2">
            <div class="text-center mb-5">
                <span class="badge bg-pastify-primary rounded-pill px-3 py-2 mb-2">Fitur Utama</span>
                <h2 class="h2 fw-bold font-serif-history text-pastify-primary mb-2">Dirancang untuk Guru dan Siswa</h2>
                <p class="text-muted mb-0">Mendukung pembelajaran di kelas maupun belajar mandiri lewat HP.</p>
            </div>

            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="card feature-card feature-accent-gold h-100 text-center p-4">
                        <div class="lottie-box" data-lottie-src="{{ asset('animations/materi.json') }}?v=2" aria-label="Animasi Materi Sejarah"></div>
                        <h3 class="h5 fw-bold font-serif-history mb-2">Materi Terstruktur &amp; QR Code</h3>
                        <p class="text-muted mb-0">
                            Materi per bab dilengkapi gambar ilustrasi, video pembelajaran, serta QR Code SVG yang bisa langsung dipindai siswa dari HP.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="card feature-card feature-accent-brown h-100 text-center p-4">
                        <div class="lottie-box" data-lottie-src="{{ asset('animations/kuis.json') }}?v=2" aria-label="Animasi Kuis Pilihan Ganda"></div>
                        <h3 class="h5 fw-bold font-serif-history mb-2">Kuis Berdurasi &amp; Pembahasan</h3>
                        <p class="text-muted mb-0">
                            Soal dan pilihan acak dengan timer otomatis. Setelah selesai, nilai langsung muncul bersama pembahasan tiap soal dan rekap PDF/Excel untuk guru.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="card feature-card feature-accent-terracotta h-100 text-center p-4">
                        <div class="lottie-box" data-lottie-src="{{ asset('animations/game.json') }}?v=2" aria-label="Animasi Game Edukasi"></div>
                        <h3 class="h5 fw-bold font-serif-history mb-2">Game Tebak, Kronologi &amp; Leaderboard</h3>
                        <p class="text-muted mb-0">
                            Asah pemahaman lewat game Tebak Tokoh/Peristiwa dan Susun Kronologi seret-lepas dengan papan peringkat per bab.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Daftar Bab --}}
    <section id="bab" class="py-5 bg-pastify-parchment border-top">
        <div class="container py-2">
            <div class="text-center mb-4">
                <h2 class="h3 fw-bold font-serif-history text-pastify-primary mb-1">Cakupan Materi Kelas XI</h2>
                <p class="text-muted mb-0">Enam bab utama Sejarah Indonesia Kelas XI (Fase F).</p>
            </div>

            <div class="row g-3 justify-content-center">
                @forelse ($chapters as $chapter)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card chapter-card h-100">
                            <div class="card-body">
                                <span class="badge bg-pastify-primary mb-2">Bab {{ $chapter->order }}</span>
                                <h3 class="h6 fw-bold mb-1">{{ $chapter->title }}</h3>
                                <p class="small text-muted mb-0">{{ $chapter->description }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">
                        Silakan jalankan seeder untuk menampilkan daftar bab pembelajaran.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <footer class="text-center small text-muted py-3 border-top bg-white mt-auto">
        &copy; {{ date('Y') }} Pastify &mdash; Pembelajaran Sejarah Indonesia Kelas XI
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.134.0/build/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanta@0.5.24/dist/vanta.net.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/rough-notation@0.5.1/lib/rough-notation.iife.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lottie-web@5.12.2/build/player/lottie.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 0. Lenis smooth scroll
            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let lenis = null;
            if (!prefersReducedMotion && typeof Lenis !== 'undefined') {
                lenis = new Lenis({
                    duration: 1.15,
                    smoothWheel: true
                });

                function raf(time) {
                    lenis.raf(time);
                    requestAnimationFrame(raf);
                }
                requestAnimationFrame(raf);

                document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
                    anchor.addEventListener('click', function (e) {
                        const targetId = anchor.getAttribute('href');
                        if (!targetId || targetId === '#') {
                            return;
                        }
                        const targetEl = document.querySelector(targetId);
                        if (targetEl) {
                            e.preventDefault();
                            lenis.scrollTo(targetEl, { offset: -72 });
                        }
                    });
                });
            }

            // 1. Vanta.js NET di background hero dengan warna brand hangat & bercahaya
            const heroEl = document.getElementById('hero-vanta');
            if (heroEl && typeof VANTA !== 'undefined' && typeof VANTA.NET === 'function') {
                try {
                    VANTA.NET({
                        el: heroEl,
                        mouseControls: true,
                        touchControls: true,
                        gyroControls: false,
                        minHeight: 200.00,
                        minWidth: 200.00,
                        scale: 1.00,
                        scaleMobile: 1.00,
                        color: 0xF4A940,
                        backgroundColor: 0x4A2312,
                        points: 10.00,
                        maxDistance: 22.00,
                        spacing: 17.00
                    });
                } catch (e) {
                    // Tetap memakai background gradien mahoni jika WebGL tidak tersedia
                }
            }

            // 2. Rough Notation highlight kata penting di judul saat muncul
            const heroTitle = document.getElementById('heroTitle');
            const word1 = document.getElementById('highlightSejarah');
            const word2 = document.getElementById('highlightMenarik');

            if (heroTitle && word1 && word2 && typeof RoughNotation !== 'undefined') {
                const a1 = RoughNotation.annotate(word1, {
                    type: 'highlight',
                    color: 'rgba(244, 169, 64, 0.55)',
                    multiline: true,
                    animationDuration: 850,
                    iterations: 2
                });
                const a2 = RoughNotation.annotate(word2, {
                    type: 'highlight',
                    color: 'rgba(200, 90, 50, 0.78)',
                    multiline: true,
                    animationDuration: 850,
                    iterations: 2
                });
                const group = RoughNotation.annotationGroup([a1, a2]);

                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting) {
                                group.show();
                                observer.disconnect();
                            }
                        });
                    }, { threshold: 0.35 });
                    observer.observe(heroTitle);
                } else {
                    group.show();
                }
            }

            // 3. Animasi Lottie di section fitur dengan loop pelan
            if (typeof lottie !== 'undefined') {
                document.querySelectorAll('.lottie-box[data-lottie-src]').forEach(function (container) {
                    const anim = lottie.loadAnimation({
                        container: container,
                        renderer: 'svg',
                        loop: true,
                        autoplay: true,
                        path: container.getAttribute('data-lottie-src')
                    });
                    anim.setSpeed(0.55);
                });
            }
        });
    </script>
</body>
</html>
