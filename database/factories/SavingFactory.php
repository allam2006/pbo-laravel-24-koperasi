<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Member;
use App\Models\Saving;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Saving>
 */
class SavingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'member_id' => Member::factory(),
            'type' => fake()->randomElement(['pokok', 'wajib', 'sukarela']),
            'amount' => fake()->randomElement([100000, 150000, 250000, 500000, 1000000]),
            'transaction_date' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'notes' => fake()->sentence(),
            'recorded_by' => User::factory()->admin(),
        ];
    }
}
