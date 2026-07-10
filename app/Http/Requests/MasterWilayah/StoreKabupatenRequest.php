<?php

namespace App\Http\Requests\MasterWilayah;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKabupatenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'provinsi_id' => ['required', 'exists:master_provinsi,id'],
            'kode' => ['required', 'string', 'max:20', Rule::unique('master_kabupaten', 'kode')->where('provinsi_id', $this->input('provinsi_id'))],
            'nama' => ['required', 'string', 'max:255'],
        ];
    }
}
