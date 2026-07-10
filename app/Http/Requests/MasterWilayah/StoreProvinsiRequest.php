<?php

namespace App\Http\Requests\MasterWilayah;

use Illuminate\Foundation\Http\FormRequest;

class StoreProvinsiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode' => ['required', 'string', 'max:20', 'unique:master_provinsi,kode'],
            'nama' => ['required', 'string', 'max:255'],
        ];
    }
}
