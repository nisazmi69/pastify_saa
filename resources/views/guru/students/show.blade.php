@extends('layouts.app')

@section('title', 'Detail Siswa | Pastify')
@section('page_title', 'Detail Siswa')

@section('content')
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span>Profil Siswa</span>
        <div class="d-flex gap-2">
            <a href="{{ route('guru.students.edit', $student) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-pencil me-1"></i> Ubah
            </a>
            <a href="{{ route('guru.students.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Nama Lengkap</dt>
            <dd class="col-sm-9">{{ $student->name }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $student->email }}</dd>

            <dt class="col-sm-3">Kelas</dt>
            <dd class="col-sm-9">{{ $student->schoolClass?->name ?? '-' }} ({{ $student->schoolClass?->academic_year ?? '-' }})</dd>
        </dl>
    </div>
</div>

<div class="card">
    <div class="card-header py-3">Riwayat Pengerjaan Kuis</div>
    <div class="card-body">
        @if ($student->attempts->isEmpty())
            <p class="text-muted mb-0">Siswa ini belum mengerjakan kuis.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kuis</th>
                            <th>Bab</th>
                            <th>Nilai</th>
                            <th>Waktu Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($student->attempts as $attempt)
                            <tr>
                                <td>{{ $attempt->quiz?->title ?? '-' }}</td>
                                <td>{{ $attempt->quiz?->chapter?->title ?? '-' }}</td>
                                <td><span class="badge bg-pastify-primary fs-6">{{ $attempt->score }}</span></td>
                                <td>{{ $attempt->finished_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
