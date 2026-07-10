<?php

namespace App\Http\Requests\MasterKantah;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKantahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kanwil_id' => ['required', 'exists:master_kanwil,id'],
            'kode' => ['required', 'string', 'max:20', Rule::unique('master_kantah', 'kode')->where('kanwil_id', $this->input('kanwil_id'))],
            'nama' => ['required', 'string', 'max:255'],
        ];
    }
}
