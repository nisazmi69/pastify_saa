@extends('layouts.app')

@section('title', 'Dashboard Siswa | Pastify')
@section('page_title', 'Dashboard Siswa')

@section('content')
<div class="card mb-4 bg-pastify-parchment">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="h4 fw-bold font-serif-history mb-1">Halo, {{ $user->name }}!</h2>
            <p class="text-muted mb-0">
                Kelas: <strong>{{ $user->schoolClass?->name ?? '-' }}</strong> &bull; Ayo lanjutkan belajar Sejarah Indonesia Kelas XI.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('siswa.materials.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-book me-1"></i> Baca Materi
            </a>
            <a href="{{ route('siswa.quizzes.index') }}" class="btn btn-primary">
                <i class="bi bi-pencil-square me-1"></i> Kerjakan Kuis
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="bi bi-pencil-square me-1"></i> Kuis Dikerjakan</div>
                <div class="fs-2 fw-bold text-pastify-primary">{{ $totalKuisSelesai }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="bi bi-bar-chart-line me-1"></i> Nilai Rata-rata</div>
                <div class="fs-2 fw-bold text-pastify-primary">{{ $rataNilai }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="bi bi-award me-1"></i> Nilai Terakhir</div>
                <div class="fs-2 fw-bold text-pastify-primary">{{ $nilaiTerakhir ?? '-' }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="bi bi-book me-1"></i> Materi Tersedia</div>
                <div class="fs-2 fw-bold text-pastify-primary">{{ $totalMateriTerbit }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-1"></i> Riwayat Nilai Saya</span>
        <a href="{{ route('siswa.attempts.index') }}" class="btn btn-outline-primary btn-sm">Lihat Lengkap</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="myAttemptsTable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Kuis</th>
                        <th>Bab</th>
                        <th>Nilai</th>
                        <th>Waktu Selesai</th>
                        <th style="width: 130px;">Aksi</th>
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
        $('#myAttemptsTable').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            lengthChange: false,
            pageLength: 5,
            ajax: "{{ route('siswa.dashboard') }}",
            language: window.pastifyDataTableLanguage,
            ordering: false,
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                { data: 'quiz_title', name: 'quiz_title' },
                { data: 'chapter_title', name: 'chapter_title' },
                { data: 'score', name: 'score' },
                { data: 'finished_at', name: 'finished_at' },
                { data: 'action', name: 'action' }
            ]
        });
    });
</script>
@endpush
