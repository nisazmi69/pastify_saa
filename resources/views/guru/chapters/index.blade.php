@extends('layouts.app')

@section('title', 'Data Bab | Pastify')
@section('page_title', 'Data Bab')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <span><i class="bi bi-journal-bookmark me-1"></i> Daftar Bab Sejarah Indonesia XI</span>
        <a href="{{ route('guru.chapters.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-lg me-1"></i> Tambah Bab
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="chaptersTable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 80px;">Urutan</th>
                        <th>Judul Bab</th>
                        <th>Materi</th>
                        <th>Kuis</th>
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
        $('#chaptersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('guru.chapters.index') }}",
            language: window.pastifyDataTableLanguage,
            order: [[1, 'asc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'order', name: 'order' },
                { data: 'title', name: 'title' },
                { data: 'materials_count', name: 'materials_count', searchable: false },
                { data: 'quizzes_count', name: 'quizzes_count', searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });
</script>
@endpush
