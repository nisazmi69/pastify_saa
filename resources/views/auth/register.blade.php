@extends('layouts.guest')

@section('title', 'Daftar Akun Siswa | Pastify')

@section('content')
<div class="card">
    <div class="card-header py-3 text-center">
        <h2 class="h5 mb-0 fw-bold">Daftar Akun Siswa</h2>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                <input
                    type="text"
                    class="form-control form-control-lg @error('name') is-invalid @enderror"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Nama lengkap siswa"
                    required
                    autofocus
                >
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input
                    type="email"
                    class="form-control form-control-lg @error('email') is-invalid @enderror"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="email@contoh.com"
                    required
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="class_id" class="form-label fw-semibold">Kelas</label>
                <select class="form-select form-select-lg @error('class_id') is-invalid @enderror" id="class_id" name="class_id" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->name }} ({{ $class->academic_year }})
                        </option>
                    @endforeach
                </select>
                @error('class_id')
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
                    placeholder="Minimal 6 karakter"
                    required
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
                <input
                    type="password"
                    class="form-control form-control-lg"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                <i class="bi bi-person-plus me-1"></i> Daftar Sekarang
            </button>
        </form>

        <div class="text-center border-top pt-3">
            <span class="text-muted">Sudah punya akun?</span>
            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk di sini</a>
        </div>
    </div>
</div>
@endsection
