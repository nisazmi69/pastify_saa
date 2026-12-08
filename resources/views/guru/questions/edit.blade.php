@extends('layouts.app')

@section('title', 'Ubah Soal | Pastify')
@section('page_title', 'Ubah Soal Kuis')

@section('content')
<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span>Ubah Soal untuk: <strong>{{ $quiz->title }}</strong></span>
        <a href="{{ route('guru.quizzes.show', $quiz) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('guru.quizzes.questions.update', [$quiz, $question]) }}">
            @csrf
            @method('PUT')

            @include('guru.questions._form', ['question' => $question])

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('guru.quizzes.show', $quiz) }}" class="btn btn-outline-secondary btn-lg">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
