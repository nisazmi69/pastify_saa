@extends('layouts.app')

@section('title', 'Game Susun Kata | Pastify')
@section('page_title', 'Susun Kata Sejarah')

@section('content')
<div class="card mb-4 bg-pastify-parchment">
    <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="badge bg-pastify-primary">Bab {{ $chapter->order }}: {{ $chapter->title }}</span>
            <div class="small text-muted mt-1">
                Klik huruf-huruf acak untuk menyusun nama tokoh atau istilah sejarah yang tepat. Setiap jawaban benar bernilai <strong>10 poin</strong>.
            </div>
        </div>
        <a href="{{ route('siswa.games.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<form method="POST" action="{{ route('siswa.games.susun_kata.submit', $chapter) }}">
    @csrf

    <div class="row g-3">
        @foreach ($preparedItems as $idx => $entry)
            @php
                $item = $entry['item'];
                $letters = $entry['letters'];
            @endphp
            <div class="col-12">
                <div class="card word-scramble-card">
                    <div class="card-header py-2 d-flex justify-content-between align-items-center">
                        <span>Kata {{ $idx + 1 }} dari {{ $preparedItems->count() }}</span>
                        <span class="small text-muted">{{ $entry['word_length'] }} huruf</span>
                    </div>
                    <div class="card-body p-4">
                        <p class="fs-5 fw-semibold mb-3">{{ $item->clue_text }}</p>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Susunan Jawaban Anda:</label>
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <input
                                    type="text"
                                    class="form-control form-control-lg font-monospace fw-bold text-uppercase word-answer-input"
                                    style="max-width: 340px; letter-spacing: 0.15em;"
                                    name="answers[{{ $item->id }}]"
                                    placeholder="Klik huruf di bawah..."
                                    readonly
                                >
                                <button type="button" class="btn btn-outline-secondary btn-undo-letter" title="Hapus 1 huruf terakhir">
                                    <i class="bi bi-backspace"></i>
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-reset-word">
                                    Reset
                                </button>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($letters as $lIdx => $letter)
                                <button
                                    type="button"
                                    class="btn btn-outline-primary btn-lg fw-bold font-monospace px-3 btn-letter-tile"
                                    data-letter="{{ $letter }}"
                                    data-tile-index="{{ $lIdx }}"
                                >
                                    {{ $letter }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card mt-4">
        <div class="card-body p-3 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary btn-lg px-4">
                <i class="bi bi-check-circle me-1"></i> Cek Jawaban &amp; Simpan Skor
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        document.querySelectorAll('.word-scramble-card').forEach(function (card) {
            const input = card.querySelector('.word-answer-input');
            const tiles = Array.from(card.querySelectorAll('.btn-letter-tile'));
            const undoBtn = card.querySelector('.btn-undo-letter');
            const resetBtn = card.querySelector('.btn-reset-word');
            let history = [];

            function refreshInput() {
                input.value = history.map(function (tile) {
                    return tile.getAttribute('data-letter');
                }).join('');
            }

            tiles.forEach(function (tile) {
                tile.addEventListener('click', function () {
                    if (tile.disabled) {
                        return;
                    }
                    tile.disabled = true;
                    tile.classList.remove('btn-outline-primary');
                    tile.classList.add('btn-secondary', 'opacity-50');
                    history.push(tile);
                    refreshInput();
                });
            });

            if (undoBtn) {
                undoBtn.addEventListener('click', function () {
                    const lastTile = history.pop();
                    if (!lastTile) {
                        return;
                    }
                    lastTile.disabled = false;
                    lastTile.classList.remove('btn-secondary', 'opacity-50');
                    lastTile.classList.add('btn-outline-primary');
                    refreshInput();
                });
            }

            if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                    while (history.length > 0) {
                        const tile = history.pop();
                        tile.disabled = false;
                        tile.classList.remove('btn-secondary', 'opacity-50');
                        tile.classList.add('btn-outline-primary');
                    }
                    refreshInput();
                });
            }
        });
    })();
</script>
@endpush
