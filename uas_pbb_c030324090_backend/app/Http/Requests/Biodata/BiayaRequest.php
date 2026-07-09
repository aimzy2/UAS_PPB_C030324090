<?php

namespace App\Http\Requests\Biodata;

use Illuminate\Foundation\Http\FormRequest;

class BiayaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rencana_tinggal' => ['nullable', 'string', 'in:kos,kontrak,rumah_ortu,asrama'],
            'estimasi_biaya'  => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'rencana_tinggal.in'     => 'Rencana tinggal harus salah satu dari: kos, kontrak, rumah_ortu, asrama.',
            'estimasi_biaya.numeric' => 'Estimasi biaya harus berupa angka.',
            'estimasi_biaya.min'     => 'Estimasi biaya tidak boleh negatif.',
        ];
    }
}
