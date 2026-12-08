<?php

namespace App\Http\Requests\Guru;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSchoolClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $schoolClass = $this->route('school_class');
        $classId = is_object($schoolClass) ? $schoolClass->id : $schoolClass;

        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('classes', 'name')->ignore($classId)],
            'academic_year' => ['required', 'string', 'max:30'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kelas wajib diisi.',
            'name.unique' => 'Nama kelas sudah ada.',
            'academic_year.required' => 'Tahun ajaran wajib diisi.',
        ];
    }
}
