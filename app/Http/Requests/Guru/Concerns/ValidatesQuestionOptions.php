<?php

namespace App\Http\Requests\Guru\Concerns;

use Illuminate\Validation\Validator;

trait ValidatesQuestionOptions
{
    protected function prepareForValidation(): void
    {
        $normalized = [];
        foreach (['option_c', 'option_d', 'option_e'] as $field) {
            if ($this->has($field)) {
                $val = trim((string) $this->input($field));
                $normalized[$field] = $val === '' ? null : $val;
            }
        }

        if ($normalized !== []) {
            $this->merge($normalized);
        }
    }

    public function rules(): array
    {
        return [
            'question_text' => ['required', 'string'],
            'option_a' => ['required', 'string'],
            'option_b' => ['required', 'string'],
            'option_c' => ['nullable', 'string'],
            'option_d' => ['nullable', 'string'],
            'option_e' => ['nullable', 'string'],
            'correct_answer' => ['required', 'in:A,B,C,D,E'],
            'explanation' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'question_text.required' => 'Pertanyaan wajib diisi.',
            'option_a.required' => 'Pilihan A wajib diisi.',
            'option_b.required' => 'Pilihan B wajib diisi.',
            'correct_answer.required' => 'Kunci jawaban wajib dipilih.',
            'correct_answer.in' => 'Kunci jawaban harus sesuai pilihan yang tersedia.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $answer = strtoupper((string) $this->input('correct_answer'));
            if (in_array($answer, ['C', 'D', 'E'], true)) {
                $field = 'option_' . strtolower($answer);
                if (trim((string) $this->input($field)) === '') {
                    $validator->errors()->add('correct_answer', "Pilihan {$answer} belum diisi sehingga tidak dapat dijadikan kunci jawaban.");
                }
            }
        });
    }
}
