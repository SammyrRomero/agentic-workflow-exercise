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
    $this->headers = ['Authorization' => 'Bearer '.$this->token];
});

it('returns dashboard data with correct structure', function () {
    $response = $this->withHeaders($this->headers)->getJson('/api/dashboard');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'data' => [
                'stats' => [
                    'total_members',
                    'active_members',
                    'inactive_members',
                    'deceased_members',
                    'monthly_collections',
                    'yearly_collections',
                    'yearly_benefits',
                ],
                'recent_payments' => [
                    'items',
                    'total',
                ],
                'recent_benefits' => [
                    'items',
                    'total',
                ],
                'recent_members' => [
                    'items',
                    'total',
                ],
                'birthdays',
                'unpaid_members',
                'fee_chart',
                'benefit_chart',
            ],
            'error',
        ])
        ->assertJson([
            'success' => true,
            'error' => null,
        ]);
});

it('returns zero values for empty database', function () {
    $response = $this->withHeaders($this->headers)->getJson('/api/dashboard');

    $response->assertStatus(200);

    $stats = $response['data']['stats'];
    expect($stats['total_members'])->toBe(0);
    expect($stats['active_members'])->toBe(0);
    expect($stats['inactive_members'])->toBe(0);
    expect($stats['deceased_members'])->toBe(0);
    expect($stats['monthly_collections'])->toBe('0');
    expect($stats['yearly_collections'])->toBe('0');
    expect($stats['yearly_benefits'])->toBe('0');

    expect($response['data']['recent_payments']['items'])->toBe([]);
    expect($response['data']['recent_payments']['total'])->toBe(0);
    expect($response['data']['recent_benefits']['items'])->toBe([]);
    expect($response['data']['recent_benefits']['total'])->toBe(0);
    expect($response['data']['recent_members']['items'])->toBe([]);
    expect($response['data']['recent_members']['total'])->toBe(0);
    expect($response['data']['birthdays'])->toBe([]);
    expect($response['data']['unpaid_members'])->toBe([]);
});

it('returns accurate member statistics', function () {
    foreach (['active', 'active', 'active', 'active', 'active', 'inactive', 'inactive', 'inactive', 'deceased', 'deceased'] as $status) {
        $this->withHeaders($this->headers)->postJson('/api/members', [
            'psca_number' => 'MEM-'.bin2hex(random_bytes(4)),
            'first_name' => 'Test',
            'last_name' => ucfirst($status),
            'birthdate' => '1950-01-15',
            'gender' => 'Male',
            'status' => $status,
        ]);
    }

    $response = $this->withHeaders($this->headers)->getJson('/api/dashboard');

    $stats = $response['data']['stats'];
    expect($stats['total_members'])->toBe(10);
    expect($stats['active_members'])->toBe(5);
    expect($stats['inactive_members'])->toBe(3);
    expect($stats['deceased_members'])->toBe(2);
});

it('returns correct payment collection totals', function () {
    $now = now();

    $totalMonthly = 0;
    $totalYearly = 0;

    for ($i = 0; $i < 3; $i++) {
        $mResp = $this->withHeaders($this->headers)->postJson('/api/members', [
            'psca_number' => 'MEM-PAY-COL-'.bin2hex(random_bytes(4)),
            'first_name' => 'Payment',
            'last_name' => 'Col-'.$i,
            'birthdate' => '1950-03-15',
            'gender' => 'Male',
        ]);
        $mId = $mResp['data']['member']['id'];

        $this->withHeaders($this->headers)->postJson("/api/members/{$mId}/payments", [
            'payment_month' => $now->month,
            'payment_year' => $now->year,
            'receipt_number' => 'REC-COL-'.bin2hex(random_bytes(4)),
            'amount' => 100.00,
        ]);
        $totalMonthly += 100;
        $totalYearly += 100;
    }

    $mResp = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-PAY-COL-LAST',
        'first_name' => 'Payment',
        'last_name' => 'PrevMonth',
        'birthdate' => '1950-03-15',
        'gender' => 'Male',
    ]);
    $this->withHeaders($this->headers)->postJson('/api/members/'.$mResp['data']['member']['id'].'/payments', [
        'payment_month' => $now->copy()->subMonth()->month,
        'payment_year' => $now->copy()->subMonth()->year,
        'receipt_number' => 'REC-COL-PREV',
        'amount' => 50.00,
    ]);
    $totalYearly += 50;

    $response = $this->withHeaders($this->headers)->getJson('/api/dashboard');

    expect((float) $response['data']['stats']['monthly_collections'])->toBe((float) $totalMonthly);
    expect((float) $response['data']['stats']['yearly_collections'])->toBe((float) $totalYearly);
});

it('returns correct yearly benefits total', function () {
    $memberResponse = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-BEN-001',
        'first_name' => 'Benefit',
        'last_name' => 'Test',
        'birthdate' => '1950-03-15',
        'gender' => 'Male',
    ]);
    $memberId = $memberResponse['data']['member']['id'];

    $btResponse = $this->withHeaders($this->headers)->postJson('/api/benefit-types', [
        'name' => 'Test Benefit Type',
    ]);
    $btId = $btResponse['data']['benefit_type']['id'];

    $this->withHeaders($this->headers)->postJson("/api/members/{$memberId}/benefits", [
        'benefit_type_id' => $btId,
        'benefit_value' => 1000.00,
        'release_date' => now()->format('Y-m-d'),
    ]);

    $this->withHeaders($this->headers)->postJson("/api/members/{$memberId}/benefits", [
        'benefit_type_id' => $btId,
        'benefit_value' => 2000.00,
        'release_date' => now()->format('Y-m-d'),
    ]);

    $response = $this->withHeaders($this->headers)->getJson('/api/dashboard');

    expect((float) $response['data']['stats']['yearly_benefits'])->toBe(3000.00);
});

