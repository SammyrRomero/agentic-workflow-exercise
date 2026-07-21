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

it('can create a member', function () {
    $response = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-2024-0001',
        'first_name' => 'Juan',
        'last_name' => 'Cruz',
        'birthdate' => '1950-03-15',
        'gender' => 'Male',
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'success',
            'data' => ['member'],
            'error',
        ])
        ->assertJson([
            'success' => true,
            'error' => null,
        ]);

    expect($response['data']['member']['psca_number'])->toBe('PSCA-2024-0001');
    expect($response['data']['member']['age'])->toBeInt();
});

it('can create a member with optional OSCA fields', function () {
    $response = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-OSCA-001',
        'osca_number' => 'OSCA-001',
        'osca_date_issued' => '2024-01-15',
        'first_name' => 'Maria',
        'last_name' => 'Santos',
        'birthdate' => '1960-07-22',
        'gender' => 'Female',
    ]);

    $response->assertStatus(201);
    expect($response['data']['member']['osca_number'])->toBe('OSCA-001');
    expect($response['data']['member']['osca_date_issued'])->toBe('2024-01-15');
});

it('cannot create a member without required fields', function () {
    $response = $this->withHeaders($this->headers)->postJson('/api/members', []);

    $response->assertStatus(422);

    $errors = $response['errors'] ?? $response['data'];
    expect($errors)->toHaveKeys(['psca_number', 'first_name', 'last_name', 'birthdate', 'gender']);
});

it('cannot create a member with duplicate psca_number', function () {
    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-2024-0001',
        'first_name' => 'Juan',
        'last_name' => 'Cruz',
        'birthdate' => '1950-03-15',
        'gender' => 'Male',
    ]);

    $response = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-2024-0001',
        'first_name' => 'Maria',
        'last_name' => 'Santos',
        'birthdate' => '1960-07-22',
        'gender' => 'Female',
    ]);

    $response->assertStatus(422);

    $errors = $response['errors'] ?? $response['data'];
    expect($errors)->toHaveKey('psca_number');
});

it('cannot create a member with duplicate osca_number', function () {
    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-DUP-OSCA-001',
        'osca_number' => 'OSCA-DUP-001',
        'first_name' => 'First',
        'last_name' => 'User',
        'birthdate' => '1950-01-01',
        'gender' => 'Male',
    ]);

    $response = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-DUP-OSCA-002',
        'osca_number' => 'OSCA-DUP-001',
        'first_name' => 'Second',
        'last_name' => 'User',
        'birthdate' => '1950-01-01',
        'gender' => 'Female',
    ]);

    $response->assertStatus(422);

    $errors = $response['errors'] ?? $response['data'];
    expect($errors)->toHaveKey('osca_number');
});

it('cannot create a member with osca_date_issued without osca_number', function () {
    $response = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-NOOSCA-001',
        'osca_date_issued' => '2024-01-15',
        'first_name' => 'Test',
        'last_name' => 'User',
        'birthdate' => '1950-01-01',
        'gender' => 'Male',
    ]);

    $response->assertStatus(422);
});

it('can create a member with PhilSys Number and RRN', function () {
    $response = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-PHIL-001',
        'philsys_number' => '1234-567890-1234',
        'rrn' => 'RRN-2024-0001',
        'first_name' => 'Jose',
        'last_name' => 'Rizal',
        'birthdate' => '1950-01-01',
        'gender' => 'Male',
    ]);

    $response->assertStatus(201);

    expect($response['data']['member']['philsys_number'])->toBe('1234-567890-1234');
    expect($response['data']['member']['rrn'])->toBe('RRN-2024-0001');
});

it('can create a member with PhilSys Number starting with zero', function () {
    $response = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-ZERO-001',
        'philsys_number' => '0123-456789-0123',
        'first_name' => 'Zero',
        'last_name' => 'Start',
        'birthdate' => '1950-06-15',
        'gender' => 'Male',
    ]);

    $response->assertStatus(201);

    expect($response['data']['member']['philsys_number'])->toBe('0123-456789-0123');
});

it('cannot create a member with future birthdate', function () {
    $response = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-2024-0002',
        'first_name' => 'Test',
        'last_name' => 'User',
        'birthdate' => now()->addYear()->format('Y-m-d'),
        'gender' => 'Male',
    ]);

    $response->assertStatus(422);
});

it('can view a member profile', function () {
    $createResponse = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-2024-0003',
        'first_name' => 'Pedro',
        'last_name' => 'Garcia',
        'birthdate' => '1945-01-10',
        'gender' => 'Male',
    ]);

    $memberId = $createResponse['data']['member']['id'];

    $response = $this->withHeaders($this->headers)->getJson("/api/members/{$memberId}");

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'error' => null,
        ]);

    expect($response['data']['member']['psca_number'])->toBe('PSCA-2024-0003');
    expect($response['data']['member']['age'])->toBeInt();
});

