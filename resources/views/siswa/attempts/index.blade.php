@extends('layouts.app')

@section('title', 'Riwayat Nilai Kuis | Pastify')
@section('page_title', 'Riwayat Nilai Kuis')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <span><i class="bi bi-clock-history me-1"></i> Riwayat Pengerjaan Kuis Anda</span>
        <a href="{{ route('siswa.quizzes.index') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-pencil-square me-1"></i> Kerjakan Kuis Lain
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="attemptsTable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Judul Kuis</th>
                        <th>Bab</th>
                        <th>Nilai</th>
                        <th>Waktu Selesai</th>
                        <th style="width: 150px;">Aksi</th>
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
        $('#attemptsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('siswa.attempts.index') }}",
            language: window.pastifyDataTableLanguage,
            order: [[4, 'desc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'quiz_title', name: 'quiz_title', orderable: false },
                { data: 'chapter_title', name: 'chapter_title', orderable: false, searchable: false },
                { data: 'score', name: 'score' },
                { data: 'finished_at', name: 'finished_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });
</script>
@endpush
