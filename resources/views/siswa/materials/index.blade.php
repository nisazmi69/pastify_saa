@extends('layouts.app')

@section('title', 'Materi Sejarah | Pastify')
@section('page_title', 'Materi Sejarah Indonesia XI')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('siswa.materials.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-8">
                <label for="chapter_id" class="form-label small fw-semibold">Filter Berdasarkan Bab</label>
                <select name="chapter_id" id="chapter_id" class="form-select">
                    <option value="">Semua Bab</option>
                    @foreach ($chapters as $chapter)
                        <option value="{{ $chapter->id }}" {{ (string) $chapterId === (string) $chapter->id ? 'selected' : '' }}>
                            Bab {{ $chapter->order }}: {{ $chapter->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                <a href="{{ route('siswa.materials.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

@if ($chaptersWithMaterials->isEmpty())
    <div class="card">
        <div class="card-body text-center py-5 text-muted">
            Belum ada materi yang diterbitkan pada pilihan bab ini.
        </div>
    </div>
@else
    @foreach ($chaptersWithMaterials as $chapter)
        <div class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div>
                    <span class="badge bg-pastify-primary mb-1">Bab {{ $chapter->order }}</span>
                    <h2 class="h4 fw-bold font-serif-history text-pastify-primary mb-1">{{ $chapter->title }}</h2>
                    @if ($chapter->description)
                        <p class="text-muted small mb-0">{{ $chapter->description }}</p>
                    @endif
                </div>
                <span class="badge bg-pastify-parchment border text-dark">
                    {{ $chapter->materials->count() }} Materi
                </span>
            </div>

            <div class="row g-3">
                @foreach ($chapter->materials as $material)
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="card h-100">
                            <div class="card-header py-2 d-flex justify-content-between align-items-center">
                                <span class="badge bg-pastify-primary">Bab {{ $chapter->order }}</span>
                                @if (str_starts_with($material->title, 'Rangkuman'))
                                    <span class="badge bg-warning text-dark">Rangkuman</span>
                                @endif
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h3 class="h6 fw-bold font-serif-history mb-2">{{ $material->title }}</h3>
                                <p class="text-muted small mb-3">
                                    {{ $material->preview_text }}
                                </p>
                                <div class="mt-auto">
                                    <a href="{{ route('siswa.materials.show', $material) }}" class="btn btn-primary w-100">
                                        <i class="bi bi-book-half me-1"></i> Baca Materi
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
@endif
@endsection
