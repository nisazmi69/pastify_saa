@extends('layouts.app')

@section('title', 'Hasil & Pembahasan Kuis | Pastify')
@section('page_title', 'Hasil & Pembahasan Kuis')

@section('content')
<div class="card mb-4 bg-pastify-parchment">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge bg-pastify-primary mb-2">Bab {{ $attempt->quiz?->chapter?->order }}: {{ $attempt->quiz?->chapter?->title }}</span>
            <h2 class="h4 fw-bold font-serif-history mb-1">{{ $attempt->quiz?->title }}</h2>
            <p class="text-muted mb-0 small">
                Jawaban benar: <strong>{{ $correctCount }} dari {{ $totalQuestions }} soal</strong>
                &bull; Selesai: {{ $attempt->finished_at?->format('d/m/Y H:i') }}
            </p>
        </div>
        <div class="text-center px-4 py-3 bg-white rounded border">
            <div class="small text-muted">Nilai Akhir</div>
            <div class="display-4 fw-bold text-pastify-primary mb-0">{{ $attempt->score }}</div>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    @if ($hasPerfectScore)
        <button type="button" class="btn btn-secondary btn-lg" disabled>
            <i class="bi bi-lock-fill me-1"></i> Nilai Sudah 100
        </button>
    @else
        <a href="{{ route('siswa.quizzes.start', $attempt->quiz) }}" class="btn btn-primary btn-lg">
            <i class="bi bi-arrow-repeat me-1"></i> Kerjakan Ulang Kuis
        </a>
    @endif
    <a href="{{ route('siswa.attempts.index') }}" class="btn btn-outline-secondary btn-lg">
        <i class="bi bi-clock-history me-1"></i> Riwayat Nilai
    </a>
    <a href="{{ route('siswa.quizzes.index') }}" class="btn btn-outline-primary btn-lg">
        <i class="bi bi-list-ul me-1"></i> Daftar Kuis
    </a>
</div>

<h3 class="h5 fw-bold mb-3">Pembahasan Tiap Soal</h3>

@foreach ($attempt->attemptAnswers as $idx => $answer)
    @php
        $question = $answer->question;
        $options = [
            'A' => $question->option_a,
            'B' => $question->option_b,
            'C' => $question->option_c,
            'D' => $question->option_d,
            'E' => $question->option_e,
        ];
    @endphp
    <div class="card mb-3">
        <div class="card-header py-2 d-flex justify-content-between align-items-center">
            <span>Soal {{ $idx + 1 }}</span>
            @if ($answer->is_correct)
                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Benar</span>
            @elseif ($answer->chosen_answer === null)
                <span class="badge bg-secondary"><i class="bi bi-dash-circle me-1"></i> Tidak Dijawab</span>
            @else
                <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i> Salah</span>
            @endif
        </div>
        <div class="card-body p-3 p-md-4">
            <p class="fw-semibold mb-3">{{ $question->question_text }}</p>

            <div class="list-group mb-3">
                @foreach ($options as $letter => $text)
                    @continue(blank($text))
                    @php
                        $isKey = strtoupper($question->correct_answer) === $letter;
                        $isChosen = $answer->chosen_answer && strtoupper($answer->chosen_answer) === $letter;
                        $itemClass = '';
                        if ($isKey) {
                            $itemClass = 'list-group-item-success fw-semibold';
                        } elseif ($isChosen && ! $answer->is_correct) {
                            $itemClass = 'list-group-item-danger';
                        }
                    @endphp
                    <div class="list-group-item {{ $itemClass }} d-flex justify-content-between align-items-center gap-2">
                        <span><strong>{{ $letter }}.</strong> {{ $text }}</span>
                        <span class="d-flex gap-1 flex-shrink-0">
                            @if ($isChosen)
                                <span class="badge {{ $answer->is_correct ? 'bg-success' : 'bg-danger' }}">Jawaban Anda</span>
                            @endif
                            @if ($isKey)
                                <span class="badge bg-success">Kunci</span>
                            @endif
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="p-3 rounded bg-pastify-parchment border small">
                <strong>Pembahasan:</strong>
                {{ $question->explanation ?: 'Tidak ada catatan pembahasan untuk soal ini.' }}
            </div>
        </div>
    </div>
@endforeach
@endsection
