<div class="row g-3">
    <div class="col-12">
        <label for="question_text" class="form-label fw-semibold">Pertanyaan</label>
        <textarea class="form-control @error('question_text') is-invalid @enderror" id="question_text" name="question_text" rows="3" required>{{ old('question_text', $question->question_text ?? '') }}</textarea>
        @error('question_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    @foreach (['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D', 'e' => 'E'] as $key => $label)
        @php $field = 'option_' . $key; @endphp
        <div class="col-md-6">
            <label for="{{ $field }}" class="form-label fw-semibold">Pilihan {{ $label }}</label>
            <input type="text" class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $question->{$field} ?? '') }}" required>
            @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endforeach

    <div class="col-md-6">
        <label for="correct_answer" class="form-label fw-semibold">Kunci Jawaban</label>
        <select class="form-select @error('correct_answer') is-invalid @enderror" id="correct_answer" name="correct_answer" required>
            <option value="">-- Pilih Kunci --</option>
            @foreach (['A', 'B', 'C', 'D', 'E'] as $opt)
                <option value="{{ $opt }}" {{ old('correct_answer', $question->correct_answer ?? '') === $opt ? 'selected' : '' }}>
                    Pilihan {{ $opt }}
                </option>
            @endforeach
        </select>
        @error('correct_answer')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="explanation" class="form-label fw-semibold">Pembahasan Soal <small class="text-muted">(opsional)</small></label>
        <textarea class="form-control @error('explanation') is-invalid @enderror" id="explanation" name="explanation" rows="3">{{ old('explanation', $question->explanation ?? '') }}</textarea>
        @error('explanation')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
