@extends('layouts.app')

@section('title', 'Game Tebak Petunjuk Bertahap | Pastify')
@section('page_title', 'Tebak Petunjuk Bertahap')

@section('content')
<div class="card mb-4 bg-pastify-parchment">
    <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="badge bg-pastify-primary">Bab {{ $chapter->order }}: {{ $chapter->title }}</span>
            <div class="small text-muted mt-1">
                Petunjuk dibuka satu per satu. Makin sedikit petunjuk yang kamu buka, makin tinggi poinnya (<strong>30 poin</strong> jika 1 petunjuk, <strong>20 poin</strong> jika 2 petunjuk, <strong>10 poin</strong> jika 3 petunjuk)!
            </div>
        </div>
        <a href="{{ route('siswa.games.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<form method="POST" action="{{ route('siswa.games.petunjuk_bertahap.submit', $chapter) }}">
    @csrf

    <div class="row g-3">
        @foreach ($items as $idx => $item)
            @php
                $steps = $item->clue_steps;
                $maxSteps = count($steps);
                $maxPoints = $maxSteps * 10;
            @endphp
            <div class="col-12">
                <div class="card clue-question-card" data-max-steps="{{ $maxSteps }}">
                    <div class="card-header py-2 d-flex justify-content-between align-items-center">
                        <span>Soal {{ $idx + 1 }} dari {{ $items->count() }}</span>
                        <span class="badge bg-success potential-points-badge">Potensi: {{ $maxPoints }} poin</span>
                    </div>
                    <div class="card-body p-4">
                        <input type="hidden" name="clues_used[{{ $item->id }}]" class="clues-used-input" value="1">

                        <div class="d-grid gap-2 mb-3">
                            @foreach ($steps as $sIdx => $stepText)
                                <div class="p-3 rounded border bg-pastify-parchment clue-step-box {{ $sIdx === 0 ? '' : 'd-none' }}" data-step-index="{{ $sIdx }}">
                                    <span class="badge bg-pastify-primary me-2">Petunjuk {{ $sIdx + 1 }}</span>
                                    <span>{{ $stepText }}</span>
                                </div>
                            @endforeach
                        </div>

                        @if ($maxSteps > 1)
                            <div class="mb-3">
                                <button type="button" class="btn btn-outline-primary btn-sm btn-reveal-clue">
                                    <i class="bi bi-eye me-1"></i> Buka Petunjuk Berikutnya
                                </button>
                            </div>
                        @endif

                        <label for="answer_{{ $item->id }}" class="form-label fw-semibold small text-muted">Jawaban Anda:</label>
                        <input
                            type="text"
                            class="form-control form-control-lg"
                            id="answer_{{ $item->id }}"
                            name="answers[{{ $item->id }}]"
                            placeholder="Ketik nama tokoh, kebijakan, atau peristiwa..."
                            autocomplete="off"
                        >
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
        document.querySelectorAll('.clue-question-card').forEach(function (card) {
            const revealBtn = card.querySelector('.btn-reveal-clue');
            const usedInput = card.querySelector('.clues-used-input');
            const pointsBadge = card.querySelector('.potential-points-badge');
            const stepBoxes = Array.from(card.querySelectorAll('.clue-step-box'));
            const maxSteps = stepBoxes.length;
            let currentRevealed = 1;

            if (!revealBtn) {
                return;
            }

            revealBtn.addEventListener('click', function () {
                if (currentRevealed >= maxSteps) {
                    return;
                }

                const nextBox = stepBoxes[currentRevealed];
                if (nextBox) {
                    nextBox.classList.remove('d-none');
                }
                currentRevealed++;

                if (usedInput) {
                    usedInput.value = currentRevealed;
                }

                const potentialPoints = Math.max(10, (maxSteps + 1 - currentRevealed) * 10);
                if (pointsBadge) {
                    pointsBadge.textContent = 'Potensi: ' + potentialPoints + ' poin';
                    if (potentialPoints <= 10) {
                        pointsBadge.classList.remove('bg-success');
                        pointsBadge.classList.add('bg-warning', 'text-dark');
                    }
                }

                if (currentRevealed >= maxSteps) {
                    revealBtn.style.display = 'none';
                }
            });
        });
    })();
</script>
@endpush
