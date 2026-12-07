<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Installment;
use App\Models\Loan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Installment>
 */
class InstallmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'loan_id' => Loan::factory(),
            'installment_number' => 1,
            'due_date' => now()->addMonth()->format('Y-m-d'),
            'principal_portion' => 500000.00,
            'interest_portion' => 15000.00,
            'total_amount' => 515000.00,
            'late_days' => 0,
            'late_fine' => 0.00,
            'paid_amount' => 0.00,
            'paid_at' => null,
            'status' => 'unpaid',
        ];
    }
}
