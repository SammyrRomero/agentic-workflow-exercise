<?php

namespace Database\Factories;

use App\Models\BenefitType;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<BenefitType> */
class BenefitTypeFactory extends Factory
{
    protected $model = BenefitType::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Medical Assistance',
                'Financial Aid',
                'Food Package',
                'Transportation Allowance',
                'Burial Assistance',
                'Educational Support',
                'Emergency Relief',
                'Housing Assistance',
            ]),
            'description' => fn () => fake()->optional(0.6)->sentence(),
            'is_active' => fn () => fake()->boolean(90),
        ];
    }
}
