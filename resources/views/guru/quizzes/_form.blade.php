<div class="row g-3">
    <div class="col-md-6">
        <label for="chapter_id" class="form-label fw-semibold">Bab</label>
        <select class="form-select @error('chapter_id') is-invalid @enderror" id="chapter_id" name="chapter_id" required>
            <option value="">-- Pilih Bab --</option>
            @foreach ($chapters as $chapter)
                <option value="{{ $chapter->id }}" {{ old('chapter_id', $quiz->chapter_id ?? '') == $chapter->id ? 'selected' : '' }}>
                    Bab {{ $chapter->order }}: {{ $chapter->title }}
                </option>
            @endforeach
        </select>
        @error('chapter_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="duration_min" class="form-label fw-semibold">Durasi Pengerjaan (Menit)</label>
        <input type="number" min="1" max="180" class="form-control @error('duration_min') is-invalid @enderror" id="duration_min" name="duration_min" value="{{ old('duration_min', $quiz->duration_min ?? 15) }}" required>
        @error('duration_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="title" class="form-label fw-semibold">Judul Kuis</label>
        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $quiz->title ?? '') }}" placeholder="contoh: Kuis Bab 1: Kolonialisme di Nusantara" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
