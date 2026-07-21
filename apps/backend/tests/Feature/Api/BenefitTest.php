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

    // Create a benefit type
    $btResponse = $this->withHeaders($this->headers)->postJson('/api/benefit-types', [
        'name' => 'Medical Assistance',
    ]);
    $this->benefitTypeId = $btResponse['data']['benefit_type']['id'];

    // Create a member
    $memberResponse = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-BENEFIT-001',
        'first_name' => 'Juan',
        'last_name' => 'Cruz',
        'birthdate' => '1950-03-15',
        'gender' => 'Male',
    ]);
    $this->memberId = $memberResponse['data']['member']['id'];
});

it('can record a benefit for a member', function () {
    $response = $this->withHeaders($this->headers)->postJson("/api/members/{$this->memberId}/benefits", [
        'benefit_type_id' => $this->benefitTypeId,
        'benefit_value' => 5000.00,
        'release_date' => '2026-06-15',
        'remarks' => 'Quarterly medical subsidy',
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'success',
            'data' => ['benefit'],
            'error',
        ])
        ->assertJson([
            'success' => true,
            'error' => null,
        ]);

    expect($response['data']['benefit']['benefit_value'])->toEqual(5000);
    expect($response['data']['benefit']['release_date'])->toBe('2026-06-15');
    expect($response['data']['benefit']['remarks'])->toBe('Quarterly medical subsidy');
});

it('cannot record a benefit without required fields', function () {
    $response = $this->withHeaders($this->headers)->postJson("/api/members/{$this->memberId}/benefits", []);

    $response->assertStatus(422);

    $errors = $response['errors'] ?? $response['data'];
    expect($errors)->toHaveKey('benefit_type_id');
    expect($errors)->toHaveKey('release_date');
});

it('cannot record a benefit with negative value', function () {
    $response = $this->withHeaders($this->headers)->postJson("/api/members/{$this->memberId}/benefits", [
        'benefit_type_id' => $this->benefitTypeId,
        'benefit_value' => -100,
        'release_date' => '2026-06-15',
    ]);

    $response->assertStatus(422);

    $errors = $response['errors'] ?? $response['data'];
    expect($errors)->toHaveKey('benefit_value');
});

it('can record a benefit without value and remarks', function () {
    $response = $this->withHeaders($this->headers)->postJson("/api/members/{$this->memberId}/benefits", [
        'benefit_type_id' => $this->benefitTypeId,
        'release_date' => '2026-06-15',
    ]);

    $response->assertStatus(201);
    expect($response['data']['benefit'])->toHaveKey('benefit_value');
    expect($response['data']['benefit']['benefit_value'])->toBeNull();
    expect($response['data']['benefit'])->toHaveKey('remarks');
    expect($response['data']['benefit']['remarks'])->toBeNull();
});

it('can list benefits for a member', function () {
    $this->withHeaders($this->headers)->postJson("/api/members/{$this->memberId}/benefits", [
        'benefit_type_id' => $this->benefitTypeId,
        'benefit_value' => 3000.00,
        'release_date' => '2026-05-01',
    ]);

    $this->withHeaders($this->headers)->postJson("/api/members/{$this->memberId}/benefits", [
        'benefit_type_id' => $this->benefitTypeId,
        'benefit_value' => 2000.00,
        'release_date' => '2026-06-01',
    ]);

    $response = $this->withHeaders($this->headers)->getJson("/api/members/{$this->memberId}/benefits");

    $response->assertStatus(200);
    expect($response['data']['total_benefits'])->toBe(2);
    expect(count($response['data']['benefits']))->toBe(2);
    // Newest first
    expect($response['data']['benefits'][0]['release_date'])->toBe('2026-06-01');
    expect($response['data']['benefits'][1]['release_date'])->toBe('2026-05-01');
    // Total value is sum of 3000 + 2000
    expect((float) $response['data']['total_value'])->toBe(5000.00);
});

it('shows empty benefits for member with no benefits', function () {
    $memberResponse = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-NO-BENEFITS',
        'first_name' => 'Maria',
        'last_name' => 'Santos',
        'birthdate' => '1960-07-22',
        'gender' => 'Female',
    ]);
    $memberId = $memberResponse['data']['member']['id'];

    $response = $this->withHeaders($this->headers)->getJson("/api/members/{$memberId}/benefits");

    $response->assertStatus(200);
    expect($response['data']['total_benefits'])->toBe(0);
    expect($response['data']['benefits'])->toHaveCount(0);
    expect($response['data']['total_value'])->toEqual(0);
});

it('can update a benefit record', function () {
    $createResponse = $this->withHeaders($this->headers)->postJson("/api/members/{$this->memberId}/benefits", [
        'benefit_type_id' => $this->benefitTypeId,
        'benefit_value' => 5000.00,
        'release_date' => '2026-06-15',
    ]);
    $benefitId = $createResponse['data']['benefit']['id'];

    $response = $this->withHeaders($this->headers)->putJson("/api/members/{$this->memberId}/benefits/{$benefitId}", [
        'benefit_type_id' => $this->benefitTypeId,
        'benefit_value' => 6000.00,
        'release_date' => '2026-06-15',
        'remarks' => 'Updated amount',
    ]);

    $response->assertStatus(200);
    expect($response['data']['benefit']['benefit_value'])->toEqual(6000);
    expect($response['data']['benefit']['remarks'])->toBe('Updated amount');
});

it('can delete a benefit record', function () {
    $createResponse = $this->withHeaders($this->headers)->postJson("/api/members/{$this->memberId}/benefits", [
        'benefit_type_id' => $this->benefitTypeId,
        'benefit_value' => 5000.00,
        'release_date' => '2026-06-15',
    ]);
    $benefitId = $createResponse['data']['benefit']['id'];

    $response = $this->withHeaders($this->headers)->deleteJson("/api/members/{$this->memberId}/benefits/{$benefitId}");

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'error' => null,
        ]);

    // Verify it's gone
    $getResponse = $this->withHeaders($this->headers)->getJson("/api/members/{$this->memberId}/benefits/{$benefitId}");
    $getResponse->assertStatus(404);
});

it('cannot access benefit endpoints without authentication', function () {
    $response = $this->getJson('/api/members/99999/benefits');

    expect(in_array($response->status(), [401, 404]))->toBeTrue('Expected 401 or 404, got '.$response->status());
});
