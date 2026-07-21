<?php

namespace Database\Factories;

use App\Models\Benefit;
use App\Models\BenefitType;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Benefit> */
class BenefitFactory extends Factory
{
    protected $model = Benefit::class;

    public function definition(): array
    {
        return [
            'member_id' => Member::factory(),
            'benefit_type_id' => BenefitType::factory(),
            'benefit_value' => fn () => fake()->randomFloat(2, 500, 20000),
            'release_date' => fn () => fake()->dateTimeBetween('-2 years', 'now'),
            'remarks' => fn () => fake()->optional(0.4)->sentence(),
            'recorded_by' => User::factory(),
        ];
    }
}
