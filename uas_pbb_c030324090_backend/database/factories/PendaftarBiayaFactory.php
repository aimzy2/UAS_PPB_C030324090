<?php

namespace Database\Factories;

use App\Models\PendaftarBiaya;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PendaftarBiaya>
 */
class PendaftarBiayaFactory extends Factory
{
    protected $model = PendaftarBiaya::class;

    public function definition(): array
    {
        return [
            'rencana_tinggal' => fake()->randomElement(['kos', 'kontrak', 'rumah_ortu', 'asrama']),
            'estimasi_biaya' => fake()->randomFloat(2, 500000, 3000000),
        ];
    }
}
