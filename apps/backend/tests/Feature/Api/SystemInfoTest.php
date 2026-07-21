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

it('returns system information with all fields', function () {
    $response = $this->withHeaders($this->headers)->getJson('/api/system/info');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'data' => [
                'system_name',
                'system_version',
                'database_type',
                'database_file_location',
                'database_file_size',
                'laravel_version',
                'php_version',
                'application_environment',
                'last_backup_at',
            ],
            'error',
        ])
        ->assertJson(['success' => true, 'error' => null]);
});

it('returns SQLite as database type', function () {
    $response = $this->withHeaders($this->headers)->getJson('/api/system/info');

    expect($response['data']['database_type'])->toBe('SQLite');
});

it('shows no backups message when no backup exists', function () {
    $response = $this->withHeaders($this->headers)->getJson('/api/system/info');

    expect($response['data']['last_backup_at'])->toBe('No backups have been created');
});

it('shows last backup timestamp after creating a backup', function () {
    $this->withHeaders($this->headers)->postJson('/api/backup');

    $response = $this->withHeaders($this->headers)->getJson('/api/system/info');

    expect($response['data']['last_backup_at'])->not->toBe('No backups have been created');
    expect($response['data']['last_backup_at'])->not->toBeNull();
});

it('requires authentication for system info', function () {
    $response = $this->getJson('/api/system/info');
    $response->assertStatus(401);
});
