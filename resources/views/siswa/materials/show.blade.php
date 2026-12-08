@extends('layouts.app')

@section('title', $material->title . ' | Pastify')
@section('page_title', 'Baca Materi Sejarah')

@section('content')
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span class="badge bg-pastify-primary">Bab {{ $material->chapter?->order }}: {{ $material->chapter?->title }}</span>
                <a href="{{ route('siswa.materials.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Daftar Materi
                </a>
            </div>
            <div class="card-body p-4">
                <h2 class="h3 fw-bold font-serif-history mb-2">{{ $material->title }}</h2>
                <p class="text-muted small mb-4">Disusun oleh: {{ $material->creator?->name ?? '-' }}</p>

                @if ($material->image_path)
                    <div class="mb-4 text-center">
                        <img src="{{ asset('storage/' . $material->image_path) }}" alt="{{ $material->title }}" class="img-fluid rounded border shadow-sm" style="max-height: 380px;">
                    </div>
                @endif

                @include('partials.material-content', ['material' => $material])

                @if ($material->youtubeEmbedUrl)
                    <div>
                        <h3 class="h6 fw-bold mb-2"><i class="bi bi-youtube text-danger me-1"></i> Video Pendukung</h3>
                        <div class="ratio ratio-16x9 rounded overflow-hidden border">
                            <iframe src="{{ $material->youtubeEmbedUrl }}" title="Video Pembelajaran" allowfullscreen></iframe>
                        </div>
                    </div>
                @elseif ($material->video_url)
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-play-circle me-1"></i> Tautan Video:
                        <a href="{{ $material->video_url }}" target="_blank" rel="noopener noreferrer">{{ $material->video_url }}</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        @include('partials.qr-card', [
            'qrTitle' => 'QR Code Materi',
            'qrSvg' => $qrSvg,
            'qrUrl' => $qrUrl,
        ])
    </div>
</div>
@endsection
