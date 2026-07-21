<?php

namespace Database\Factories;

use App\Models\Member;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Payment> */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        $year = fake()->numberBetween(2024, 2026);

        return [
            'member_id' => Member::factory(),
            'payment_month' => fn () => fake()->numberBetween(1, 12),
            'payment_year' => $year,
            'receipt_number' => fn () => 'REC-'.fake()->unique()->numerify('####-####'),
            'amount' => fn () => fake()->randomFloat(2, 100, 500),
            'recorded_by' => User::factory(),
            'recorded_at' => fn () => fake()->dateTimeBetween("{$year}-01-01", "{$year}-12-31"),
        ];
    }
}
