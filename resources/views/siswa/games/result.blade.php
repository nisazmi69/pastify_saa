@extends('layouts.app')

@section('title', 'Hasil Permainan | Pastify')
@section('page_title', 'Hasil Permainan: ' . $gameLabel)

@section('content')
<div class="card mb-4 bg-pastify-parchment">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge bg-pastify-primary mb-2">Bab {{ $chapter->order }}: {{ $chapter->title }}</span>
            <h2 class="h4 fw-bold font-serif-history mb-1">{{ $gameLabel }}</h2>
            <p class="text-muted mb-0">
                Benar / Cocok: <strong>{{ $correctCount }} dari {{ $totalItems }}</strong>
                @if (! empty($note))
                    <br><span class="small">{{ $note }}</span>
                @endif
            </p>
        </div>
        <div class="text-center px-4 py-3 bg-white rounded border">
            <div class="small text-muted">Skor Diperoleh</div>
            <div class="display-4 fw-bold text-pastify-primary mb-0">{{ $score }}</div>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('siswa.games.' . $gameType . '.play', $chapter) }}" class="btn btn-primary btn-lg">
        <i class="bi bi-arrow-repeat me-1"></i> Main Lagi
    </a>
    <a href="{{ route('siswa.leaderboard', ['game_type' => $gameType, 'chapter_id' => $chapter->id]) }}" class="btn btn-outline-primary btn-lg">
        <i class="bi bi-trophy me-1"></i> Lihat Leaderboard
    </a>
    <a href="{{ route('siswa.games.index') }}" class="btn btn-outline-secondary btn-lg">
        <i class="bi bi-joystick me-1"></i> Pilih Game Lain
    </a>
</div>

<div class="card">
    <div class="card-header py-3">Rincian Jawaban</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>{{ $gameType === 'kronologi' ? 'Posisi' : 'Petunjuk / Pernyataan' }}</th>
                        <th>Jawaban Anda</th>
                        <th>Kunci Jawaban</th>
                        <th>Poin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reviews as $review)
                        @php $pts = $review['points'] ?? ($review['is_correct'] ? 10 : 0); @endphp
                        <tr>
                            <td>
                                @if ($gameType === 'kronologi')
                                    <strong>Urutan #{{ $review['position'] }}</strong>
                                @else
                                    {{ $review['clue'] }}
                                @endif
                            </td>
                            <td>{{ $review['user_answer'] }}</td>
                            <td class="fw-semibold">{{ $review['correct_answer'] }}</td>
                            <td>
                                @if ($review['is_correct'])
                                    <span class="badge bg-success">+{{ $pts }} poin</span>
                                @else
                                    <span class="badge bg-danger">0 poin</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
