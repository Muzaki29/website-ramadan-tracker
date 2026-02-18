<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTilawahLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'surah' => ['sometimes', 'string', 'max:255'],
            'pages' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}

