@extends('layouts.app')

@section('title', 'Ubah Item Game | Pastify')
@section('page_title', 'Ubah Item Game')

@section('content')
<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span>Form Ubah Item Game</span>
        <a href="{{ route('guru.game-items.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('guru.game-items.update', $gameItem) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('guru.game-items._form', ['gameItem' => $gameItem])

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('guru.game-items.index') }}" class="btn btn-outline-secondary btn-lg">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
