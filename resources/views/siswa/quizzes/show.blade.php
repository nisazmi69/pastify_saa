@extends('layouts.app')

@section('title', $quiz->title . ' | Pastify')
@section('page_title', 'Persiapan Kuis')

@section('content')
<div class="row g-4">
    <div class="col-12 col-lg-7">
        <div class="card h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span class="badge bg-pastify-primary">Bab {{ $quiz->chapter?->order }}: {{ $quiz->chapter?->title }}</span>
                <a href="{{ route('siswa.quizzes.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <h2 class="h3 fw-bold font-serif-history mb-3">{{ $quiz->title }}</h2>

                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span>Jumlah Soal</span>
                        <strong>{{ $quiz->questions_count }} soal pilihan ganda (A–E)</strong>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span>Durasi Pengerjaan</span>
                        <strong>{{ $quiz->duration_min }} menit</strong>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span>Sistem Pengumpulan</span>
                        <strong>Otomatis terkirim saat waktu habis</strong>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span>Kesempatan Mengerjakan</span>
                        <strong>Dapat diulang berkali-kali</strong>
                    </li>
                </ul>

                @if ($hasPerfectScore)
                    <div class="alert alert-success mb-3">
                        <i class="bi bi-award-fill me-1"></i> Selamat! Nilai Anda sudah mencapai <strong>100</strong>. Kuis ini sudah tuntas dan tidak dapat dikerjakan ulang.
                    </div>
                    <button type="button" class="btn btn-secondary btn-lg w-100" disabled>
                        <i class="bi bi-lock-fill me-1"></i> Mulai Kerjakan Kuis (Nilai Sudah 100)
                    </button>
                @elseif ($quiz->questions_count > 0)
                    <a href="{{ route('siswa.quizzes.start', $quiz) }}" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-pencil-square me-1"></i> Mulai Kerjakan Kuis
                    </a>
                @else
                    <div class="alert alert-warning mb-0">
                        Kuis ini belum memiliki soal. Silakan hubungi guru Anda.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card mb-4">
            <div class="card-header py-3">
                <i class="bi bi-clock-history me-1"></i> Riwayat Percobaan Anda
            </div>
            <div class="card-body">
                @if ($myAttempts->isEmpty())
                    <p class="text-muted mb-0">Anda belum pernah mengerjakan kuis ini.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Nilai</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($myAttempts as $attempt)
                                    <tr>
                                        <td class="small">{{ $attempt->finished_at?->format('d/m/Y H:i') }}</td>
                                        <td><span class="badge bg-pastify-primary">{{ $attempt->score }}</span></td>
                                        <td class="text-end">
                                            <a href="{{ route('siswa.attempts.show', $attempt) }}" class="btn btn-sm btn-outline-primary">
                                                Pembahasan
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        @include('partials.qr-card', [
            'qrTitle' => 'QR Code Akses Kuis',
            'qrSvg' => $qrSvg,
            'qrUrl' => $qrUrl,
        ])
    </div>
</div>
@endsection
