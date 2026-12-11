<div class="row g-3">
    <div class="col-md-6">
        <label for="chapter_id" class="form-label fw-semibold">Bab</label>
        <select class="form-select @error('chapter_id') is-invalid @enderror" id="chapter_id" name="chapter_id" required>
            <option value="">-- Pilih Bab --</option>
            @foreach ($chapters as $chapter)
                <option value="{{ $chapter->id }}" {{ old('chapter_id', $gameItem->chapter_id ?? '') == $chapter->id ? 'selected' : '' }}>
                    Bab {{ $chapter->order }}: {{ $chapter->title }}
                </option>
            @endforeach
        </select>
        @error('chapter_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="game_type" class="form-label fw-semibold">Jenis Game</label>
        <select class="form-select @error('game_type') is-invalid @enderror" id="game_type" name="game_type" required>
            @foreach (\App\Models\GameItem::modeOptions() as $typeKey => $typeLabel)
                <option value="{{ $typeKey }}" {{ old('game_type', $gameItem->game_type ?? 'tebak') === $typeKey ? 'selected' : '' }}>
                    {{ $typeLabel }}
                </option>
            @endforeach
        </select>
        @error('game_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-8">
        <label for="answer" class="form-label fw-semibold">Jawaban / Nama Tokoh / Judul Peristiwa</label>
        <input type="text" class="form-control @error('answer') is-invalid @enderror" id="answer" name="answer" value="{{ old('answer', $gameItem->answer ?? '') }}" placeholder="contoh: Pangeran Diponegoro / Benar / SOEHARTO" required>
        <div class="form-text" id="answerHelpText"></div>
        @error('answer')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4" id="orderNoWrapper">
        <label for="order_no" class="form-label fw-semibold">Urutan Kronologi <small class="text-muted">(wajib untuk Kronologi)</small></label>
        <input type="number" min="1" class="form-control @error('order_no') is-invalid @enderror" id="order_no" name="order_no" value="{{ old('order_no', $gameItem->order_no ?? '') }}">
        @error('order_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="clue_text" class="form-label fw-semibold">Petunjuk / Pernyataan / Deskripsi Peristiwa</label>
        <textarea class="form-control @error('clue_text') is-invalid @enderror" id="clue_text" name="clue_text" rows="3" required>{{ old('clue_text', $gameItem->clue_text ?? '') }}</textarea>
        <div class="form-text" id="clueHelpText"></div>
        @error('clue_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="image" class="form-label fw-semibold">Gambar Petunjuk <small class="text-muted">(opsional, maks 2 MB)</small></label>
        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/jpeg,image/png,image/webp">
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror

        @if (! empty($gameItem?->image_url))
            <div class="mt-2 p-2 border rounded bg-light">
                <img src="{{ asset('storage/' . $gameItem->image_url) }}" alt="{{ $gameItem->answer }}" class="img-thumbnail mb-2" style="max-height: 140px;">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                    <label class="form-check-label small text-danger" for="remove_image">Hapus gambar saat ini</label>
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const gameTypeSelect = document.getElementById('game_type');
        const orderNoWrapper = document.getElementById('orderNoWrapper');
        const orderNoInput = document.getElementById('order_no');
        const answerHelp = document.getElementById('answerHelpText');
        const clueHelp = document.getElementById('clueHelpText');

        const hints = {
            tebak: {
                answer: 'Isi nama tokoh atau peristiwa sebagai kunci jawaban.',
                clue: 'Isi petunjuk singkat untuk ditebak siswa.'
            },
            memori: {
                answer: 'Isi nama tokoh (kartu pertama dalam pasangan memori).',
                clue: 'Isi peristiwa atau organisasi yang berpasangan dengan tokoh tersebut.'
            },
            kronologi: {
                answer: 'Isi nama peristiwa beserta tahunnya.',
                clue: 'Isi keterangan singkat peristiwa sejarah tersebut.'
            },
            benar_salah: {
                answer: 'Isi tepat dengan kata "Benar" atau "Salah".',
                clue: 'Isi pernyataan sejarah yang harus dinilai benar/salah oleh siswa.'
            },
            petunjuk_bertahap: {
                answer: 'Isi nama tokoh, kebijakan, atau peristiwa sebagai kunci jawaban.',
                clue: 'Tulis beberapa petunjuk (pisahkan tiap petunjuk dengan baris baru / Enter, dari umum ke paling spesifik).'
            },
            susun_kata: {
                answer: 'Isi nama tokoh/istilah (disarankan 1 kata, misalnya SOEHARTO atau REFORMASI) yang hurufnya akan diacak.',
                clue: 'Isi petunjuk singkat agar siswa mudah menebak susunan kata.'
            }
        };

        function toggleOrderField() {
            const type = gameTypeSelect.value;
            const isKronologi = type === 'kronologi';
            orderNoWrapper.style.display = isKronologi ? 'block' : 'none';
            orderNoInput.required = isKronologi;
            if (answerHelp && clueHelp && hints[type]) {
                answerHelp.textContent = hints[type].answer;
                clueHelp.textContent = hints[type].clue;
            }
        }

        gameTypeSelect.addEventListener('change', toggleOrderField);
        toggleOrderField();
    })();
</script>
@endpush
