@extends('layouts.app')

@section('title', 'Materi Pembelajaran | Pastify')
@section('page_title', 'Materi Pembelajaran')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <span><i class="bi bi-file-earmark-richtext me-1"></i> Daftar Materi Pembelajaran</span>
        <a href="{{ route('guru.materials.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-lg me-1"></i> Tambah Materi
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="materialsTable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Bab</th>
                        <th>Judul Materi</th>
                        <th>Status</th>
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
        $('#materialsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('guru.materials.index') }}",
            language: window.pastifyDataTableLanguage,
            order: [[2, 'asc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'chapter_title', name: 'chapter_title', orderable: false },
                { data: 'title', name: 'title' },
                { data: 'status', name: 'status' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });
</script>
@endpush
