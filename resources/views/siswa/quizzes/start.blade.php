@extends('layouts.app')

@section('title', 'Kerjakan Kuis: ' . $quiz->title . ' | Pastify')
@section('page_title', $quiz->title)

@section('content')
{{-- Bar Timer Mengambang --}}
<div class="card mb-4 sticky-top shadow-sm" style="top: 10px; z-index: 1020;">
    <div class="card-body py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2 bg-pastify-parchment rounded">
        <div>
            <span class="fw-bold text-pastify-primary">Bab {{ $quiz->chapter?->order }}</span>
            <span class="text-muted small d-none d-sm-inline">&bull; {{ $preparedQuestions->count() }} Soal</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="small fw-semibold">Sisa Waktu:</span>
            <span id="quizTimerDisplay" class="badge bg-pastify-primary fs-5 px-3 py-2 font-monospace">--:--</span>
        </div>
    </div>
</div>

<form id="quizForm" method="POST" action="{{ route('siswa.quizzes.submit', $quiz) }}">
    @csrf

    @foreach ($preparedQuestions as $index => $item)
        @php
            $question = $item['question'];
            $options = $item['options'];
        @endphp
        <div class="card mb-3">
            <div class="card-header py-2 d-flex justify-content-between align-items-center">
                <span>Soal {{ $index + 1 }} dari {{ $preparedQuestions->count() }}</span>
            </div>
            <div class="card-body p-3 p-md-4">
                <p class="fs-5 fw-semibold mb-3">{{ $question->question_text }}</p>

                <div class="d-grid gap-2">
                    @foreach ($options as $optIdx => $option)
                        @php
                            $inputId = "q_{$question->id}_{$option['key']}";
                        @endphp
                        <label for="{{ $inputId }}" class="border rounded p-3 d-flex align-items-start gap-2 bg-white quiz-option-label" style="cursor: pointer;">
                            <input
                                class="form-check-input mt-1 flex-shrink-0"
                                type="radio"
                                name="answers[{{ $question->id }}]"
                                id="{{ $inputId }}"
                                value="{{ $option['key'] }}"
                            >
                            <span>{{ $option['text'] }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach

    <div class="card mt-4">
        <div class="card-body p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <span class="text-muted small">Pastikan seluruh soal sudah diperiksa sebelum dikirim.</span>
            <button type="submit" id="submitQuizBtn" class="btn btn-primary btn-lg px-4">
                <i class="bi bi-send-check me-1"></i> Kumpulkan Jawaban
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        let remainingSeconds = {{ (int) $durationSeconds }};
        const timerDisplay = document.getElementById('quizTimerDisplay');
        const quizForm = document.getElementById('quizForm');
        const submitBtn = document.getElementById('submitQuizBtn');
        let submitted = false;

        function formatTime(totalSeconds) {
            const minutes = Math.floor(totalSeconds / 60);
            const seconds = totalSeconds % 60;
            return String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
        }

        function updateTimer() {
            timerDisplay.textContent = formatTime(Math.max(0, remainingSeconds));

            if (remainingSeconds <= 60) {
                timerDisplay.classList.remove('bg-pastify-primary');
                timerDisplay.classList.add('bg-danger');
            }

            if (remainingSeconds <= 0 && !submitted) {
                submitted = true;
                timerDisplay.textContent = 'Waktu Habis!';
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengirim Otomatis...';
                }
                quizForm.submit();
                return;
            }

            remainingSeconds--;
        }

        if (quizForm) {
            quizForm.addEventListener('submit', function () {
                if (submitted) {
                    return;
                }
                submitted = true;
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan Jawaban...';
                }
            });
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    })();
</script>
@endpush
