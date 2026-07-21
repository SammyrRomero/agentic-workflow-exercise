<?php

use App\Models\Member;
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
    $this->headers = ['Authorization' => 'Bearer '.$this->token];

    $memberResponse = $this->postJson('/api/members', [
        'psca_number' => 'PSCA-PAY-001',
        'first_name' => 'Payment',
        'last_name' => 'Test',
        'birthdate' => '1950-03-15',
        'gender' => 'Male',
    ], $this->headers);

    $this->member = Member::find($memberResponse['data']['member']['id']);
});

it('can record a payment', function () {
    $response = $this->postJson('/api/members/'.$this->member->id.'/payments', [
        'payment_month' => 1,
        'payment_year' => 2026,
        'receipt_number' => 'REC-001',
        'amount' => 100.00,
    ], $this->headers);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'success',
            'data' => ['payment'],
            'error',
        ])
        ->assertJson([
            'success' => true,
            'error' => null,
        ]);

    expect($response['data']['payment']['receipt_number'])->toBe('REC-001');
    expect($response['data']['payment']['amount'])->toBe('100.00');
    expect($response['data']['payment']['payment_month'])->toBe(1);
    expect($response['data']['payment']['payment_year'])->toBe(2026);
});

it('cannot record a duplicate payment', function () {
    $this->postJson('/api/members/'.$this->member->id.'/payments', [
        'payment_month' => 1,
        'payment_year' => 2026,
        'receipt_number' => 'REC-001',
        'amount' => 100.00,
    ], $this->headers);

    $response = $this->postJson('/api/members/'.$this->member->id.'/payments', [
        'payment_month' => 1,
        'payment_year' => 2026,
        'receipt_number' => 'REC-002',
        'amount' => 100.00,
    ], $this->headers);

    $response->assertStatus(422);
});

it('cannot record a payment without receipt number', function () {
    $response = $this->postJson('/api/members/'.$this->member->id.'/payments', [
        'payment_month' => 1,
        'payment_year' => 2026,
        'receipt_number' => '',
        'amount' => 100.00,
    ], $this->headers);

    $response->assertStatus(422);
});

it('cannot record a payment with zero amount', function () {
    $response = $this->postJson('/api/members/'.$this->member->id.'/payments', [
        'payment_month' => 1,
        'payment_year' => 2026,
        'receipt_number' => 'REC-001',
        'amount' => 0,
    ], $this->headers);

    $response->assertStatus(422);
});

it('cannot record a payment for non-existent member', function () {
    $response = $this->postJson('/api/members/99999/payments', [
        'payment_month' => 1,
        'payment_year' => 2026,
        'receipt_number' => 'REC-001',
        'amount' => 100.00,
    ], $this->headers);

    $response->assertStatus(404);
});

it('cannot record a payment for soft-deleted member', function () {
    $this->deleteJson('/api/members/'.$this->member->id, [], $this->headers);

    $response = $this->postJson('/api/members/'.$this->member->id.'/payments', [
        'payment_month' => 1,
        'payment_year' => 2026,
        'receipt_number' => 'REC-001',
        'amount' => 100.00,
    ], $this->headers);

    $response->assertStatus(404);
});

it('can search payments', function () {
    $this->postJson('/api/members/'.$this->member->id.'/payments', [
        'payment_month' => 1,
        'payment_year' => 2026,
        'receipt_number' => 'REC-001',
        'amount' => 100.00,
    ], $this->headers);

    $response = $this->getJson('/api/payments?page=1&per_page=10', $this->headers);

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'error' => null,
        ]);

    expect($response['data']['payments'])->toHaveCount(1);
    expect($response['data']['pagination']['total'])->toBe(1);
    expect($response['data']['pagination']['per_page'])->toBe(10);
    expect($response['data']['pagination']['current_page'])->toBe(1);
});

it('cannot access payment endpoints without authentication', function () {
    $this->refreshApplication();

    $response = $this->getJson('/api/payments');

    $response->assertStatus(401);
});
