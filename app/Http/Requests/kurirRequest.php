<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class kurirRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'handphone' => ['required', 'string', 'max:20'],
            'plat_nomor' => ['nullable', 'string', 'max:20'],
            'level' => ['required', 'integer', 'between:1,5'],
        ];
    }
}
