<?php

namespace App\Http\Requests\Guru;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'question_text' => ['required', 'string'],
            'option_a' => ['required', 'string'],
            'option_b' => ['required', 'string'],
            'option_c' => ['required', 'string'],
            'option_d' => ['required', 'string'],
            'option_e' => ['required', 'string'],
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
            'option_c.required' => 'Pilihan C wajib diisi.',
            'option_d.required' => 'Pilihan D wajib diisi.',
            'option_e.required' => 'Pilihan E wajib diisi.',
            'correct_answer.required' => 'Kunci jawaban wajib dipilih.',
            'correct_answer.in' => 'Kunci jawaban harus A, B, C, D, atau E.',
        ];
    }
}
