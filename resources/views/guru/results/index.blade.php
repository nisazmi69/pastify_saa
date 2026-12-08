@extends('layouts.app')

@section('title', 'Hasil Kuis & Export | Pastify')
@section('page_title', 'Hasil Kuis Siswa & Export')

@section('content')
<div class="card mb-4">
    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><i class="bi bi-funnel me-1"></i> Filter & Pengurutan Nilai</span>
        <div class="d-flex flex-wrap gap-2">
            <a id="btnExportExcel" href="{{ route('guru.results.export.excel') }}" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel (.xlsx)
            </a>
            <a id="btnExportPdf" href="{{ route('guru.results.export.pdf') }}" class="btn btn-danger btn-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>
    <div class="card-body">
        <form id="filterForm" class="row g-3">
            <div class="col-12 col-md-4 col-lg-3">
                <label for="filter_chapter_id" class="form-label small fw-semibold">Bab</label>
                <select id="filter_chapter_id" name="chapter_id" class="form-select">
                    <option value="">Semua Bab</option>
                    @foreach ($chapters as $chapter)
                        <option value="{{ $chapter->id }}" {{ ($filters['chapter_id'] ?? '') == $chapter->id ? 'selected' : '' }}>
                            Bab {{ $chapter->order }}: {{ $chapter->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <label for="filter_quiz_id" class="form-label small fw-semibold">Kuis</label>
                <select id="filter_quiz_id" name="quiz_id" class="form-select">
                    <option value="">Semua Kuis</option>
                    @foreach ($quizzes as $quiz)
                        <option value="{{ $quiz->id }}" {{ ($filters['quiz_id'] ?? '') == $quiz->id ? 'selected' : '' }}>
                            {{ $quiz->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <label for="filter_class_id" class="form-label small fw-semibold">Kelas</label>
                <select id="filter_class_id" name="class_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" {{ ($filters['class_id'] ?? '') == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <label for="filter_user_id" class="form-label small fw-semibold">Siswa</label>
                <select id="filter_user_id" name="user_id" class="form-select">
                    <option value="">Semua Siswa</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" {{ ($filters['user_id'] ?? '') == $student->id ? 'selected' : '' }}>
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <label for="filter_date_from" class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" id="filter_date_from" name="date_from" class="form-control" value="{{ $filters['date_from'] ?? '' }}">
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <label for="filter_date_to" class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" id="filter_date_to" name="date_to" class="form-control" value="{{ $filters['date_to'] ?? '' }}">
            </div>

            <div class="col-12 col-md-4 col-lg-4">
                <label for="filter_sort_by" class="form-label small fw-semibold">Urutkan Berdasarkan</label>
                <select id="filter_sort_by" name="sort_by" class="form-select">
                    <option value="date_desc" {{ ($filters['sort_by'] ?? 'date_desc') === 'date_desc' ? 'selected' : '' }}>Tanggal Terbaru</option>
                    <option value="date_asc" {{ ($filters['sort_by'] ?? '') === 'date_asc' ? 'selected' : '' }}>Tanggal Terlama</option>
                    <option value="score_desc" {{ ($filters['sort_by'] ?? '') === 'score_desc' ? 'selected' : '' }}>Nilai Tertinggi</option>
                    <option value="score_asc" {{ ($filters['sort_by'] ?? '') === 'score_asc' ? 'selected' : '' }}>Nilai Terendah</option>
                    <option value="name_asc" {{ ($filters['sort_by'] ?? '') === 'name_asc' ? 'selected' : '' }}>Nama Siswa (A–Z)</option>
                    <option value="name_desc" {{ ($filters['sort_by'] ?? '') === 'name_desc' ? 'selected' : '' }}>Nama Siswa (Z–A)</option>
                </select>
            </div>

            <div class="col-12 col-md-2 col-lg-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
                <button type="button" id="btnResetFilter" class="btn btn-outline-secondary">
                    Reset
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header py-3">
        <i class="bi bi-clipboard-data me-1"></i> Rekap Seluruh Percobaan Kuis Siswa
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="resultsTable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Bab</th>
                        <th>Judul Kuis</th>
                        <th>Nilai</th>
                        <th>Waktu Selesai</th>
                        <th style="width: 110px;">Aksi</th>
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
        const excelBaseUrl = "{{ route('guru.results.export.excel') }}";
        const pdfBaseUrl = "{{ route('guru.results.export.pdf') }}";

        function getFilterParams() {
            return {
                chapter_id: $('#filter_chapter_id').val(),
                quiz_id: $('#filter_quiz_id').val(),
                class_id: $('#filter_class_id').val(),
                user_id: $('#filter_user_id').val(),
                date_from: $('#filter_date_from').val(),
                date_to: $('#filter_date_to').val(),
                sort_by: $('#filter_sort_by').val()
            };
        }

        function updateExportLinks() {
            const params = new URLSearchParams();
            const values = getFilterParams();
            Object.keys(values).forEach(function (key) {
                if (values[key]) {
                    params.append(key, values[key]);
                }
            });
            const qs = params.toString();
            $('#btnExportExcel').attr('href', qs ? excelBaseUrl + '?' + qs : excelBaseUrl);
            $('#btnExportPdf').attr('href', qs ? pdfBaseUrl + '?' + qs : pdfBaseUrl);
        }

        const table = $('#resultsTable').DataTable({
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: "{{ route('guru.results.index') }}",
                data: function (d) {
                    Object.assign(d, getFilterParams());
                }
            },
            language: window.pastifyDataTableLanguage,
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'student_name', name: 'student_name' },
                { data: 'class_name', name: 'class_name', orderable: false, searchable: false },
                { data: 'chapter_title', name: 'chapter_title', orderable: false, searchable: false },
                { data: 'quiz_title', name: 'quiz_title', orderable: false },
                { data: 'score', name: 'score' },
                { data: 'finished_at', name: 'finished_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });

        $('#filterForm').on('submit', function (e) {
            e.preventDefault();
            updateExportLinks();
            table.order([]).draw();
        });

        $('#filter_sort_by').on('change', function () {
            updateExportLinks();
            table.order([]).draw();
        });

        $('#btnResetFilter').on('click', function () {
            $('#filterForm')[0].reset();
            $('#filter_sort_by').val('date_desc');
            updateExportLinks();
            table.order([]).draw();
        });

        updateExportLinks();
    });
</script>
@endpush
