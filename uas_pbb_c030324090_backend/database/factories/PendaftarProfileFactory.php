<?php

namespace Database\Factories;

use App\Models\PendaftarProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PendaftarProfile>
 */
class PendaftarProfileFactory extends Factory
{
    protected $model = PendaftarProfile::class;

    public function definition(): array
    {
        $agamaList = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
        $golDarahList = ['A', 'B', 'AB', 'O'];

        return [
            'nisn' => fake()->numerify('##########'),
            'nama' => fake()->name(),
            'nik' => fake()->numerify('################'),
            'npwp' => fake()->optional(0.3)->numerify('##.###.###.#-###.###'),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->dateTimeBetween('-25 years', '-17 years')->format('Y-m-d'),
            'agama' => fake()->randomElement($agamaList),
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'golongan_darah' => fake()->randomElement($golDarahList),
            'no_hp' => fake()->numerify('08##########'),
            'status_verifikasi' => 'menunggu',
            'catatan_verifikasi' => null,
        ];
    }
}
