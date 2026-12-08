@extends('layouts.app')

@section('title', 'Detail Hasil Kuis | Pastify')
@section('page_title', 'Detail Hasil Kuis Siswa')

@section('content')
<div class="card mb-4 bg-pastify-parchment">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge bg-pastify-primary mb-2">{{ $attempt->user?->schoolClass?->name ?? 'Tanpa Kelas' }}</span>
            <h2 class="h4 fw-bold font-serif-history mb-1">{{ $attempt->user?->name ?? '-' }}</h2>
            <p class="text-muted mb-0 small">
                Kuis: <strong>{{ $attempt->quiz?->title }}</strong> &bull;
                Benar: <strong>{{ $correctCount }} / {{ $totalQuestions }}</strong> &bull;
                Selesai: {{ $attempt->finished_at?->format('d/m/Y H:i') ?? '-' }}
            </p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-center px-4 py-2 bg-white rounded border">
                <div class="small text-muted">Nilai</div>
                <div class="fs-2 fw-bold text-pastify-primary mb-0">{{ $attempt->score }}</div>
            </div>
            <a href="{{ route('guru.results.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header py-3">Rincian Jawaban Siswa</div>
    <div class="card-body">
        @foreach ($attempt->attemptAnswers as $idx => $answer)
            @php $q = $answer->question; @endphp
            <div class="border rounded p-3 mb-3">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <strong>{{ $idx + 1 }}. {{ $q->question_text }}</strong>
                    @if ($answer->is_correct)
                        <span class="badge bg-success">Benar</span>
                    @elseif ($answer->chosen_answer === null)
                        <span class="badge bg-secondary">Kosong</span>
                    @else
                        <span class="badge bg-danger">Salah</span>
                    @endif
                </div>
                <div class="small text-muted">
                    Jawaban Siswa: <strong>{{ $answer->chosen_answer ?? '-' }}</strong> &bull;
                    Kunci Jawaban: <strong class="text-success">{{ $q->correct_answer }}</strong>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
