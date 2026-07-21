<?php

beforeEach(function () {
    $this->seed();

    $loginResponse = $this->postJson('/api/login', [
        'username' => 'admin',
        'password' => 'admin123',
    ]);

    $this->token = $loginResponse['data']['token'];
    $this->headers = ['Authorization' => "Bearer {$this->token}"];
});

it('can get settings', function () {
    $response = $this->withHeaders($this->headers)->getJson('/api/settings');

    $response->assertStatus(200)
        ->assertJsonStructure(['success', 'data' => ['settings'], 'error'])
        ->assertJson(['success' => true, 'error' => null]);
});

it('returns settings grouped by category', function () {
    $response = $this->withHeaders($this->headers)->getJson('/api/settings');

    $settings = $response['data']['settings'];
    expect($settings)->toHaveKeys(['general', 'payment', 'system']);
});

it('can update settings', function () {
    $response = $this->withHeaders($this->headers)->putJson('/api/settings', [
        'association_name' => 'Updated Association',
        'default_membership_fee' => '200',
    ]);

    $response->assertStatus(200)
        ->assertJson(['success' => true, 'data' => ['message' => 'Settings updated successfully.']]);

    $getResponse = $this->withHeaders($this->headers)->getJson('/api/settings');
    expect($getResponse['data']['settings']['general']['association_name'])->toBe('Updated Association');
});

it('validates required settings fields', function () {
    $response = $this->withHeaders($this->headers)->putJson('/api/settings', [
        'association_name' => '',
    ]);

    $response->assertStatus(422);
});

it('requires authentication for settings endpoints', function () {
    $response = $this->getJson('/api/settings');
    $response->assertStatus(401);

    $response = $this->putJson('/api/settings', []);
    $response->assertStatus(401);
});
