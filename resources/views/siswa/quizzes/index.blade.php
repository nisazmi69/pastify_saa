@extends('layouts.app')

@section('title', 'Daftar Kuis | Pastify')
@section('page_title', 'Kuis Pilihan Ganda')

@section('content')
@if ($quizzes->isEmpty())
    <div class="card">
        <div class="card-body text-center py-5 text-muted">
            Belum ada kuis yang tersedia saat ini.
        </div>
    </div>
@else
    <div class="row g-3">
        @foreach ($quizzes as $quiz)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card h-100">
                    <div class="card-header py-3">
                        <span class="badge bg-pastify-primary">Bab {{ $quiz->chapter?->order }}</span>
                        <div class="small text-muted mt-1">{{ $quiz->chapter?->title }}</div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 fw-bold font-serif-history mb-3">{{ $quiz->title }}</h2>

                        <div class="d-flex flex-wrap gap-3 small text-muted mb-3">
                            <span><i class="bi bi-list-check me-1"></i> {{ $quiz->questions_count }} soal</span>
                            <span><i class="bi bi-clock me-1"></i> {{ $quiz->duration_min }} menit</span>
                        </div>

                        <div class="mb-3 small">
                            @if ($quiz->my_attempts_count > 0)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    Dikerjakan {{ $quiz->my_attempts_count }}x &bull; Skor Terbaik: {{ $quiz->my_best_score }}
                                    @if ((int) $quiz->my_best_score >= 100)
                                        (Tuntas)
                                    @endif
                                </span>
                            @else
                                <span class="badge bg-light text-dark border">Belum pernah dikerjakan</span>
                            @endif
                        </div>

                        <div class="mt-auto">
                            <a href="{{ route('siswa.quizzes.show', $quiz) }}" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-play-circle me-1"></i> Buka Kuis
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
