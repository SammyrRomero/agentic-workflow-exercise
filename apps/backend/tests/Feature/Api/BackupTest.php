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

    $loginResponse = $this->postJson('/api/login', [
        'username' => 'admin',
        'password' => 'admin123',
    ]);

    $this->token = $loginResponse['data']['token'];
    $this->headers = ['Authorization' => "Bearer {$this->token}"];
});

it('can create a backup', function () {
    $response = $this->withHeaders($this->headers)->postJson('/api/backup');

    $response->assertStatus(201)
        ->assertJsonStructure([
            'success', 'data' => ['message', 'backup' => ['id', 'filename', 'file_size', 'created_at']], 'error',
        ])
        ->assertJson(['success' => true, 'error' => null]);
});

it('can list backups', function () {
    $this->withHeaders($this->headers)->postJson('/api/backup');

    $response = $this->withHeaders($this->headers)->getJson('/api/backup');

    $response->assertStatus(200)
        ->assertJsonStructure(['success', 'data' => ['backups', 'last_backup_at'], 'error'])
        ->assertJson(['success' => true, 'error' => null]);
});

it('returns last backup timestamp', function () {
    $this->withHeaders($this->headers)->postJson('/api/backup');

    $response = $this->withHeaders($this->headers)->getJson('/api/backup');

    expect($response['data']['last_backup_at'])->not->toBeNull();
    expect($response['data']['backups'])->toBeArray();
});

it('requires authentication for backup endpoints', function () {
    $response = $this->postJson('/api/backup');
    $response->assertStatus(401);

    $response = $this->getJson('/api/backup');
    $response->assertStatus(401);
});
