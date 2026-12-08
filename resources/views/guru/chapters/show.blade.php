@extends('layouts.app')

@section('title', 'Detail Bab | Pastify')
@section('page_title', 'Detail Bab')

@section('content')
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span>Bab {{ $chapter->order }}: {{ $chapter->title }}</span>
        <div class="d-flex gap-2">
            <a href="{{ route('guru.chapters.edit', $chapter) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-pencil me-1"></i> Ubah
            </a>
            <a href="{{ route('guru.chapters.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <p class="mb-0">{{ $chapter->description ?: 'Belum ada deskripsi untuk bab ini.' }}</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header py-3">Materi dalam Bab Ini</div>
            <div class="card-body">
                @if ($chapter->materials->isEmpty())
                    <p class="text-muted mb-0">Belum ada materi.</p>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach ($chapter->materials as $material)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <a href="{{ route('guru.materials.show', $material) }}" class="text-decoration-none fw-semibold">
                                    {{ $material->title }}
                                </a>
                                <span class="badge {{ $material->status === 'publish' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($material->status) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header py-3">Kuis dalam Bab Ini</div>
            <div class="card-body">
                @if ($chapter->quizzes->isEmpty())
                    <p class="text-muted mb-0">Belum ada kuis.</p>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach ($chapter->quizzes as $quiz)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span>{{ $quiz->title }}</span>
                                <span class="badge bg-pastify-primary">{{ $quiz->duration_min }} menit</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
