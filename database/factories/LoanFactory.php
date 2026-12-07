<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Loan;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Loan>
 */
class LoanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $principal = 3000000.0;
        $tenor = 6;
        $interestRate = 0.50;
        $totalInterest = round($principal * 0.005 * $tenor, 2);
        $totalPayable = $principal + $totalInterest;

        return [
            'loan_code' => sprintf('LN-%s-%04d', date('Y'), fake()->unique()->numberBetween(1, 9999)),
            'member_id' => Member::factory(),
            'loan_type' => 'emergency',
            'principal_amount' => $principal,
            'tenor_months' => $tenor,
            'interest_rate' => $interestRate,
            'admin_fee' => 0.0,
            'total_interest' => $totalInterest,
            'total_payable' => $totalPayable,
            'monthly_installment' => round($totalPayable / $tenor, 2),
            'purpose' => fake()->sentence(),
            'status' => 'pending',
            'approved_by' => null,
            'approved_at' => null,
            'rejection_reason' => null,
        ];
    }
}
