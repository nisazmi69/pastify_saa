@extends('layouts.app')

@section('title', 'Game Edukasi | Pastify')
@section('page_title', 'Game Edukasi Sejarah')

@section('content')
<div class="card mb-4 bg-pastify-parchment">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="h4 fw-bold font-serif-history mb-1">Pilih Bab & Mode Permainan</h2>
            <p class="text-muted mb-0">Setiap jawaban atau posisi kronologi yang benar bernilai <strong>10 poin</strong>.</p>
        </div>
        <a href="{{ route('siswa.leaderboard') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-trophy me-1"></i> Lihat Leaderboard
        </a>
    </div>
</div>

<div class="row g-3">
    @foreach ($chapters as $chapter)
        <div class="col-12 col-md-6">
            <div class="card h-100">
                <div class="card-header py-3">
                    <span class="badge bg-pastify-primary">Bab {{ $chapter->order }}</span>
                    <h3 class="h5 fw-bold font-serif-history mt-2 mb-0">{{ $chapter->title }}</h3>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="text-muted small mb-4">{{ $chapter->description }}</p>

                    <div class="mt-auto d-grid gap-2">
                        @if ($chapter->tebak_count > 0)
                            <a href="{{ route('siswa.games.tebak.play', $chapter) }}" class="btn btn-primary btn-lg">
                                <i class="bi bi-lightbulb me-1"></i> Main Tebak Tokoh/Peristiwa ({{ $chapter->tebak_count }} soal)
                            </a>
                        @else
                            <button type="button" class="btn btn-outline-secondary btn-lg" disabled>
                                Tebak Tokoh/Peristiwa (Belum tersedia)
                            </button>
                        @endif

                        @if ($chapter->kronologi_count >= 2)
                            <a href="{{ route('siswa.games.kronologi.play', $chapter) }}" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-arrow-down-up me-1"></i> Main Susun Kronologi ({{ $chapter->kronologi_count }} peristiwa)
                            </a>
                        @else
                            <button type="button" class="btn btn-outline-secondary btn-lg" disabled>
                                Susun Kronologi (Belum tersedia)
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
