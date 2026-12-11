@extends('layouts.app')

@section('title', 'Game Kartu Memori | Pastify')
@section('page_title', 'Kartu Memori: Tokoh & Peristiwa')

@section('content')
<div class="card mb-4 bg-pastify-parchment">
    <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="badge bg-pastify-primary">Bab {{ $chapter->order }}: {{ $chapter->title }}</span>
            <div class="small text-muted mt-1">
                Klik 2 kartu untuk mencocokkan <strong>Tokoh</strong> dengan <strong>Peristiwa/Organisasinya</strong>. Setiap pasangan benar bernilai <strong>10 poin</strong> (+10 bonus jika langkah &le; {{ $items->count() + 3 }}).
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-white text-dark border px-3 py-2">
                Cocok: <strong id="matchedCounter">0</strong> / {{ $items->count() }}
            </span>
            <span class="badge bg-white text-dark border px-3 py-2">
                Langkah: <strong id="movesCounter">0</strong>
            </span>
            <a href="{{ route('siswa.games.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('siswa.games.memori.submit', $chapter) }}" id="memoriForm">
    @csrf
    <input type="hidden" name="moves" id="movesInput" value="0">
    <div id="matchedInputs"></div>

    <div class="row g-3 mb-4" id="memoryGrid">
        @foreach ($cards as $card)
            <div class="col-6 col-md-4 col-lg-3">
                <button
                    type="button"
                    class="btn w-100 h-100 p-3 text-center border rounded-3 memory-card bg-pastify-parchment shadow-sm d-flex flex-column justify-content-center align-items-center"
                    style="min-height: 135px; transition: transform 0.15s ease, background-color 0.2s ease;"
                    data-uid="{{ $card['uid'] }}"
                    data-pair-id="{{ $card['pair_id'] }}"
                    data-side="{{ $card['side'] }}"
                    data-text="{{ $card['text'] }}"
                >
                    <div class="card-back">
                        <i class="bi bi-question-diamond fs-2 text-pastify-primary"></i>
                        <div class="small fw-semibold text-muted mt-1">Buka Kartu</div>
                    </div>
                    <div class="card-front d-none">
                        <span class="badge {{ $card['side'] === 'Tokoh' ? 'bg-pastify-primary' : 'bg-warning text-dark' }} mb-2">
                            {{ $card['side'] }}
                        </span>
                        <div class="small fw-bold text-dark">{{ $card['text'] }}</div>
                    </div>
                </button>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span id="memoriStatusText" class="small text-muted">Cocokkan seluruh {{ $items->count() }} pasangan kartu untuk nilai maksimal.</span>
            <button type="submit" id="submitMemoriBtn" class="btn btn-primary btn-lg px-4">
                <i class="bi bi-check-circle me-1"></i> Selesai &amp; Simpan Skor
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        const totalPairs = {{ $items->count() }};
        const grid = document.getElementById('memoryGrid');
        const matchedCounter = document.getElementById('matchedCounter');
        const movesCounter = document.getElementById('movesCounter');
        const movesInput = document.getElementById('movesInput');
        const matchedInputs = document.getElementById('matchedInputs');
        const statusText = document.getElementById('memoriStatusText');

        let firstCard = null;
        let lockBoard = false;
        let moves = 0;
        let matchedCount = 0;

        function setCardFace(cardEl, showFront) {
            const back = cardEl.querySelector('.card-back');
            const front = cardEl.querySelector('.card-front');
            if (showFront) {
                back.classList.add('d-none');
                front.classList.remove('d-none');
                cardEl.classList.remove('bg-pastify-parchment');
                cardEl.classList.add('bg-white', 'border-primary');
            } else {
                front.classList.add('d-none');
                back.classList.remove('d-none');
                cardEl.classList.remove('bg-white', 'border-primary');
                cardEl.classList.add('bg-pastify-parchment');
            }
        }

        if (grid) {
            grid.addEventListener('click', function (event) {
                const card = event.target.closest('.memory-card');
                if (!card || lockBoard || card.dataset.matched === '1' || card === firstCard) {
                    return;
                }

                setCardFace(card, true);

                if (!firstCard) {
                    firstCard = card;
                    return;
                }

                moves++;
                movesCounter.textContent = moves;
                movesInput.value = moves;

                const isMatch = firstCard.dataset.pairId === card.dataset.pairId
                    && firstCard.dataset.uid !== card.dataset.uid;

                if (isMatch) {
                    firstCard.dataset.matched = '1';
                    card.dataset.matched = '1';
                    [firstCard, card].forEach(function (el) {
                        el.classList.remove('bg-white', 'border-primary');
                        el.classList.add('bg-success-subtle', 'border-success');
                    });

                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'matched_ids[]';
                    hidden.value = card.dataset.pairId;
                    matchedInputs.appendChild(hidden);

                    matchedCount++;
                    matchedCounter.textContent = matchedCount;
                    firstCard = null;

                    if (matchedCount === totalPairs && statusText) {
                        statusText.innerHTML = '<strong class="text-success">Semua pasangan cocok! Klik Simpan Skor untuk melihat nilai akhir.</strong>';
                    }
                } else {
                    lockBoard = true;
                    const prev = firstCard;
                    setTimeout(function () {
                        setCardFace(prev, false);
                        setCardFace(card, false);
                        firstCard = null;
                        lockBoard = false;
                    }, 750);
                }
            });
        }
    })();
</script>
@endpush
