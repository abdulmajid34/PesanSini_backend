<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;

class AuthTest extends TestCase
{
    public function test_user_can_register()
    {
        $response = $this->postJson('/api/v1/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone' => '08123456789'
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['user', 'token']]);
    }

    public function test_user_can_login()
    {
        $user = User::factory()->create([
            'email' => 'logintest@example.com',
            'password' => bcrypt('password123')
        ]);
        $user->assignRole('customer');

        $response = $this->postJson('/api/v1/login', [
            'email' => 'logintest@example.com',
            'password' => 'password123'
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['token']]);
    }
}
