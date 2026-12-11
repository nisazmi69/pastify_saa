<?php

namespace App\Http\Requests\Guru;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->boolean('has_publish_checkbox') || ! $this->has('status')) {
            $this->merge([
                'status' => $this->boolean('is_published') ? 'publish' : 'draft',
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'chapter_id' => ['required', 'exists:chapters,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'in:draft,publish'],
        ];
    }

    public function messages(): array
    {
        return [
            'chapter_id.required' => 'Bab wajib dipilih.',
            'chapter_id.exists' => 'Bab tidak ditemukan.',
            'title.required' => 'Judul materi wajib diisi.',
            'content.required' => 'Isi materi wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'video_url.url' => 'Tautan video harus berupa URL yang valid.',
            'status.required' => 'Status materi wajib dipilih.',
            'status.in' => 'Status harus draft atau publish.',
        ];
    }
}
