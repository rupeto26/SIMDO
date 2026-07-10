<?php

namespace App\Http\Requests\Template;

use Illuminate\Foundation\Http\FormRequest;

class StoreTemplateVersionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $maxSizeKb = (int) config('simdo.template_max_size_mb', 10) * 1024;

        return [
            'file' => ['required', 'file', 'extensions:docx', "max:{$maxSizeKb}"],
        ];
    }
}
