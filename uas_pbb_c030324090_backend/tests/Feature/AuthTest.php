<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    // ==================== REGISTER ====================

    public function test_register_success(): void
    {
        $response = $this->postJson('/api/register', [
            'name'                  => 'Budi Santoso',
            'email'                 => 'budi@test.com',
            'password'              => 'Password1',
            'password_confirmation' => 'Password1',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => ['user' => ['id', 'name', 'email', 'role'], 'no_pendaftaran', 'token'],
            ])
            ->assertJsonPath('data.user.role', 'mahasiswa')
            ->assertJsonPath('data.user.email', 'budi@test.com');

        $this->assertDatabaseHas('users', ['email' => 'budi@test.com', 'role' => 'mahasiswa']);
        $this->assertDatabaseHas('pendaftar_profile', ['user_id' => $response->json('data.user.id')]);
    }

    public function test_register_validation_fails(): void
    {
        $this->postJson('/api/register', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_register_email_unique(): void
    {
        User::factory()->create(['email' => 'taken@test.com']);

        $this->postJson('/api/register', [
            'name' => 'Test', 'email' => 'taken@test.com',
            'password' => 'Password1', 'password_confirmation' => 'Password1',
        ])->assertStatus(422)->assertJsonValidationErrors(['email']);
    }

    public function test_register_password_weak(): void
    {
        // Too short
        $this->postJson('/api/register', [
            'name' => 'Test', 'email' => 'a@test.com',
            'password' => 'abc1', 'password_confirmation' => 'abc1',
        ])->assertStatus(422)->assertJsonValidationErrors(['password']);

        // No numbers
        $this->postJson('/api/register', [
            'name' => 'Test', 'email' => 'b@test.com',
            'password' => 'abcdefgh', 'password_confirmation' => 'abcdefgh',
        ])->assertStatus(422)->assertJsonValidationErrors(['password']);
    }

    // ==================== LOGIN ====================

    public function test_login_success(): void
    {
        User::factory()->create([
            'email'    => 'login@test.com',
            'password' => bcrypt('Password1'),
        ]);

        $this->postJson('/api/login', [
            'email' => 'login@test.com', 'password' => 'Password1',
        ])->assertOk()
          ->assertJsonStructure(['message', 'data' => ['user', 'token']]);
    }

    public function test_login_wrong_credentials(): void
    {
        User::factory()->create(['email' => 'x@test.com', 'password' => bcrypt('Password1')]);

        $this->postJson('/api/login', [
            'email' => 'x@test.com', 'password' => 'WrongPass1',
        ])->assertStatus(422);
    }

    // ==================== LOGOUT ====================

    public function test_logout_success(): void
    {
        $user  = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $this->withHeaders(['Authorization' => "Bearer $token", 'Accept' => 'application/json'])
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Logout berhasil.');
    }

    // ==================== ME ====================

    public function test_me_returns_user_data(): void
    {
        $user  = User::factory()->create(['role' => 'mahasiswa']);
        $token = $user->createToken('test')->plainTextToken;

        $this->withHeaders(['Authorization' => "Bearer $token", 'Accept' => 'application/json'])
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonStructure(['data' => ['user', 'completeness']]);
    }

    public function test_unauthenticated_access_rejected(): void
    {
        $this->getJson('/api/me')->assertStatus(401);
    }
}
