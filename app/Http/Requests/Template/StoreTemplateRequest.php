<?php

namespace App\Http\Requests\Template;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $maxSizeKb = (int) config('simdo.template_max_size_mb', 10) * 1024;

        return [
            'nama' => ['required', 'string', 'max:255', Rule::unique('templates', 'nama')->where('kategori', $this->input('kategori'))],
            'kategori' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'file' => ['required', 'file', 'extensions:docx', "max:{$maxSizeKb}"],
        ];
    }
}
