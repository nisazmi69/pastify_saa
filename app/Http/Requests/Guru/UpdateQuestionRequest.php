<?php

namespace App\Http\Requests\Guru;

use App\Http\Requests\Guru\Concerns\ValidatesQuestionOptions;
use Illuminate\Foundation\Http\FormRequest;

class UpdateQuestionRequest extends FormRequest
{
    use ValidatesQuestionOptions;

    public function authorize(): bool
    {
        return true;
    }
}
