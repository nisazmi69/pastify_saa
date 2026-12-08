@extends('layouts.app')

@section('title', 'Dashboard Guru | Pastify')
@section('page_title', 'Dashboard Guru')

@section('content')
<div class="card mb-4 bg-pastify-parchment">
    <div class="card-body p-4">
        <h2 class="h4 fw-bold font-serif-history mb-1">Selamat Datang, {{ auth()->user()->name }}</h2>
        <p class="text-muted mb-0">Ringkasan pembelajaran Sejarah Indonesia Kelas XI (Kurikulum Merdeka Fase F).</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="bi bi-people me-1"></i> Jumlah Siswa</div>
                <div class="fs-2 fw-bold text-pastify-primary">{{ $totalSiswa }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="bi bi-file-earmark-richtext me-1"></i> Jumlah Materi</div>
                <div class="fs-2 fw-bold text-pastify-primary">{{ $totalMateri }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="bi bi-ui-checks-grid me-1"></i> Jumlah Kuis</div>
                <div class="fs-2 fw-bold text-pastify-primary">{{ $totalKuis }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="bi bi-award me-1"></i> Rata-rata Nilai</div>
                <div class="fs-2 fw-bold text-pastify-primary">{{ $rataNilaiKeseluruhan }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-1"></i> 5 Hasil Kuis Terbaru</span>
        <a href="{{ route('guru.results.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="latestResultsTable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Kuis</th>
                        <th>Nilai</th>
                        <th>Waktu Selesai</th>
                        <th style="width: 100px;">Aksi</th>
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
        $('#latestResultsTable').DataTable({
            processing: true,
            serverSide: true,
            paging: false,
            searching: false,
            info: false,
            ordering: false,
            ajax: "{{ route('guru.dashboard') }}",
            language: window.pastifyDataTableLanguage,
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                { data: 'student_name', name: 'student_name' },
                { data: 'class_name', name: 'class_name' },
                { data: 'quiz_title', name: 'quiz_title' },
                { data: 'score', name: 'score' },
                { data: 'finished_at', name: 'finished_at' },
                { data: 'action', name: 'action' }
            ]
        });
    });
</script>
@endpush
