@extends('layouts.app')

@section('title', 'Tambah Kuis | Pastify')
@section('page_title', 'Tambah Kuis')

@section('content')
<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span>Form Tambah Kuis</span>
        <a href="{{ route('guru.quizzes.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('guru.quizzes.store') }}">
            @csrf

            @include('guru.quizzes._form')

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-save me-1"></i> Simpan Kuis
                </button>
                <a href="{{ route('guru.quizzes.index') }}" class="btn btn-outline-secondary btn-lg">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
