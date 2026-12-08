@extends('layouts.app')

@section('title', 'Tambah Kelas | Pastify')
@section('page_title', 'Tambah Kelas')

@section('content')
<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span>Form Tambah Kelas</span>
        <a href="{{ route('guru.classes.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('guru.classes.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold">Nama Kelas</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="contoh: XI-3" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="academic_year" class="form-label fw-semibold">Tahun Ajaran</label>
                    <input type="text" class="form-control @error('academic_year') is-invalid @enderror" id="academic_year" name="academic_year" value="{{ old('academic_year', '2026/2027') }}" placeholder="contoh: 2026/2027" required>
                    @error('academic_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-save me-1"></i> Simpan Kelas
                </button>
                <a href="{{ route('guru.classes.index') }}" class="btn btn-outline-secondary btn-lg">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
