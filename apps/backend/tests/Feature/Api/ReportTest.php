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

it('requires authentication for member list report', function () {
    $response = $this->getJson('/api/reports/members');

    $response->assertStatus(401);
});

it('returns empty member list when no members exist', function () {
    $response = $this->withHeaders($this->headers)->getJson('/api/reports/members');

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'error' => null,
        ]);

    expect($response['data']['total_members'])->toBe(0);
    expect($response['data']['members'])->toBe([]);
});

it('returns member list with all members', function () {
    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-REP-001',
        'first_name' => 'Report',
        'last_name' => 'One',
        'birthdate' => '1950-01-15',
        'gender' => 'Male',
        'status' => 'active',
    ]);

    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-REP-002',
        'first_name' => 'Report',
        'last_name' => 'Two',
        'birthdate' => '1955-03-20',
        'gender' => 'Female',
        'status' => 'inactive',
    ]);

    $response = $this->withHeaders($this->headers)->getJson('/api/reports/members');

    $response->assertStatus(200);
    expect($response['data']['total_members'])->toBe(2);
    expect($response['data']['members'])->toHaveCount(2);
});

it('member list includes PhilSys Number and RRN fields', function () {
    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-PHIL-001',
        'philsys_number' => 'PHILSYS-1234-5678',
        'rrn' => 'RRN-TEST-001',
        'first_name' => 'PhilSys',
        'last_name' => 'Test',
        'birthdate' => '1950-06-15',
        'gender' => 'Male',
    ]);

    $response = $this->withHeaders($this->headers)->getJson('/api/reports/members');

    $response->assertStatus(200);
    $member = collect($response['data']['members'])->firstWhere('psca_number', 'MEM-PHIL-001');
    expect($member)->not->toBeNull();
    expect($member['philsys_number'])->toBe('PHILSYS-1234-5678');
    expect($member['rrn'])->toBe('RRN-TEST-001');
});

it('filters member list by status', function () {
    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-STATUS-ACTIVE',
        'first_name' => 'Active',
        'last_name' => 'Member',
        'birthdate' => '1950-01-15',
        'gender' => 'Male',
        'status' => 'active',
    ]);

    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-STATUS-INACTIVE',
        'first_name' => 'Inactive',
        'last_name' => 'Member',
        'birthdate' => '1955-03-20',
        'gender' => 'Female',
        'status' => 'inactive',
    ]);

    $response = $this->withHeaders($this->headers)->getJson('/api/reports/members/active');

    $response->assertStatus(200);
    expect($response['data']['total_members'])->toBe(1);
    expect($response['data']['members'][0]['full_name'])->toContain('Active');
});

it('returns birthdays by month', function () {
    $thisMonth = now()->format('m');
    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-BDAY-REP',
        'first_name' => 'Birthday',
        'last_name' => 'Person',
        'birthdate' => '1950-'.str_pad((string) $thisMonth, 2, '0', STR_PAD_LEFT).'-15',
        'gender' => 'Male',
    ]);

    $response = $this->withHeaders($this->headers)->getJson('/api/reports/members/birthdays?month='.$thisMonth);

    $response->assertStatus(200);
    expect($response['data']['total_members'])->toBe(1);
});

it('returns empty state for birthdays with no matches', function () {
    $response = $this->withHeaders($this->headers)->getJson('/api/reports/members/birthdays?month=1');

    $response->assertStatus(200);
    expect($response['data']['total_members'])->toBe(0);
    expect($response['data']['members'])->toHaveCount(0);
});

it('requires month parameter for birthdays', function () {
    $response = $this->withHeaders($this->headers)->getJson('/api/reports/members/birthdays');

    $response->assertStatus(422);
});

it('returns collection summary by year', function () {
    $mResp = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-SUM-YR',
        'first_name' => 'Summary',
        'last_name' => 'Year',
        'birthdate' => '1950-01-15',
        'gender' => 'Male',
    ]);
    $memberId = $mResp['data']['member']['id'];

    $this->withHeaders($this->headers)->postJson("/api/members/{$memberId}/payments", [
        'payment_month' => 6,
        'payment_year' => now()->year,
        'receipt_number' => 'REC-SUM-YR',
        'amount' => 500.00,
    ]);

    $response = $this->withHeaders($this->headers)->getJson('/api/reports/payments/summary-year');

    $response->assertStatus(200);
    expect(count($response['data']['years']))->toBeGreaterThanOrEqual(1);
    expect((float) $response['data']['grand_total'])->toBeGreaterThan(0);
});

it('returns PDF export for member list', function () {
    $response = $this->withHeaders($this->headers)->get('/api/reports/members/export/pdf');

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('application/pdf');
});

it('returns Excel export for member list', function () {
    $response = $this->withHeaders($this->headers)->get('/api/reports/members/export/excel');

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('spreadsheet');
});

