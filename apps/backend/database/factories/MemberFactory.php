<?php

namespace Database\Factories;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Member> */
class MemberFactory extends Factory
{
    protected $model = Member::class;

    public function definition(): array
    {
        $hasOsca = fake()->boolean(40);

        return [
            'psca_number' => fn () => 'PSCA-'.fake()->unique()->numerify('####-####'),
            'osca_number' => $hasOsca ? fn () => 'OSCA-'.fake()->unique()->numerify('####') : null,
            'osca_date_issued' => $hasOsca ? fn () => fake()->dateTimeBetween('-5 years', '-1 month')->format('Y-m-d') : null,
            'first_name' => fn () => fake()->firstName(),
            'middle_name' => fn () => fake()->optional(0.3)->lastName(),
            'last_name' => fn () => fake()->lastName(),
            'birthdate' => fn () => fake()->date('Y-m-d', '2002-01-01'),
            'gender' => fn () => fake()->randomElement(['Male', 'Female']),
            'civil_status' => fn () => fake()->optional(0.7)->randomElement(['Single', 'Married', 'Widowed', 'Divorced']),
            'address' => fn () => fake()->optional(0.8)->address(),
            'contact_number' => fn () => fake()->optional(0.8)->numerify('09#########'),
            'date_registered' => fn () => fake()->dateTimeBetween('-3 years', 'now'),
            'status' => fn () => fake()->randomElement(['active', 'active', 'active', 'inactive', 'deceased']),
        ];
    }

    public function withOsca(): static
    {
        return $this->state(fn () => [
            'osca_number' => 'OSCA-'.fake()->unique()->numerify('####'),
            'osca_date_issued' => fake()->dateTimeBetween('-5 years', '-1 month')->format('Y-m-d'),
        ]);
    }

    public function withoutOsca(): static
    {
        return $this->state(fn () => [
            'osca_number' => null,
            'osca_date_issued' => null,
        ]);
    }
}
