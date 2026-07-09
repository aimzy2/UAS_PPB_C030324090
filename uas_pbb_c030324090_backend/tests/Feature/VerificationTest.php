<?php

namespace Tests\Feature;

use App\Models\PendaftarProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VerificationTest extends TestCase
{
    use RefreshDatabase;

    private function createMahasiswa(): array
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);
        $token = $user->createToken('test')->plainTextToken;
        PendaftarProfile::create(['user_id' => $user->id, 'nama' => $user->name]);
        return [$user, $token];
    }

    private function h(string $token): array
    {
        return ['Authorization' => "Bearer $token", 'Accept' => 'application/json'];
    }

    /**
     * FR-10: Data yang sudah diverifikasi tidak bisa diubah oleh mahasiswa.
     */
    public function test_verified_profile_blocks_update(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $user->profile->update(['status_verifikasi' => 'diverifikasi']);

        $this->withHeaders($this->h($token))
            ->putJson('/api/biodata/profile', ['nama' => 'Changed'])
            ->assertStatus(403);
    }

    public function test_verified_blocks_alamat_update(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $user->profile->update(['status_verifikasi' => 'diverifikasi']);

        $this->withHeaders($this->h($token))
            ->putJson('/api/biodata/alamat', ['alamat_lengkap' => 'Jl. Baru'])
            ->assertStatus(403);
    }

    public function test_verified_blocks_ortu_update(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $user->profile->update(['status_verifikasi' => 'diverifikasi']);

        $this->withHeaders($this->h($token))
            ->putJson('/api/biodata/ortu', ['nama_ayah' => 'Test'])
            ->assertStatus(403);
    }

    /**
     * Status 'menunggu' masih bisa update.
     */
    public function test_unverified_allows_update(): void
    {
        [$user, $token] = $this->createMahasiswa();
        // Default status = 'menunggu'

        $this->withHeaders($this->h($token))
            ->putJson('/api/biodata/profile', ['nama' => 'Budi'])
            ->assertOk();
    }

    /**
     * Status 'ditolak' masih bisa update (agar bisa diperbaiki).
     */
    public function test_rejected_allows_update(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $user->profile->update(['status_verifikasi' => 'ditolak']);

        $this->withHeaders($this->h($token))
            ->putJson('/api/biodata/profile', ['nama' => 'Diperbaiki'])
            ->assertOk();
    }
}
