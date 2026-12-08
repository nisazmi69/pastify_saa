<?php

namespace App\Http\Requests\Guru;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'chapter_id' => ['required', 'exists:chapters,id'],
            'title' => ['required', 'string', 'max:255'],
            'duration_min' => ['required', 'integer', 'min:1', 'max:180'],
        ];
    }

    public function messages(): array
    {
        return [
            'chapter_id.required' => 'Bab wajib dipilih.',
            'chapter_id.exists' => 'Bab tidak ditemukan.',
            'title.required' => 'Judul kuis wajib diisi.',
            'duration_min.required' => 'Durasi kuis wajib diisi.',
            'duration_min.integer' => 'Durasi harus berupa angka.',
            'duration_min.min' => 'Durasi minimal 1 menit.',
            'duration_min.max' => 'Durasi maksimal 180 menit.',
        ];
    }
}
