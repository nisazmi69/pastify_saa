<?php

namespace App\Http\Requests\Guru\Concerns;

use App\Models\GameItem;
use Illuminate\Validation\Rule;

trait ValidatesGameItem
{
    /**
     * @return array<string, mixed>
     */
    protected function baseRules(): array
    {
        return [
            'chapter_id' => ['required', 'exists:chapters,id'],
            'game_type' => ['required', Rule::in(array_keys(GameItem::MODES))],
            'clue_text' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'answer' => ['required', 'string', 'max:255'],
            'order_no' => ['nullable', 'required_if:game_type,kronologi', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'chapter_id.required' => 'Bab wajib dipilih.',
            'game_type.required' => 'Jenis game wajib dipilih.',
            'game_type.in' => 'Jenis game tidak valid.',
            'clue_text.required' => 'Teks petunjuk, pernyataan, atau peristiwa wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'answer.required' => 'Jawaban atau judul peristiwa wajib diisi.',
            'order_no.required_if' => 'Nomor urutan wajib diisi untuk game kronologi.',
            'order_no.integer' => 'Nomor urutan harus berupa angka.',
            'order_no.min' => 'Nomor urutan minimal 1.',
        ];
    }
}
