@extends('layouts.app')

@section('title', 'Detail Item Game | Pastify')
@section('page_title', 'Detail Item Game')

@section('content')
<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span>Detail Item Game</span>
        <div class="d-flex gap-2">
            <a href="{{ route('guru.game-items.edit', $gameItem) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-pencil me-1"></i> Ubah
            </a>
            <a href="{{ route('guru.game-items.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body p-4">
        <dl class="row mb-0">
            <dt class="col-sm-3">Bab</dt>
            <dd class="col-sm-9">Bab {{ $gameItem->chapter?->order }}: {{ $gameItem->chapter?->title }}</dd>

            <dt class="col-sm-3">Jenis Game</dt>
            <dd class="col-sm-9">
                {{ $gameItem->game_type === 'tebak' ? 'Game 1: Tebak Tokoh / Peristiwa' : 'Game 2: Susun Kronologi' }}
            </dd>

            @if ($gameItem->game_type === 'kronologi')
                <dt class="col-sm-3">Urutan Kronologi</dt>
                <dd class="col-sm-9"><span class="badge bg-pastify-primary">#{{ $gameItem->order_no }}</span></dd>
            @endif

            <dt class="col-sm-3">Jawaban / Judul</dt>
            <dd class="col-sm-9 fw-bold">{{ $gameItem->answer }}</dd>

            <dt class="col-sm-3">Petunjuk</dt>
            <dd class="col-sm-9">{{ $gameItem->clue_text }}</dd>

            @if ($gameItem->image_url)
                <dt class="col-sm-3">Gambar Petunjuk</dt>
                <dd class="col-sm-9">
                    <img src="{{ asset('storage/' . $gameItem->image_url) }}" alt="{{ $gameItem->answer }}" class="img-fluid rounded border" style="max-height: 260px;">
                </dd>
            @endif
        </dl>
    </div>
</div>
@endsection
