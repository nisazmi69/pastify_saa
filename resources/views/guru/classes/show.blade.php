@extends('layouts.app')

@section('title', 'Detail Kelas | Pastify')
@section('page_title', 'Detail Kelas')

@section('content')
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span>Informasi Kelas {{ $schoolClass->name }}</span>
        <div class="d-flex gap-2">
            <a href="{{ route('guru.classes.edit', $schoolClass) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-pencil me-1"></i> Ubah
            </a>
            <a href="{{ route('guru.classes.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Nama Kelas</dt>
            <dd class="col-sm-9">{{ $schoolClass->name }}</dd>

            <dt class="col-sm-3">Tahun Ajaran</dt>
            <dd class="col-sm-9">{{ $schoolClass->academic_year }}</dd>

            <dt class="col-sm-3">Jumlah Siswa</dt>
            <dd class="col-sm-9">{{ $schoolClass->users->count() }} siswa</dd>
        </dl>
    </div>
</div>

<div class="card">
    <div class="card-header py-3">Daftar Siswa di Kelas {{ $schoolClass->name }}</div>
    <div class="card-body">
        @if ($schoolClass->users->isEmpty())
            <p class="text-muted mb-0">Belum ada siswa di kelas ini.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($schoolClass->users as $idx => $student)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->email }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
