<?php

namespace Tests\Feature;

use App\Models\PendaftarProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BiodataTest extends TestCase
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

    public function test_get_profile(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $this->withHeaders($this->h($token))
            ->getJson('/api/biodata/profile')
            ->assertOk()
            ->assertJsonStructure(['data']);
    }

    public function test_update_profile_success(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $this->withHeaders($this->h($token))
            ->putJson('/api/biodata/profile', [
                'nama' => 'Budi Updated', 'nik' => '1234567890123456',
                'nisn' => '1234567890', 'no_hp' => '081234567890',
            ])
            ->assertOk()
            ->assertJsonPath('message', 'Data profile berhasil disimpan.');
    }

    public function test_update_profile_nik_validation(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $this->withHeaders($this->h($token))
            ->putJson('/api/biodata/profile', ['nama' => 'Test', 'nik' => '123'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nik']);
    }

    public function test_update_profile_nisn_validation(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $this->withHeaders($this->h($token))
            ->putJson('/api/biodata/profile', ['nama' => 'Test', 'nisn' => '12345'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nisn']);
    }

    public function test_update_profile_phone_validation(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $this->withHeaders($this->h($token))
            ->putJson('/api/biodata/profile', ['nama' => 'Test', 'no_hp' => '12345'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['no_hp']);
    }

    public function test_update_alamat_success(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $this->withHeaders($this->h($token))
            ->putJson('/api/biodata/alamat', [
                'alamat_lengkap' => 'Jl. Merdeka No. 1', 'kecamatan' => 'Coblong',
                'kabupaten_kota' => 'Bandung', 'provinsi' => 'Jawa Barat', 'kode_pos' => '40132',
            ])
            ->assertOk();
    }

    public function test_update_ortu_success(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $this->withHeaders($this->h($token))
            ->putJson('/api/biodata/ortu', [
                'nama_ayah' => 'Pak Budi', 'nama_ibu' => 'Bu Sari',
                'pekerjaan_ayah' => 'PNS', 'penghasilan' => 5000000,
            ])
            ->assertOk();
    }

    public function test_update_sekolah_success(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $this->withHeaders($this->h($token))
            ->putJson('/api/biodata/sekolah', [
                'asal_sekolah' => 'SMAN 1 Bandung', 'jurusan' => 'IPA',
                'tahun_lulus' => 2026, 'nilai_rata_rata' => 85.5,
            ])
            ->assertOk();
    }

    public function test_update_sekolah_nilai_invalid(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $this->withHeaders($this->h($token))
            ->putJson('/api/biodata/sekolah', [
                'asal_sekolah' => 'Test', 'nilai_rata_rata' => 150,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nilai_rata_rata']);
    }

    public function test_update_biaya_success(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $this->withHeaders($this->h($token))
            ->putJson('/api/biodata/biaya', [
                'rencana_tinggal' => 'kos', 'estimasi_biaya' => 1500000,
            ])
            ->assertOk();
    }

    public function test_summary_returns_progress(): void
    {
        [$user, $token] = $this->createMahasiswa();
        $this->withHeaders($this->h($token))
            ->getJson('/api/biodata/summary')
            ->assertOk()
            ->assertJsonStructure([
                'data' => ['no_pendaftaran', 'status_verifikasi', 'tabs', 'total_percentage', 'completed_tabs', 'total_tabs'],
            ]);
    }

    public function test_admin_cannot_access_biodata(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $token = $admin->createToken('test')->plainTextToken;

        $this->withHeaders($this->h($token))
            ->getJson('/api/biodata/summary')
            ->assertStatus(403);
    }
}
