<?php

namespace App\Http\Requests\DocumentTool;

use App\Enums\DocumentToolType;
use Illuminate\Foundation\Http\FormRequest;

class ProcessDocumentToolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tool = DocumentToolType::from($this->route('tool'));
        $maxSizeKb = (int) config('simdo.document_tools_max_size_mb', 20) * 1024;
        $extensions = implode(',', $tool->acceptedExtensions());

        $fileRule = ['required', 'file', "extensions:{$extensions}", "max:{$maxSizeKb}"];

        if ($tool->allowsMultipleFiles()) {
            return [
                'files' => ['required', 'array', 'min:2'],
                'files.*' => $fileRule,
            ];
        }

        $rules = ['file' => $fileRule];

        if ($tool === DocumentToolType::Rotate) {
            $rules['degrees'] = ['required', 'integer', 'in:90,180,270'];
        }

        if ($tool === DocumentToolType::Compress) {
            $rules['level'] = ['required', 'in:maksimal,seimbang,kualitas'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'files.required' => 'Pilih minimal 2 file untuk digabungkan.',
            'files.min' => 'Pilih minimal 2 file untuk digabungkan.',
            'file.required' => 'Pilih file terlebih dahulu.',
        ];
    }
}
