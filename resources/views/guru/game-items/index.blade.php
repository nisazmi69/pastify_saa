@extends('layouts.app')

@section('title', 'Kelola Item Game | Pastify')
@section('page_title', 'Kelola Item Game')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <span><i class="bi bi-controller me-1"></i> Daftar Item Game Edukasi</span>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <select id="filterGameType" class="form-select form-select-sm" style="width: auto;">
                <option value="">Semua Jenis Game</option>
                @foreach (\App\Models\GameItem::modeOptions() as $typeKey => $typeLabel)
                    <option value="{{ $typeKey }}">{{ $typeLabel }}</option>
                @endforeach
            </select>
            <a href="{{ route('guru.game-items.create') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-plus-lg me-1"></i> Tambah Item Game
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="gameItemsTable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Bab</th>
                        <th>Jenis</th>
                        <th>Petunjuk</th>
                        <th>Jawaban</th>
                        <th>Urutan</th>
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
        const table = $('#gameItemsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('guru.game-items.index') }}",
                data: function (d) {
                    d.game_type = $('#filterGameType').val();
                }
            },
            language: window.pastifyDataTableLanguage,
            order: [[1, 'asc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'chapter_title', name: 'chapter_title', orderable: false },
                { data: 'game_type', name: 'game_type' },
                { data: 'clue_text', name: 'clue_text' },
                { data: 'answer', name: 'answer' },
                { data: 'order_no', name: 'order_no' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });

        $('#filterGameType').on('change', function () {
            table.draw();
        });
    });
</script>
@endpush
