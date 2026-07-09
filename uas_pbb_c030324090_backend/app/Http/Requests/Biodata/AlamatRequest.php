<?php

namespace App\Http\Requests\Biodata;

use Illuminate\Foundation\Http\FormRequest;

class AlamatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alamat_lengkap' => ['nullable', 'string', 'max:500'],
            'rt_rw'          => ['nullable', 'string', 'max:10'],
            'kecamatan'      => ['nullable', 'string', 'max:255'],
            'kabupaten_kota' => ['nullable', 'string', 'max:255'],
            'provinsi'       => ['nullable', 'string', 'max:255'],
            'kode_pos'       => ['nullable', 'string', 'regex:/^\d{5}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_pos.regex' => 'Kode pos harus 5 digit angka.',
        ];
    }
}
