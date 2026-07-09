<?php

namespace Database\Factories;

use App\Models\PendaftarOrtu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PendaftarOrtu>
 */
class PendaftarOrtuFactory extends Factory
{
    protected $model = PendaftarOrtu::class;

    public function definition(): array
    {
        $pekerjaanList = ['PNS', 'Wiraswasta', 'Karyawan Swasta', 'Petani', 'Pedagang', 'Guru', 'Dokter', 'TNI/Polri', 'Buruh', 'Pensiunan'];

        return [
            'nama_ayah' => fake()->name('male'),
            'nama_ibu' => fake()->name('female'),
            'pekerjaan_ayah' => fake()->randomElement($pekerjaanList),
            'pekerjaan_ibu' => fake()->randomElement($pekerjaanList),
            'penghasilan' => fake()->randomFloat(2, 1000000, 15000000),
            'no_hp_wali' => fake()->numerify('08##########'),
        ];
    }
}
