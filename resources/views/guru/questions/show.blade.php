@extends('layouts.app')

@section('title', 'Detail Soal | Pastify')
@section('page_title', 'Detail Soal Kuis')

@section('content')
<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span>Detail Soal &mdash; {{ $quiz->title }}</span>
        <div class="d-flex gap-2">
            <a href="{{ route('guru.quizzes.questions.edit', [$quiz, $question]) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-pencil me-1"></i> Ubah
            </a>
            <a href="{{ route('guru.quizzes.show', $quiz) }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body p-4">
        <p class="fs-5 fw-semibold mb-3">{{ $question->question_text }}</p>

        <div class="list-group mb-4">
            @foreach (['A' => $question->option_a, 'B' => $question->option_b, 'C' => $question->option_c, 'D' => $question->option_d, 'E' => $question->option_e] as $letter => $text)
                @continue(blank($text))
                @php $isCorrect = $question->correct_answer === $letter; @endphp
                <div class="list-group-item {{ $isCorrect ? 'list-group-item-success fw-semibold' : '' }}">
                    <span class="me-2">{{ $letter }}.</span> {{ $text }}
                    @if ($isCorrect)
                        <span class="badge bg-success float-end">Kunci Jawaban</span>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="p-3 rounded bg-pastify-parchment border">
            <strong>Pembahasan:</strong>
            <p class="mb-0 mt-1">{{ $question->explanation ?: 'Tidak ada pembahasan.' }}</p>
        </div>
    </div>
</div>
@endsection
