@extends('layouts.app')

@section('title', 'Ubah Materi | Pastify')
@section('page_title', 'Ubah Materi')

@section('content')
<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span>Form Ubah Materi</span>
        <a href="{{ route('guru.materials.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('guru.materials.update', $material) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="chapter_id" class="form-label fw-semibold">Bab</label>
                    <select class="form-select @error('chapter_id') is-invalid @enderror" id="chapter_id" name="chapter_id" required>
                        <option value="">-- Pilih Bab --</option>
                        @foreach ($chapters as $chapter)
                            <option value="{{ $chapter->id }}" {{ old('chapter_id', $material->chapter_id) == $chapter->id ? 'selected' : '' }}>
                                Bab {{ $chapter->order }}: {{ $chapter->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('chapter_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 d-flex align-items-end">
                    @php
                        $isPublished = old('_token') !== null ? (bool) old('is_published') : ($material->status === 'publish');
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
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $material->title) }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label for="content" class="form-label fw-semibold">Isi Materi</label>
                    <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="8" required>{{ old('content', $material->content) }}</textarea>
                    <div class="form-text">Gunakan baris kosong (tekan Enter 2 kali) untuk membuat paragraf baru.</div>
                    @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label for="image" class="form-label fw-semibold">Gambar Ilustrasi <small class="text-muted">(opsional, maks 2 MB)</small></label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror

                    @if ($material->image_path)
                        <div class="mt-2 p-2 border rounded bg-light">
                            <img src="{{ asset('storage/' . $material->image_path) }}" alt="{{ $material->title }}" class="img-thumbnail mb-2" style="max-height: 140px;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                                <label class="form-check-label small text-danger" for="remove_image">Hapus gambar saat ini</label>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <label for="video_url" class="form-label fw-semibold">Tautan Video YouTube <small class="text-muted">(opsional)</small></label>
                    <input type="url" class="form-control @error('video_url') is-invalid @enderror" id="video_url" name="video_url" value="{{ old('video_url', $material->video_url) }}" placeholder="https://www.youtube.com/watch?v=...">
                    @error('video_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('guru.materials.index') }}" class="btn btn-outline-secondary btn-lg">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
