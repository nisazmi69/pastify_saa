@extends('layouts.app')

@section('title', 'Data Kelas | Pastify')
@section('page_title', 'Data Kelas')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <span><i class="bi bi-building me-1"></i> Daftar Kelas</span>
        <a href="{{ route('guru.classes.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kelas
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="classesTable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Kelas</th>
                        <th>Tahun Ajaran</th>
                        <th>Jumlah Siswa</th>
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
        $('#classesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('guru.classes.index') }}",
            language: window.pastifyDataTableLanguage,
            order: [[1, 'asc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'academic_year', name: 'academic_year' },
                { data: 'users_count', name: 'users_count', searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });
</script>
@endpush
