<?php

namespace App\Http\Requests\Biodata;

use Illuminate\Foundation\Http\FormRequest;

class SekolahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'asal_sekolah'   => ['nullable', 'string', 'max:255'],
            'jurusan'        => ['nullable', 'string', 'max:255'],
            'tahun_lulus'    => ['nullable', 'integer', 'min:2000', 'max:' . (date('Y') + 1)],
            'nilai_rata_rata' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'tahun_lulus.integer'      => 'Tahun lulus harus berupa angka.',
            'tahun_lulus.min'          => 'Tahun lulus tidak valid.',
            'tahun_lulus.max'          => 'Tahun lulus tidak boleh melebihi tahun depan.',
            'nilai_rata_rata.numeric'  => 'Nilai rata-rata harus berupa angka.',
            'nilai_rata_rata.min'      => 'Nilai rata-rata minimal 0.',
            'nilai_rata_rata.max'      => 'Nilai rata-rata maksimal 100.',
        ];
    }
}
