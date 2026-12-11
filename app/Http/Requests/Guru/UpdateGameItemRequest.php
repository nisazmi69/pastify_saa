<?php

namespace App\Http\Requests\Guru;

use App\Http\Requests\Guru\Concerns\ValidatesGameItem;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGameItemRequest extends FormRequest
{
    use ValidatesGameItem;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return array_merge($this->baseRules(), [
            'remove_image' => ['nullable', 'boolean'],
        ]);
    }
}
