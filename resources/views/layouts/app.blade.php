<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pastify — Sejarah Indonesia Kelas XI')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.css" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
@php
    $currentUser = auth()->user();
    $isGuru = $currentUser && $currentUser->isGuru();
@endphp

<div class="pastify-wrapper">
    {{-- Sidebar kiri (desktop selalu tampil, mobile jadi offcanvas) --}}
    <aside class="pastify-sidebar offcanvas-lg offcanvas-start d-flex flex-column" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel" data-lenis-prevent>
        <div class="sidebar-brand d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-0 fw-bold font-serif-history text-white" id="sidebarMenuLabel">
                    <i class="bi bi-compass me-1"></i> Pastify
                </h4>
                <small class="text-light opacity-75">Sejarah Indonesia XI</small>
            </div>
            <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Tutup"></button>
        </div>

        <div class="flex-grow-1 overflow-y-auto py-2">
            @if ($isGuru)
                <div class="nav-section-label">Menu Guru</div>
                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}" href="{{ route('guru.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('guru.students.*') ? 'active' : '' }}" href="{{ Route::has('guru.students.index') ? route('guru.students.index') : '#' }}">
                        <i class="bi bi-people"></i> Data Siswa
                    </a>
                    <a class="nav-link {{ request()->routeIs('guru.classes.*') ? 'active' : '' }}" href="{{ Route::has('guru.classes.index') ? route('guru.classes.index') : '#' }}">
                        <i class="bi bi-building"></i> Data Kelas
                    </a>
                    <a class="nav-link {{ request()->routeIs('guru.chapters.*') ? 'active' : '' }}" href="{{ Route::has('guru.chapters.index') ? route('guru.chapters.index') : '#' }}">
                        <i class="bi bi-journal-bookmark"></i> Data Bab
                    </a>
                    <a class="nav-link {{ request()->routeIs('guru.materials.*') ? 'active' : '' }}" href="{{ Route::has('guru.materials.index') ? route('guru.materials.index') : '#' }}">
                        <i class="bi bi-file-earmark-richtext"></i> Materi Pembelajaran
                    </a>

                    <div class="nav-section-label">Evaluasi & Game</div>
                    <a class="nav-link {{ request()->routeIs('guru.quizzes.*') ? 'active' : '' }}" href="{{ Route::has('guru.quizzes.index') ? route('guru.quizzes.index') : '#' }}">
                        <i class="bi bi-ui-checks-grid"></i> Kelola Kuis
                    </a>
                    <a class="nav-link {{ request()->routeIs('guru.results.*') ? 'active' : '' }}" href="{{ Route::has('guru.results.index') ? route('guru.results.index') : '#' }}">
                        <i class="bi bi-clipboard-data"></i> Hasil Kuis & Export
                    </a>
                    <a class="nav-link {{ request()->routeIs('guru.game-items.*') ? 'active' : '' }}" href="{{ Route::has('guru.game-items.index') ? route('guru.game-items.index') : '#' }}">
                        <i class="bi bi-controller"></i> Kelola Item Game
                    </a>
                </nav>
            @else
                <div class="nav-section-label">Menu Siswa</div>
                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}" href="{{ route('siswa.dashboard') }}">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('siswa.materials.*') ? 'active' : '' }}" href="{{ Route::has('siswa.materials.index') ? route('siswa.materials.index') : '#' }}">
                        <i class="bi bi-book"></i> Materi Sejarah
                    </a>
                    <a class="nav-link {{ request()->routeIs('siswa.quizzes.*') ? 'active' : '' }}" href="{{ Route::has('siswa.quizzes.index') ? route('siswa.quizzes.index') : '#' }}">
                        <i class="bi bi-pencil-square"></i> Kuis Pilihan Ganda
                    </a>
                    <a class="nav-link {{ request()->routeIs('siswa.attempts.*') ? 'active' : '' }}" href="{{ Route::has('siswa.attempts.index') ? route('siswa.attempts.index') : '#' }}">
                        <i class="bi bi-clock-history"></i> Riwayat Nilai
                    </a>

                    <div class="nav-section-label">Game Edukasi</div>
                    <a class="nav-link {{ request()->routeIs('siswa.games.*') ? 'active' : '' }}" href="{{ Route::has('siswa.games.index') ? route('siswa.games.index') : '#' }}">
                        <i class="bi bi-joystick"></i> Main Game
                    </a>
                    <a class="nav-link {{ request()->routeIs('siswa.leaderboard') ? 'active' : '' }}" href="{{ Route::has('siswa.leaderboard') ? route('siswa.leaderboard') : '#' }}">
                        <i class="bi bi-trophy"></i> Leaderboard
                    </a>
                </nav>
            @endif
        </div>

        <div class="p-3 border-top border-secondary border-opacity-25">
            <div class="small text-light opacity-75 mb-2">
                <i class="bi bi-person-circle me-1"></i>
                <strong>{{ $currentUser?->name }}</strong>
                <div class="badge bg-warning text-dark ms-1 text-uppercase">{{ $currentUser?->role?->name }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten utama --}}
    <div class="pastify-main">
        <header class="pastify-topbar px-3 px-md-4 py-2 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-primary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="h5 mb-0 fw-bold text-pastify-primary">@yield('page_title', 'Dashboard')</h1>
            </div>
            <div class="d-none d-sm-flex align-items-center gap-2 small text-muted">
                <span>Kurikulum Merdeka &bull; Fase F</span>
            </div>
        </header>

        <main class="container-fluid p-3 p-md-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Terjadi kesalahan input:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="text-center small text-muted py-3 border-top bg-white">
            &copy; {{ date('Y') }} Pastify &mdash; Pembelajaran Sejarah Indonesia Kelas XI
        </footer>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>

@include('partials.delete-modal')

<script>
    if (!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) && typeof Lenis !== 'undefined') {
        const lenis = new Lenis({
            duration: 1.05,
            smoothWheel: true
        });
        function lenisRaf(time) {
            lenis.raf(time);
            requestAnimationFrame(lenisRaf);
        }
        requestAnimationFrame(lenisRaf);
    }

    window.pastifyDataTableLanguage = {
        search: "Cari:",
        lengthMenu: "Tampilkan _MENU_ data",
        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
        infoEmpty: "Menampilkan 0 data",
        infoFiltered: "(disaring dari _MAX_ total data)",
        zeroRecords: "Tidak ada data yang sesuai",
        emptyTable: "Belum ada data tersedia",
        paginate: {
            first: "<<",
            last: ">>",
            next: ">",
            previous: "<"
        }
    };

    document.addEventListener('click', function (event) {
        const trigger = event.target.closest('.btn-delete-confirm');
        if (!trigger) {
            return;
        }
        const form = document.getElementById('deleteConfirmForm');
        const targetName = document.getElementById('deleteTargetName');
        if (form) {
            form.setAttribute('action', trigger.getAttribute('data-delete-url') || '#');
        }
        if (targetName) {
            targetName.textContent = trigger.getAttribute('data-delete-name') || 'data ini';
        }
    });
</script>
@stack('scripts')
</body>
</html>
