@extends('layouts.app')

@section('title', 'Game Tebak Tokoh/Peristiwa | Pastify')
@section('page_title', 'Tebak Tokoh / Peristiwa')

@section('content')
<div class="card mb-4 bg-pastify-parchment">
    <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="badge bg-pastify-primary">Bab {{ $chapter->order }}: {{ $chapter->title }}</span>
            <div class="small text-muted mt-1">Isi nama tokoh atau peristiwa sesuai petunjuk. Setiap jawaban benar bernilai <strong>10 poin</strong>.</div>
        </div>
        <a href="{{ route('siswa.games.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<form method="POST" action="{{ route('siswa.games.tebak.submit', $chapter) }}">
    @csrf

    <div class="row g-3">
        @foreach ($items as $idx => $item)
            <div class="col-12">
                <div class="card">
                    <div class="card-header py-2">Kartu {{ $idx + 1 }} dari {{ $items->count() }}</div>
                    <div class="card-body p-4">
                        <div class="row g-3 align-items-center">
                            @if ($item->image_url)
                                <div class="col-12 col-md-4 text-center">
                                    <img src="{{ asset('storage/' . $item->image_url) }}" alt="Petunjuk" class="img-fluid rounded border" style="max-height: 220px;">
                                </div>
                            @endif
                            <div class="col-12 {{ $item->image_url ? 'col-md-8' : '' }}">
                                <p class="fs-5 fw-semibold mb-3">{{ $item->clue_text }}</p>
                                <label for="answer_{{ $item->id }}" class="form-label fw-semibold small text-muted">Jawaban Anda:</label>
                                <input
                                    type="text"
                                    class="form-control form-control-lg"
                                    id="answer_{{ $item->id }}"
                                    name="answers[{{ $item->id }}]"
                                    placeholder="Ketik nama tokoh atau peristiwa..."
                                    autocomplete="off"
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card mt-4">
        <div class="card-body p-3 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary btn-lg px-4">
                <i class="bi bi-check-circle me-1"></i> Cek Jawaban & Simpan Skor
            </button>
        </div>
    </div>
</form>
@endsection
