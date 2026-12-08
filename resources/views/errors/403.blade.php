@extends('layouts.guest')

@section('title', '403 - Akses Ditolak | Pastify')

@section('content')
<div class="card text-center p-4">
    <div class="card-body">
        <div class="display-3 fw-bold text-pastify-primary mb-2">403</div>
        <h2 class="h4 fw-bold mb-2">Akses Ditolak</h2>
        <p class="text-muted mb-4">
            Maaf, Anda tidak memiliki izin untuk membuka halaman ini karena keterbatasan hak akses peran (role).
        </p>

        @auth
            @php
                $dashboardRoute = auth()->user()->isGuru() ? route('guru.dashboard') : route('siswa.dashboard');
            @endphp
            <a href="{{ $dashboardRoute }}" class="btn btn-primary btn-lg w-100">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Pastify
            </a>
        @endauth
    </div>
</div>
@endsection
