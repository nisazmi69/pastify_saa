@extends('layouts.app')

@section('title', 'Kelola Kuis | Pastify')
@section('page_title', 'Kelola Kuis')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <span><i class="bi bi-ui-checks-grid me-1"></i> Daftar Kuis</span>
        <a href="{{ route('guru.quizzes.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kuis
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="quizzesTable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Bab</th>
                        <th>Judul Kuis</th>
                        <th>Durasi</th>
                        <th>Jumlah Soal</th>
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
        $('#quizzesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('guru.quizzes.index') }}",
            language: window.pastifyDataTableLanguage,
            order: [[2, 'asc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'chapter_title', name: 'chapter_title', orderable: false },
                { data: 'title', name: 'title' },
                { data: 'duration_min', name: 'duration_min' },
                { data: 'questions_count', name: 'questions_count', searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });
</script>
@endpush
