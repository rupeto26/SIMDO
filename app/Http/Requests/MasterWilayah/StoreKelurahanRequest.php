<?php

namespace App\Http\Requests\MasterWilayah;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKelurahanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kecamatan_id' => ['required', 'exists:master_kecamatan,id'],
            'kode' => ['required', 'string', 'max:20', Rule::unique('master_kelurahan', 'kode')->where('kecamatan_id', $this->input('kecamatan_id'))],
            'nama' => ['required', 'string', 'max:255'],
        ];
    }
}