it('returns recent payments list', function () {
    $memberIds = [];
    for ($j = 0; $j < 15; $j++) {
        $mResp = $this->withHeaders($this->headers)->postJson('/api/members', [
            'psca_number' => 'MEM-REC-PAY-'.str_pad((string) $j, 4, '0', STR_PAD_LEFT),
            'first_name' => 'Recent',
            'last_name' => 'Pay-'.$j,
            'birthdate' => '1950-03-15',
            'gender' => 'Male',
        ]);
        $memberIds[] = $mResp['data']['member']['id'];
    }

    foreach ($memberIds as $mid) {
        $this->withHeaders($this->headers)->postJson("/api/members/{$mid}/payments", [
            'payment_month' => now()->month,
            'payment_year' => now()->year,
            'receipt_number' => 'REC-RECENT-'.bin2hex(random_bytes(4)),
            'amount' => 100.00,
        ]);
    }

    $response = $this->withHeaders($this->headers)->getJson('/api/dashboard');

    expect($response['data']['recent_payments']['items'])->toHaveCount(10);
    expect($response['data']['recent_payments']['total'])->toBe(15);
});

it('returns recent benefits list', function () {
    $memberResponse = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-REC-BEN',
        'first_name' => 'Recent',
        'last_name' => 'Benefit',
        'birthdate' => '1950-03-15',
        'gender' => 'Male',
    ]);
    $memberId = $memberResponse['data']['member']['id'];

    $btResponse = $this->withHeaders($this->headers)->postJson('/api/benefit-types', [
        'name' => 'Recent Benefit Type',
    ]);
    $btId = $btResponse['data']['benefit_type']['id'];

    for ($i = 0; $i < 15; $i++) {
        $this->withHeaders($this->headers)->postJson("/api/members/{$memberId}/benefits", [
            'benefit_type_id' => $btId,
            'benefit_value' => 500.00,
            'release_date' => now()->format('Y-m-d'),
        ]);
    }

    $response = $this->withHeaders($this->headers)->getJson('/api/dashboard');

    expect($response['data']['recent_benefits']['items'])->toHaveCount(10);
    expect($response['data']['recent_benefits']['total'])->toBe(15);
});

it('returns recent members list', function () {
    for ($i = 0; $i < 15; $i++) {
        $this->withHeaders($this->headers)->postJson('/api/members', [
            'psca_number' => 'MEM-NEW-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
            'first_name' => 'New',
            'last_name' => 'Member',
            'birthdate' => '1950-01-15',
            'gender' => 'Male',
        ]);
    }

    $response = $this->withHeaders($this->headers)->getJson('/api/dashboard');

    expect($response['data']['recent_members']['items'])->toHaveCount(10);
    expect($response['data']['recent_members']['total'])->toBe(15);
});

it('returns birthday members this month', function () {
    $thisMonth = now()->format('m');
    $thisDay = now()->format('d');
    $otherMonth = now()->subMonths(3)->format('m');

    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-BDAY-001',
        'first_name' => 'Birthday',
        'last_name' => 'ThisMonth',
        'birthdate' => '1950-'.str_pad((string) $thisMonth, 2, '0', STR_PAD_LEFT).'-'.str_pad((string) $thisDay, 2, '0', STR_PAD_LEFT),
        'gender' => 'Male',
    ]);

    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-BDAY-002',
        'first_name' => 'Birthday',
        'last_name' => 'OtherMonth',
        'birthdate' => '1950-'.str_pad((string) $otherMonth, 2, '0', STR_PAD_LEFT).'-15',
        'gender' => 'Female',
    ]);

    $response = $this->withHeaders($this->headers)->getJson('/api/dashboard');

    expect($response['data']['birthdays'])->toHaveCount(1);
    expect($response['data']['birthdays'][0]['last_name'])->toBe('ThisMonth');
});

it('returns unpaid members for current month', function () {
    $memberResponse = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-PAID-001',
        'first_name' => 'Paid',
        'last_name' => 'Member',
        'birthdate' => '1950-03-15',
        'gender' => 'Male',
    ]);
    $paidId = $memberResponse['data']['member']['id'];

    $this->withHeaders($this->headers)->postJson("/api/members/{$paidId}/payments", [
        'payment_month' => now()->month,
        'payment_year' => now()->year,
        'receipt_number' => 'REC-PAID',
        'amount' => 100.00,
    ]);

    for ($i = 0; $i < 3; $i++) {
        $this->withHeaders($this->headers)->postJson('/api/members', [
            'psca_number' => 'MEM-UNPAID-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
            'first_name' => 'Unpaid',
            'last_name' => 'Member',
            'birthdate' => '1950-01-15',
            'gender' => 'Female',
        ]);
    }

    $response = $this->withHeaders($this->headers)->getJson('/api/dashboard');

    expect($response['data']['unpaid_members'])->toHaveCount(3);
});

it('requires authentication', function () {
    $response = $this->getJson('/api/dashboard');

    $response->assertStatus(401);
});
