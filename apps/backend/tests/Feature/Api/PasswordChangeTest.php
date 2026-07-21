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

it('can change password successfully', function () {
    $response = $this->withHeaders($this->headers)->postJson('/api/password/change', [
        'current_password' => 'admin123',
        'new_password' => 'NewAdmin456',
        'new_password_confirmation' => 'NewAdmin456',
    ]);

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'data' => ['message' => 'Password updated successfully.'],
            'error' => null,
        ]);

    $logoutResponse = $this->withHeaders($this->headers)->postJson('/api/logout');
    $logoutResponse->assertStatus(200);

    $loginResponse = $this->postJson('/api/login', [
        'username' => 'admin',
        'password' => 'NewAdmin456',
    ]);

    $loginResponse->assertStatus(200)
        ->assertJsonStructure(['success', 'data' => ['token', 'user'], 'error']);
});

it('rejects incorrect current password', function () {
    $response = $this->withHeaders($this->headers)->postJson('/api/password/change', [
        'current_password' => 'wrongpassword',
        'new_password' => 'NewAdmin456',
        'new_password_confirmation' => 'NewAdmin456',
    ]);

    $response->assertStatus(422)
        ->assertJson([
            'success' => false,
            'data' => null,
            'error' => 'Current password is incorrect.',
        ]);
});

it('rejects mismatched password confirmation', function () {
    $response = $this->withHeaders($this->headers)->postJson('/api/password/change', [
        'current_password' => 'admin123',
        'new_password' => 'NewAdmin456',
        'new_password_confirmation' => 'Different456',
    ]);

    $response->assertStatus(422);
});

it('requires authentication for password change', function () {
    $response = $this->postJson('/api/password/change', [
        'current_password' => 'admin123',
        'new_password' => 'NewAdmin456',
        'new_password_confirmation' => 'NewAdmin456',
    ]);

    $response->assertStatus(401);
});
