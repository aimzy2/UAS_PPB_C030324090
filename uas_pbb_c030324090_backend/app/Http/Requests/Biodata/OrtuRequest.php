<?php

namespace App\Http\Requests\Biodata;

use Illuminate\Foundation\Http\FormRequest;

class OrtuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_ayah'      => ['nullable', 'string', 'max:255'],
            'nama_ibu'       => ['nullable', 'string', 'max:255'],
            'pekerjaan_ayah' => ['nullable', 'string', 'max:255'],
            'pekerjaan_ibu'  => ['nullable', 'string', 'max:255'],
            'penghasilan'    => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'no_hp_wali'     => ['nullable', 'string', 'regex:/^08[0-9]{8,11}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'penghasilan.numeric' => 'Penghasilan harus berupa angka.',
            'penghasilan.min'     => 'Penghasilan tidak boleh negatif.',
            'no_hp_wali.regex'    => 'No. HP wali harus format Indonesia (contoh: 08xxxxxxxxxx).',
        ];
    }
}
