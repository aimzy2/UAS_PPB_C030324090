<?php

namespace Database\Factories;

use App\Models\PendaftarSekolah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PendaftarSekolah>
 */
class PendaftarSekolahFactory extends Factory
{
    protected $model = PendaftarSekolah::class;

    public function definition(): array
    {
        $sekolahList = ['SMAN 1 Jakarta', 'SMAN 2 Bandung', 'SMKN 3 Surabaya', 'MAN 1 Yogyakarta', 'SMAN 5 Semarang', 'SMKN 1 Malang', 'SMAN 3 Medan', 'MAN 2 Makassar'];
        $jurusanList = ['IPA', 'IPS', 'Bahasa', 'Teknik Komputer dan Jaringan', 'Akuntansi', 'Multimedia', 'Keagamaan'];

        return [
            'asal_sekolah' => fake()->randomElement($sekolahList),
            'jurusan' => fake()->randomElement($jurusanList),
            'tahun_lulus' => fake()->numberBetween(2024, 2026),
            'nilai_rata_rata' => fake()->randomFloat(2, 70.00, 98.00),
        ];
    }
}
