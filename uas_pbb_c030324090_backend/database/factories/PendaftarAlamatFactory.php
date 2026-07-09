<?php

namespace Database\Factories;

use App\Models\PendaftarAlamat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PendaftarAlamat>
 */
class PendaftarAlamatFactory extends Factory
{
    protected $model = PendaftarAlamat::class;

    public function definition(): array
    {
        return [
            'alamat_lengkap' => fake()->streetAddress(),
            'rt_rw' => fake()->numerify('0##/0##'),
            'kecamatan' => fake()->citySuffix() . ' ' . fake()->lastName(),
            'kabupaten_kota' => fake()->city(),
            'provinsi' => fake()->state(),
            'kode_pos' => fake()->numerify('#####'),
        ];
    }
}
