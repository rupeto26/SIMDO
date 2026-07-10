<?php

namespace App\Http\Requests\MasterWilayah;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKecamatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kabupaten_id' => ['required', 'exists:master_kabupaten,id'],
            'kode' => ['required', 'string', 'max:20', Rule::unique('master_kecamatan', 'kode')->where('kabupaten_id', $this->input('kabupaten_id'))],
            'nama' => ['required', 'string', 'max:255'],
        ];
    }
}