it('returns benefit history for a member', function () {
    $mResp = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-BEN-HIST',
        'first_name' => 'Benefits',
        'last_name' => 'History',
        'birthdate' => '1950-01-15',
        'gender' => 'Male',
    ]);
    $memberId = $mResp['data']['member']['id'];

    $btResp = $this->withHeaders($this->headers)->postJson('/api/benefit-types', [
        'name' => 'Medical Assistance',
        'description' => 'Test benefit type',
    ]);
    $typeId = $btResp['data']['benefit_type']['id'];

    $this->withHeaders($this->headers)->postJson("/api/members/{$memberId}/benefits", [
        'benefit_type_id' => $typeId,
        'benefit_value' => 1000.00,
        'release_date' => now()->format('Y-m-d'),
    ]);

    $response = $this->withHeaders($this->headers)->getJson("/api/reports/benefits/history/{$memberId}");

    $response->assertStatus(200);
    expect($response['data']['total_benefits_received'])->toBe(1000);
    expect($response['data']['benefits'])->toHaveCount(1);
    expect($response['data']['benefits'][0]['benefit_type'])->toBe('Medical Assistance');
});

it('returns empty state for benefit history with no benefits', function () {
    $mResp = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-BEN-EMPTY',
        'first_name' => 'Empty',
        'last_name' => 'Benefits',
        'birthdate' => '1950-01-15',
        'gender' => 'Female',
    ]);
    $memberId = $mResp['data']['member']['id'];

    $response = $this->withHeaders($this->headers)->getJson("/api/reports/benefits/history/{$memberId}");

    $response->assertStatus(200);
    expect($response['data']['total_benefits_received'])->toBe(0);
    expect($response['data']['benefits'])->toHaveCount(0);
});

it('returns benefits summary by type', function () {
    $bt1 = $this->withHeaders($this->headers)->postJson('/api/benefit-types', ['name' => 'Type A', 'description' => 'A']);
    $bt2 = $this->withHeaders($this->headers)->postJson('/api/benefit-types', ['name' => 'Type B', 'description' => 'B']);

    $mResp = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-SUM-TYPE',
        'first_name' => 'Summary',
        'last_name' => 'Type',
        'birthdate' => '1950-01-15',
        'gender' => 'Male',
    ]);
    $memberId = $mResp['data']['member']['id'];

    $this->withHeaders($this->headers)->postJson("/api/members/{$memberId}/benefits", [
        'benefit_type_id' => $bt1['data']['benefit_type']['id'],
        'benefit_value' => 500.00,
        'release_date' => now()->format('Y-m-d'),
    ]);

    $response = $this->withHeaders($this->headers)->getJson('/api/reports/benefits/summary-type');

    $response->assertStatus(200);
    expect(count($response['data']['types']))->toBeGreaterThanOrEqual(2);
    expect((float) $response['data']['grand_total_amount'])->toBeGreaterThan(0);
    expect((int) $response['data']['grand_total_count'])->toBeGreaterThan(0);
});

it('filters benefits by date range', function () {
    $mResp = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-DATE-RANGE',
        'first_name' => 'Date',
        'last_name' => 'Range',
        'birthdate' => '1950-01-15',
        'gender' => 'Male',
    ]);
    $memberId = $mResp['data']['member']['id'];

    $btResp = $this->withHeaders($this->headers)->postJson('/api/benefit-types', ['name' => 'Test Type', 'description' => 'T']);
    $typeId = $btResp['data']['benefit_type']['id'];

    $this->withHeaders($this->headers)->postJson("/api/members/{$memberId}/benefits", [
        'benefit_type_id' => $typeId,
        'benefit_value' => 200.00,
        'release_date' => '2026-06-01',
    ]);

    $response = $this->withHeaders($this->headers)->getJson('/api/reports/benefits/date-range?date_from=2026-05-01&date_to=2026-07-01');

    $response->assertStatus(200);
    expect($response['data']['benefits'])->toHaveCount(1);
    expect((float) $response['data']['total_benefits_released'])->toBe(200.0);
});

it('requires date_from for benefits by date range', function () {
    $response = $this->withHeaders($this->headers)->getJson('/api/reports/benefits/date-range?date_to=2026-12-31');

    $response->assertStatus(422);
});

it('returns payment history for a member', function () {
    $mResp = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-PAY-HIST',
        'first_name' => 'Payment',
        'last_name' => 'History',
        'birthdate' => '1950-01-15',
        'gender' => 'Male',
    ]);
    $memberId = $mResp['data']['member']['id'];

    $this->withHeaders($this->headers)->postJson("/api/members/{$memberId}/payments", [
        'payment_month' => 1,
        'payment_year' => now()->year,
        'receipt_number' => 'REC-HIST-1',
        'amount' => 250.00,
    ]);
    $this->withHeaders($this->headers)->postJson("/api/members/{$memberId}/payments", [
        'payment_month' => 2,
        'payment_year' => now()->year,
        'receipt_number' => 'REC-HIST-2',
        'amount' => 150.00,
    ]);

    $response = $this->withHeaders($this->headers)->getJson("/api/reports/payments/history/{$memberId}");

    $response->assertStatus(200);
    expect($response['data']['payments'])->toHaveCount(2);
    expect((float) $response['data']['total_paid'])->toBe(400.0);
});