it('can update a member', function () {
    $createResponse = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-2024-0004',
        'first_name' => 'Ana',
        'last_name' => 'Reyes',
        'birthdate' => '1955-06-20',
        'gender' => 'Female',
    ]);

    $memberId = $createResponse['data']['member']['id'];

    $response = $this->withHeaders($this->headers)->putJson("/api/members/{$memberId}", [
        'last_name' => 'Mendoza',
        'contact_number' => '09171234567',
    ]);

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'error' => null,
        ]);

    expect($response['data']['member']['last_name'])->toBe('Mendoza');
    expect($response['data']['member']['contact_number'])->toBe('09171234567');
});

it('can soft delete a member', function () {
    $createResponse = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-2024-0005',
        'first_name' => 'Jose',
        'last_name' => 'Rizal',
        'birthdate' => '1950-12-30',
        'gender' => 'Male',
    ]);

    $memberId = $createResponse['data']['member']['id'];

    $response = $this->withHeaders($this->headers)->deleteJson("/api/members/{$memberId}");

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'error' => null,
        ]);

    $getResponse = $this->withHeaders($this->headers)->getJson("/api/members/{$memberId}");
    $getResponse->assertStatus(404);
});

it('can restore a soft-deleted member', function () {
    $createResponse = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-2024-0006',
        'first_name' => 'Marcos',
        'last_name' => 'Dela Cruz',
        'birthdate' => '1965-05-05',
        'gender' => 'Male',
    ]);

    $memberId = $createResponse['data']['member']['id'];

    $this->withHeaders($this->headers)->deleteJson("/api/members/{$memberId}");

    $response = $this->withHeaders($this->headers)->patchJson("/api/members/{$memberId}/restore");

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'error' => null,
        ]);

    expect($response['data']['member']['id'])->toBe($memberId);
});

it('can list members with default pagination of 15', function () {
    foreach (range(1, 25) as $i) {
        $this->withHeaders($this->headers)->postJson('/api/members', [
            'psca_number' => 'PSCA-'.str_pad((string) (1000 + $i), 4, '0', STR_PAD_LEFT),
            'first_name' => "Member{$i}",
            'last_name' => 'Test',
            'birthdate' => '1950-01-01',
            'gender' => 'Male',
        ]);
    }

    $response = $this->withHeaders($this->headers)->getJson('/api/members?page=1');

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'error' => null,
        ]);

    expect($response['data']['pagination']['total'])->toBe(25);
    expect($response['data']['pagination']['per_page'])->toBe(15);
    expect($response['data']['pagination']['current_page'])->toBe(1);
    expect(count($response['data']['members']))->toBe(15);
});

it('can search members by name', function () {
    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-SEARCH-001',
        'first_name' => 'UniqueName',
        'last_name' => 'Searchable',
        'birthdate' => '1950-01-01',
        'gender' => 'Male',
    ]);

    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-SEARCH-002',
        'first_name' => 'Other',
        'last_name' => 'Person',
        'birthdate' => '1950-01-01',
        'gender' => 'Female',
    ]);

    $response = $this->withHeaders($this->headers)->getJson('/api/members?search=UniqueName');

    $response->assertStatus(200);
    expect(count($response['data']['members']))->toBe(1);
    expect($response['data']['members'][0]['first_name'])->toBe('UniqueName');
});

it('can search members by OSCA number', function () {
    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-OSCA-SRCH-001',
        'osca_number' => 'OSCA-SRCH-001',
        'first_name' => 'Alice',
        'last_name' => 'Wonder',
        'birthdate' => '1950-01-01',
        'gender' => 'Female',
    ]);

    $response = $this->withHeaders($this->headers)->getJson('/api/members?search=OSCA-SRCH-001');

    $response->assertStatus(200);
    expect(count($response['data']['members']))->toBe(1);
    expect($response['data']['members'][0]['osca_number'])->toBe('OSCA-SRCH-001');
});

it('can sort members by psca_number ascending', function () {
    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-Z',
        'first_name' => 'Zeta',
        'last_name' => 'Last',
        'birthdate' => '1950-01-01',
        'gender' => 'Male',
    ]);

    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'PSCA-A',
        'first_name' => 'Alpha',
        'last_name' => 'First',
        'birthdate' => '1950-01-01',
        'gender' => 'Female',
    ]);

    $response = $this->withHeaders($this->headers)->getJson('/api/members?sort_by=psca_number&sort_order=asc');

    $response->assertStatus(200);
    $members = $response['data']['members'];
    expect($members[0]['psca_number'])->toBe('PSCA-A');
    expect($members[1]['psca_number'])->toBe('PSCA-Z');
});

it('cannot access member endpoints without authentication', function () {
    $response = $this->getJson('/api/members');

    $response->assertStatus(401);
});
