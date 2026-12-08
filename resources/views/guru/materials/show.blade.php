@extends('layouts.app')

@section('title', 'Detail Materi | Pastify')
@section('page_title', 'Detail Materi')

@section('content')
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card mb-4">
            <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <span class="badge bg-pastify-primary me-1">Bab {{ $material->chapter?->order }}</span>
                    <span class="badge {{ $material->status === 'publish' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($material->status) }}
                    </span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('guru.materials.edit', $material) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-pencil me-1"></i> Ubah
                    </a>
                    <a href="{{ route('guru.materials.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <h2 class="h3 fw-bold font-serif-history mb-2">{{ $material->title }}</h2>
                <p class="text-muted small mb-4">
                    Bab: {{ $material->chapter?->title ?? '-' }} &bull;
                    Disusun oleh: {{ $material->creator?->name ?? '-' }}
                </p>

                @if ($material->image_path)
                    <div class="mb-4 text-center">
                        <img src="{{ asset('storage/' . $material->image_path) }}" alt="{{ $material->title }}" class="img-fluid rounded border shadow-sm" style="max-height: 380px;">
                    </div>
                @endif

                @include('partials.material-content', ['material' => $material])

                @if ($material->youtubeEmbedUrl)
                    <div class="mb-3">
                        <h3 class="h6 fw-bold mb-2"><i class="bi bi-youtube text-danger me-1"></i> Video Pembelajaran</h3>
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
            'qrTitle' => 'QR Code Akses Materi',
            'qrSvg' => $qrSvg,
            'qrUrl' => $qrUrl,
            'downloadRoute' => route('guru.materials.qr-download', $material),
        ])
    </div>
</div>
@endsection
