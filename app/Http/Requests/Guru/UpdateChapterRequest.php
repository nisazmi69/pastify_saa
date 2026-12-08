<?php

namespace App\Http\Requests\Guru;

use Illuminate\Foundation\Http\FormRequest;

class UpdateChapterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'order' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul bab wajib diisi.',
            'order.required' => 'Urutan bab wajib diisi.',
            'order.integer' => 'Urutan bab harus berupa angka.',
            'order.min' => 'Urutan bab minimal 1.',
        ];
    }
}
