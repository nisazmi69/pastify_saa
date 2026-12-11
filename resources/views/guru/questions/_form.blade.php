@php
    $optC = trim((string) old('option_c', $question->option_c ?? ''));
    $optD = trim((string) old('option_d', $question->option_d ?? ''));
    $optE = trim((string) old('option_e', $question->option_e ?? ''));

    $showC = $optC !== '' || $optD !== '' || $optE !== '' || $errors->has('option_c');
    $showD = $optD !== '' || $optE !== '' || $errors->has('option_d');
    $showE = $optE !== '' || $errors->has('option_e');

    $visibleMap = [
        'A' => true,
        'B' => true,
        'C' => $showC,
        'D' => $showD,
        'E' => $showE,
    ];
    $selectedCorrect = strtoupper((string) old('correct_answer', $question->correct_answer ?? ''));
@endphp

<div class="row g-3">
    <div class="col-12">
        <label for="question_text" class="form-label fw-semibold">Pertanyaan</label>
        <textarea class="form-control @error('question_text') is-invalid @enderror" id="question_text" name="question_text" rows="3" required>{{ old('question_text', $question->question_text ?? '') }}</textarea>
        @error('question_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    @foreach (['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D', 'e' => 'E'] as $key => $label)
        @php
            $field = 'option_' . $key;
            $isOptional = in_array($label, ['C', 'D', 'E'], true);
            $isVisible = $visibleMap[$label];
        @endphp
        <div
            class="col-md-6 {{ $isOptional ? 'option-extra-wrapper' : '' }}"
            @if ($isOptional) data-option="{{ $label }}" style="{{ $isVisible ? '' : 'display: none;' }}" @endif
        >
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="{{ $field }}" class="form-label fw-semibold mb-0">Pilihan {{ $label }}</label>
                @if ($isOptional)
                    <button type="button" class="btn btn-link btn-sm text-danger p-0 text-decoration-none btn-remove-option" data-option="{{ $label }}" title="Hapus Pilihan {{ $label }}">
                        <i class="bi bi-x-circle me-1"></i>Hapus
                    </button>
                @endif
            </div>
            <input
                type="text"
                class="form-control option-input @error($field) is-invalid @enderror"
                id="{{ $field }}"
                name="{{ $field }}"
                data-option="{{ $label }}"
                value="{{ old($field, $question->{$field} ?? '') }}"
                {{ ! $isOptional || $isVisible ? 'required' : '' }}
            >
            @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endforeach

    <div class="col-12">
        <button type="button" id="addOptionBtn" class="btn btn-outline-primary btn-sm" style="{{ $showE ? 'display: none;' : '' }}">
            <i class="bi bi-plus-circle me-1"></i> Tambah Pilihan
        </button>
    </div>

    <div class="col-md-6">
        <label for="correct_answer" class="form-label fw-semibold">Kunci Jawaban</label>
        <select class="form-select @error('correct_answer') is-invalid @enderror" id="correct_answer" name="correct_answer" required>
            <option value="">-- Pilih Kunci --</option>
            @foreach (['A', 'B', 'C', 'D', 'E'] as $opt)
                @if ($visibleMap[$opt])
                    <option value="{{ $opt }}" {{ $selectedCorrect === $opt ? 'selected' : '' }}>
                        Pilihan {{ $opt }}
                    </option>
                @endif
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

@push('scripts')
<script>
    (function () {
        const order = ['C', 'D', 'E'];
        const addBtn = document.getElementById('addOptionBtn');
        const correctSelect = document.getElementById('correct_answer');

        function getWrapper(letter) {
            return document.querySelector('.option-extra-wrapper[data-option="' + letter + '"]');
        }

        function isWrapperVisible(wrapper) {
            return wrapper && wrapper.style.display !== 'none';
        }

        function syncCorrectOptionsAndControls() {
            const available = ['A', 'B'];
            let visibleExtras = [];

            order.forEach(function (letter) {
                const wrapper = getWrapper(letter);
                if (isWrapperVisible(wrapper)) {
                    available.push(letter);
                    visibleExtras.push(letter);
                }
            });

            const currentVal = correctSelect.value;
            correctSelect.innerHTML = '<option value="">-- Pilih Kunci --</option>';

            available.forEach(function (letter) {
                const optionEl = document.createElement('option');
                optionEl.value = letter;
                optionEl.textContent = 'Pilihan ' + letter;
                if (currentVal === letter) {
                    optionEl.selected = true;
                }
                correctSelect.appendChild(optionEl);
            });

            if (currentVal && !available.includes(currentVal)) {
                correctSelect.value = '';
            }

            // Hanya pilihan tambahan terakhir yang boleh dihapus agar urutan C -> D -> E tetap rapi
            const lastExtra = visibleExtras.length ? visibleExtras[visibleExtras.length - 1] : null;
            document.querySelectorAll('.btn-remove-option').forEach(function (btn) {
                btn.style.display = btn.getAttribute('data-option') === lastExtra ? 'inline-block' : 'none';
            });

            const hasHidden = order.some(function (letter) {
                return !isWrapperVisible(getWrapper(letter));
            });
            addBtn.style.display = hasHidden ? 'inline-block' : 'none';
        }

        if (addBtn) {
            addBtn.addEventListener('click', function () {
                for (let i = 0; i < order.length; i++) {
                    const letter = order[i];
                    const wrapper = getWrapper(letter);
                    if (wrapper && !isWrapperVisible(wrapper)) {
                        wrapper.style.display = '';
                        const input = wrapper.querySelector('.option-input');
                        if (input) {
                            input.required = true;
                            input.focus();
                        }
                        break;
                    }
                }
                syncCorrectOptionsAndControls();
            });
        }

        document.querySelectorAll('.btn-remove-option').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const letter = btn.getAttribute('data-option');
                const wrapper = getWrapper(letter);
                if (!wrapper) {
                    return;
                }
                const input = wrapper.querySelector('.option-input');
                if (input) {
                    input.value = '';
                    input.required = false;
                }
                wrapper.style.display = 'none';
                syncCorrectOptionsAndControls();
            });
        });

        syncCorrectOptionsAndControls();
    })();
</script>
@endpush
