@extends('layouts.guest')

@section('title', 'Masuk | Pastify')

@section('content')
<div class="card">
    <div class="card-header py-3 text-center">
        <h2 class="h5 mb-0 fw-bold">Masuk ke Akun Pastify</h2>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input
                    type="email"
                    class="form-control form-control-lg @error('email') is-invalid @enderror"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh: nama@gmail.com"
                    required
                    autofocus
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                <input
                    type="password"
                    class="form-control form-control-lg @error('password') is-invalid @enderror"
                    id="password"
                    name="password"
                    placeholder="Masukkan kata sandi"
                    required
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>
        </form>

        <div class="text-center border-top pt-3">
            <span class="text-muted">Siswa baru?</span>
            <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar Akun Siswa</a>
        </div>
    </div>
</div>
</div>
@endsection
