<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    User::factory()->create([
        'username' => 'admin',
        'name' => 'Administrator',
        'email' => 'admin@seniors-association.org',
        'password' => Hash::make('admin123'),
        'role' => 'admin',
    ]);
});

it('can login with valid credentials', function () {
    $response = $this->postJson('/api/login', [
        'username' => 'admin',
        'password' => 'admin123',
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'data' => ['token', 'user'],
            'error',
        ])
        ->assertJson([
            'success' => true,
            'error' => null,
        ]);

    expect($response['data']['user']['username'])->toBe('admin');
    expect($response['data']['user']['role'])->toBe('admin');
});

it('cannot login with invalid password', function () {
    $response = $this->postJson('/api/login', [
        'username' => 'admin',
        'password' => 'wrongpassword',
    ]);

    $response->assertStatus(401)
        ->assertJson([
            'success' => false,
            'data' => null,
            'error' => 'The provided credentials are incorrect.',
        ]);
});

it('cannot login with non-existent username', function () {
    $response = $this->postJson('/api/login', [
        'username' => 'nonexistent',
        'password' => 'admin123',
    ]);

    $response->assertStatus(401)
        ->assertJson([
            'success' => false,
            'data' => null,
            'error' => 'The provided credentials are incorrect.',
        ]);
});

it('can logout', function () {
    $loginResponse = $this->postJson('/api/login', [
        'username' => 'admin',
        'password' => 'admin123',
    ]);

    $token = $loginResponse['data']['token'];

    $response = $this->withHeader('Authorization', "Bearer $token")
        ->postJson('/api/logout');

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
        ]);
});

it('can get authenticated user', function () {
    $loginResponse = $this->postJson('/api/login', [
        'username' => 'admin',
        'password' => 'admin123',
    ]);

    $token = $loginResponse['data']['token'];

    $response = $this->withHeader('Authorization', "Bearer $token")
        ->getJson('/api/user');

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'data' => [
                'username' => 'admin',
                'role' => 'admin',
            ],
            'error' => null,
        ]);
});

it('cannot access protected route without token', function () {
    $response = $this->getJson('/api/user');

    $response->assertStatus(401);
});

it('health check returns success', function () {
    $response = $this->getJson('/api/health');

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'data' => ['status' => 'healthy'],
            'error' => null,
        ]);
});
