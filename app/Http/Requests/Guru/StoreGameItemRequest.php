<?php

namespace App\Http\Requests\Guru;

use App\Http\Requests\Guru\Concerns\ValidatesGameItem;
use Illuminate\Foundation\Http\FormRequest;

class StoreGameItemRequest extends FormRequest
{
    use ValidatesGameItem;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->baseRules();
    }
}
