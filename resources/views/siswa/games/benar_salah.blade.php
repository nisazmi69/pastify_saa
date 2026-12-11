@extends('layouts.app')

@section('title', 'Game Benar atau Salah Cepat | Pastify')
@section('page_title', 'Benar atau Salah Cepat')

@section('content')
<div class="card mb-4 bg-pastify-parchment">
    <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="badge bg-pastify-primary">Bab {{ $chapter->order }}: {{ $chapter->title }}</span>
            <div class="small text-muted mt-1">
                Tentukan apakah pernyataan sejarah berikut <strong>Benar</strong> atau <strong>Salah</strong> sebelum waktu habis! Setiap jawaban benar bernilai <strong>10 poin</strong> + bonus kecepatan.
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="small fw-semibold">Sisa Waktu:</span>
            <span id="bsTimerDisplay" class="badge bg-pastify-primary fs-5 px-3 py-2 font-monospace">--:--</span>
            <a href="{{ route('siswa.games.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Keluar
            </a>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('siswa.games.benar_salah.submit', $chapter) }}" id="benarSalahForm">
    @csrf
    <input type="hidden" name="remaining_seconds" id="remainingSecondsInput" value="{{ (int) $durationSeconds }}">

    @foreach ($items as $idx => $item)
        <input type="hidden" name="answers[{{ $item->id }}]" id="bsAnswer_{{ $item->id }}" value="">
        <div class="card shadow-sm bs-step {{ $idx === 0 ? '' : 'd-none' }}" data-index="{{ $idx }}" data-item-id="{{ $item->id }}">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span class="fw-bold">Pernyataan {{ $idx + 1 }} dari {{ $items->count() }}</span>
                <span class="badge bg-pastify-parchment text-dark border">{{ round((($idx + 1) / $items->count()) * 100) }}%</span>
            </div>
            <div class="card-body p-4 p-md-5 text-center">
                <p class="fs-4 fw-semibold font-serif-history mb-4">{{ $item->clue_text }}</p>

                <div class="row g-3 justify-content-center">
                    <div class="col-12 col-sm-5 col-md-4">
                        <button type="button" class="btn btn-success btn-lg w-100 py-3 fw-bold btn-bs-choice" data-choice="Benar">
                            <i class="bi bi-check-circle-fill me-1"></i> BENAR
                        </button>
                    </div>
                    <div class="col-12 col-sm-5 col-md-4">
                        <button type="button" class="btn btn-danger btn-lg w-100 py-3 fw-bold btn-bs-choice" data-choice="Salah">
                            <i class="bi bi-x-circle-fill me-1"></i> SALAH
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</form>
@endsection

@push('scripts')
<script>
    (function () {
        let remainingSeconds = {{ (int) $durationSeconds }};
        const steps = Array.from(document.querySelectorAll('.bs-step'));
        const timerDisplay = document.getElementById('bsTimerDisplay');
        const remainingInput = document.getElementById('remainingSecondsInput');
        const form = document.getElementById('benarSalahForm');
        let currentIndex = 0;
        let submitted = false;

        function formatTime(totalSeconds) {
            const mins = Math.floor(totalSeconds / 60);
            const secs = totalSeconds % 60;
            return String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
        }

        function submitNow() {
            if (submitted) {
                return;
            }
            submitted = true;
            if (remainingInput) {
                remainingInput.value = Math.max(0, remainingSeconds);
            }
            form.submit();
        }

        function tickTimer() {
            timerDisplay.textContent = formatTime(Math.max(0, remainingSeconds));
            if (remainingSeconds <= 10) {
                timerDisplay.classList.remove('bg-pastify-primary');
                timerDisplay.classList.add('bg-danger');
            }
            if (remainingSeconds <= 0) {
                submitNow();
                return;
            }
            remainingSeconds--;
        }

        steps.forEach(function (stepEl) {
            stepEl.querySelectorAll('.btn-bs-choice').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (submitted) {
                        return;
                    }
                    const itemId = stepEl.getAttribute('data-item-id');
                    const input = document.getElementById('bsAnswer_' + itemId);
                    if (input) {
                        input.value = btn.getAttribute('data-choice');
                    }

                    stepEl.classList.add('d-none');
                    currentIndex++;
                    if (currentIndex < steps.length) {
                        steps[currentIndex].classList.remove('d-none');
                    } else {
                        submitNow();
                    }
                });
            });
        });

        tickTimer();
        setInterval(tickTimer, 1000);
    })();
</script>
@endpush
