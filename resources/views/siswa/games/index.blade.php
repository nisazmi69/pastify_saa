@extends('layouts.app')

@section('title', 'Game Edukasi | Pastify')
@section('page_title', 'Game Edukasi Sejarah')

@section('content')
<div class="card mb-4 bg-pastify-parchment">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="h4 fw-bold font-serif-history mb-1">Pilih Bab & Mode Permainan Unik</h2>
            <p class="text-muted mb-0">Setiap bab memiliki mode permainan berbeda agar belajar sejarah makin seru. Skor tersimpan otomatis ke leaderboard!</p>
        </div>
        <a href="{{ route('siswa.leaderboard') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-trophy me-1"></i> Lihat Leaderboard
        </a>
    </div>
</div>

<div class="row g-3">
    @foreach ($chapters as $chapter)
        @php
            $modeKey = $chapter->assigned_mode_key;
            $modeMeta = $chapter->assigned_mode_meta;
            $itemCount = $chapter->assigned_item_count;
            $minRequired = $chapter->assigned_min_required;
            $unitLabel = match ($modeKey) {
                'kronologi' => 'peristiwa',
                'memori' => 'pasangan',
                'benar_salah' => 'pernyataan',
                'susun_kata' => 'kata',
                default => 'soal',
            };
        @endphp
        <div class="col-12 col-md-6">
            <div class="card h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <span class="badge bg-pastify-primary">Bab {{ $chapter->order }}</span>
                        <h3 class="h5 fw-bold font-serif-history mt-2 mb-0">{{ $chapter->title }}</h3>
                    </div>
                    <span class="badge {{ $modeMeta['badge'] }} flex-shrink-0">
                        <i class="bi {{ $modeMeta['icon'] }} me-1"></i> {{ $modeMeta['label'] }}
                    </span>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="text-muted small mb-2">{{ $chapter->description }}</p>
                    <p class="small text-pastify-primary fw-semibold mb-4">
                        <i class="bi {{ $modeMeta['icon'] }} me-1"></i> {{ $modeMeta['short_desc'] }}
                    </p>

                    <div class="mt-auto d-grid">
                        @if ($itemCount >= $minRequired)
                            <a href="{{ route('siswa.games.' . $modeKey . '.play', $chapter) }}" class="btn btn-primary btn-lg">
                                <i class="bi {{ $modeMeta['icon'] }} me-1"></i> Main {{ $modeMeta['label'] }} ({{ $itemCount }} {{ $unitLabel }})
                            </a>
                        @else
                            <button type="button" class="btn btn-outline-secondary btn-lg" disabled>
                                {{ $modeMeta['label'] }} (Belum tersedia)
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
