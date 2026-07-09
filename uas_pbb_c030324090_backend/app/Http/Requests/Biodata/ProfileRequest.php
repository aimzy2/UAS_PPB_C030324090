<?php

namespace App\Http\Requests\Biodata;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nisn'           => ['nullable', 'string', 'regex:/^\d{10}$/'],
            'nama'           => ['sometimes', 'required', 'string', 'max:255'],
            'nik'            => ['nullable', 'string', 'regex:/^\d{16}$/'],
            'npwp'           => ['nullable', 'string', 'max:30'],
            'tempat_lahir'   => ['nullable', 'string', 'max:255'],
            'tanggal_lahir'  => ['nullable', 'date', 'before:today'],
            'agama'          => ['nullable', 'string', 'in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu'],
            'jenis_kelamin'  => ['nullable', 'string', 'in:L,P'],
            'golongan_darah' => ['nullable', 'string', 'in:A,B,AB,O'],
            'no_hp'          => ['nullable', 'string', 'regex:/^08[0-9]{8,11}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'nisn.regex'           => 'NISN harus 10 digit angka.',
            'nik.regex'            => 'NIK harus 16 digit angka.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'agama.in'             => 'Agama tidak valid.',
            'jenis_kelamin.in'     => 'Jenis kelamin harus L atau P.',
            'golongan_darah.in'    => 'Golongan darah harus A, B, AB, atau O.',
            'no_hp.regex'          => 'No. HP harus format Indonesia (contoh: 08xxxxxxxxxx).',
        ];
    }
}
