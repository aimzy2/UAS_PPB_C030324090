<?php

namespace Database\Seeders;

use App\Models\PendaftarAlamat;
use App\Models\PendaftarBiaya;
use App\Models\PendaftarOrtu;
use App\Models\PendaftarProfile;
use App\Models\PendaftarSekolah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        // 1. Create Admin user
        User::factory()->admin()->create([
            'name' => 'Admin PMB',
            'email' => 'admin@pmb.test',
            'password' => Hash::make('admin123'),
        ]);

        // 2. Create 5 dummy mahasiswa with complete biodata
        User::factory()
            ->count(5)
            ->mahasiswa()
            ->create()
            ->each(function (User $user) {
                PendaftarProfile::factory()->create([
                    'user_id' => $user->id,
                    'nama' => $user->name,
                ]);

                PendaftarAlamat::factory()->create([
                    'user_id' => $user->id,
                ]);

                PendaftarOrtu::factory()->create([
                    'user_id' => $user->id,
                ]);

                PendaftarSekolah::factory()->create([
                    'user_id' => $user->id,
                ]);

                PendaftarBiaya::factory()->create([
                    'user_id' => $user->id,
                ]);
            });
    }
}
