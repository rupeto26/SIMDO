<?php

namespace App\Http\Requests\MasterKanwil;

use Illuminate\Foundation\Http\FormRequest;

class StoreKanwilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode' => ['required', 'string', 'max:20', 'unique:master_kanwil,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'provinsi_id' => ['nullable', 'exists:master_provinsi,id'],
        ];
    }
}
