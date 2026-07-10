<?php

namespace App\Http\Requests\MasterKanwil;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKanwilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode' => ['required', 'string', 'max:20', Rule::unique('master_kanwil', 'kode')->ignore($this->route('master_kanwil'))],
            'nama' => ['required', 'string', 'max:255'],
            'provinsi_id' => ['nullable', 'exists:master_provinsi,id'],
        ];
    }
}
