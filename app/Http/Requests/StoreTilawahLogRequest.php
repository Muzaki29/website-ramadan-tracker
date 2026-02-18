<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTilawahLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'surah' => ['nullable', 'string', 'max:255'],
            'pages' => ['required', 'integer', 'min:1'],
        ];
    }
}