it('returns empty state for payment history with no payments', function () {
    $mResp = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-PAY-EMPTY',
        'first_name' => 'Pay',
        'last_name' => 'Empty',
        'birthdate' => '1950-01-15',
        'gender' => 'Female',
    ]);
    $memberId = $mResp['data']['member']['id'];

    $response = $this->withHeaders($this->headers)->getJson("/api/reports/payments/history/{$memberId}");

    $response->assertStatus(200);
    expect($response['data']['payments'])->toHaveCount(0);
    expect($response['data']['total_paid'])->toBe(0);
});

it('returns collection summary by month with zero-fill', function () {
    $response = $this->withHeaders($this->headers)->getJson('/api/reports/payments/summary-month?year='.now()->year);

    $response->assertStatus(200);
    expect($response['data']['months'])->toHaveCount(12);
});

it('returns unpaid fees for a given month', function () {
    $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-UNPAID-1',
        'first_name' => 'Unpaid',
        'last_name' => 'One',
        'birthdate' => '1950-01-15',
        'gender' => 'Male',
    ]);

    $response = $this->withHeaders($this->headers)->getJson('/api/reports/payments/unpaid?month=1&year='.now()->year);

    $response->assertStatus(200);
    expect($response['data']['total_unpaid'])->toBeGreaterThanOrEqual(1);
});

it('returns PDF export for benefit history', function () {
    $mResp = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-EXP-BH',
        'first_name' => 'Export',
        'last_name' => 'BenefitHist',
        'birthdate' => '1950-01-15',
        'gender' => 'Male',
    ]);
    $memberId = $mResp['data']['member']['id'];

    $response = $this->withHeaders($this->headers)->get("/api/reports/benefits/history/{$memberId}/export/pdf");

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('application/pdf');
});

it('returns Excel export for benefit history', function () {
    $mResp = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-EXP-BHE',
        'first_name' => 'Export',
        'last_name' => 'BenefitHistExcel',
        'birthdate' => '1950-01-15',
        'gender' => 'Female',
    ]);
    $memberId = $mResp['data']['member']['id'];

    $response = $this->withHeaders($this->headers)->get("/api/reports/benefits/history/{$memberId}/export/excel");

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('spreadsheet');
});

it('returns PDF export for benefit summary by type', function () {
    $response = $this->withHeaders($this->headers)->get('/api/reports/benefits/summary-type/export/pdf');

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('application/pdf');
});

it('returns Excel export for benefit summary by type', function () {
    $response = $this->withHeaders($this->headers)->get('/api/reports/benefits/summary-type/export/excel');

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('spreadsheet');
});

it('returns PDF export for benefits by date range', function () {
    $response = $this->withHeaders($this->headers)->get('/api/reports/benefits/date-range/export/pdf?date_from=2026-01-01&date_to=2026-12-31');

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('application/pdf');
});

it('returns PDF export for payment history', function () {
    $mResp = $this->withHeaders($this->headers)->postJson('/api/members', [
        'psca_number' => 'MEM-EXP-PH',
        'first_name' => 'Export',
        'last_name' => 'PayHist',
        'birthdate' => '1950-01-15',
        'gender' => 'Male',
    ]);
    $memberId = $mResp['data']['member']['id'];

    $response = $this->withHeaders($this->headers)->get("/api/reports/payments/history/{$memberId}/export/pdf");

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('application/pdf');
});

it('returns PDF export for unpaid fees', function () {
    $response = $this->withHeaders($this->headers)->get('/api/reports/payments/unpaid/export/pdf?month=1&year='.now()->year);

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('application/pdf');
});

it('returns PDF export for collection summary by month', function () {
    $response = $this->withHeaders($this->headers)->get('/api/reports/payments/summary-month/export/pdf?year='.now()->year);

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('application/pdf');
});

it('returns PDF export for collection summary by year', function () {
    $response = $this->withHeaders($this->headers)->get('/api/reports/payments/summary-year/export/pdf');

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('application/pdf');
});

it('returns Excel export for unpaid fees', function () {
    $response = $this->withHeaders($this->headers)->get('/api/reports/payments/unpaid/export/excel?month=1&year='.now()->year);

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('spreadsheet');
});

it('returns Excel export for collection summary by month', function () {
    $response = $this->withHeaders($this->headers)->get('/api/reports/payments/summary-month/export/excel?year='.now()->year);

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('spreadsheet');
});

it('returns Excel export for collection summary by year', function () {
    $response = $this->withHeaders($this->headers)->get('/api/reports/payments/summary-year/export/excel');

    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('spreadsheet');
});
