<?php

namespace App\Http\Requests\Template;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlaceholderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => [
                'required', 'string', 'max:255', 'regex:/^[a-z0-9_]+$/',
                Rule::unique('template_placeholders', 'nama')
                    ->where('template_version_id', $this->route('version'))
                    ->ignore($this->route('placeholder')),
            ],
            'label' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'tipe' => ['required', Rule::in(['text', 'textarea', 'number', 'date', 'dropdown', 'repeatable', 'formula', 'image'])],
            'datasource' => ['nullable', 'string', 'max:255'],
            'required' => ['boolean'],
            'repeatable' => ['boolean'],
            'repeat_group' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9_]+$/'],
            'cascade_parent' => ['nullable', 'string', 'max:255'],
            'readonly' => ['boolean'],
            'default_value' => ['nullable', 'string'],
            'formula' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.regex' => 'Nama placeholder hanya boleh huruf kecil, angka, dan underscore (snake_case).',
        ];
    }
}
