@extends('layouts.app')

@section('title', 'Detail Kuis & Soal | Pastify')
@section('page_title', 'Detail Kuis & Kelola Soal')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-8">
        <div class="card h-100">
            <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span><i class="bi bi-info-circle me-1"></i> Informasi Kuis</span>
                <div class="d-flex gap-2">
                    <a href="{{ route('guru.quizzes.edit', $quiz) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-pencil me-1"></i> Ubah Kuis
                    </a>
                    <a href="{{ route('guru.quizzes.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <h2 class="h4 fw-bold font-serif-history mb-2">{{ $quiz->title }}</h2>
                <div class="d-flex flex-wrap gap-3 text-muted small">
                    <span><i class="bi bi-journal-bookmark me-1"></i> Bab {{ $quiz->chapter?->order }}: {{ $quiz->chapter?->title }}</span>
                    <span><i class="bi bi-clock me-1"></i> Durasi: {{ $quiz->duration_min }} menit</span>
                    <span><i class="bi bi-list-check me-1"></i> Total Soal: {{ $quiz->questions_count }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        @include('partials.qr-card', [
            'qrTitle' => 'QR Code Akses Kuis',
            'qrSvg' => $qrSvg,
            'qrUrl' => $qrUrl,
            'downloadRoute' => route('guru.quizzes.qr-download', $quiz),
        ])
    </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <span><i class="bi bi-question-circle me-1"></i> Daftar Soal Pilihan Ganda (A–E)</span>
        <a href="{{ route('guru.quizzes.questions.create', $quiz) }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-lg me-1"></i> Tambah Soal
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="questionsTable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Pertanyaan</th>
                        <th style="width: 90px;">Kunci</th>
                        <th style="width: 230px;">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#questionsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('guru.quizzes.show', $quiz) }}",
            language: window.pastifyDataTableLanguage,
            order: [[1, 'asc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'question_text', name: 'question_text' },
                { data: 'correct_answer', name: 'correct_answer' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });
</script>
@endpush
