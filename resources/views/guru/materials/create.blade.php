@extends('layouts.app')

@section('title', 'Tambah Materi | Pastify')
@section('page_title', 'Tambah Materi')

@section('content')
<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span>Form Tambah Materi</span>
        <a href="{{ route('guru.materials.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('guru.materials.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="chapter_id" class="form-label fw-semibold">Bab</label>
                    <select class="form-select @error('chapter_id') is-invalid @enderror" id="chapter_id" name="chapter_id" required>
                        <option value="">-- Pilih Bab --</option>
                        @foreach ($chapters as $chapter)
                            <option value="{{ $chapter->id }}" {{ old('chapter_id') == $chapter->id ? 'selected' : '' }}>
                                Bab {{ $chapter->order }}: {{ $chapter->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('chapter_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 d-flex align-items-end">
                    @php
                        $isPublished = old('_token') !== null ? (bool) old('is_published') : true;
                    @endphp
                    <div class="form-check mb-2">
                        <input type="hidden" name="has_publish_checkbox" value="1">
                        <input
                            class="form-check-input @error('status') is-invalid @enderror"
                            type="checkbox"
                            id="is_published"
                            name="is_published"
                            value="1"
                            {{ $isPublished ? 'checked' : '' }}
                        >
                        <label class="form-check-label fw-semibold" for="is_published">
                            Publikasikan materi (tampil ke siswa)
                        </label>
                        @error('status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-12">
                    <label for="title" class="form-label fw-semibold">Judul Materi</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label for="content" class="form-label fw-semibold">Isi Materi</label>
                    <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="8" placeholder="Tulis isi materi di sini. Gunakan satu baris kosong untuk memisahkan antar paragraf." required>{{ old('content') }}</textarea>
                    <div class="form-text">Gunakan baris kosong (tekan Enter 2 kali) untuk membuat paragraf baru.</div>
                    @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="image" class="form-label fw-semibold">Gambar Ilustrasi <small class="text-muted">(opsional, maks 2 MB)</small></label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="video_url" class="form-label fw-semibold">Tautan Video YouTube <small class="text-muted">(opsional)</small></label>
                    <input type="url" class="form-control @error('video_url') is-invalid @enderror" id="video_url" name="video_url" value="{{ old('video_url') }}" placeholder="https://www.youtube.com/watch?v=...">
                    @error('video_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-save me-1"></i> Simpan Materi
                </button>
                <a href="{{ route('guru.materials.index') }}" class="btn btn-outline-secondary btn-lg">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
