<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Loans\LoanProduct;
use App\Domain\Loans\LoanProductFactory;
use App\Exceptions\InvalidTenorException;
use InvalidArgumentException;

/**
 * Service for simulating loan calculations and comparing loan products polymorphically.
 */
class LoanCalculatorService
{
    /**
     * Simulate a single loan product calculation and installment schedule.
     *
     * @return array{
     *     product_name: string,
     *     loan_type: string,
     *     principal: float,
     *     tenor_months: int,
     *     interest_rate: float,
     *     admin_fee: float,
     *     total_interest: float,
     *     total_payable: float,
     *     monthly_installment: float,
     *     schedule: array<int, array<string, mixed>>
     * }
     *
     * @throws InvalidTenorException|InvalidArgumentException
     */
    public function simulate(
        string $loanType,
        float $principal,
        int $tenorMonths,
        ?string $startDate = null
    ): array {
        $product = LoanProductFactory::make($loanType, $principal, $tenorMonths);

        return $this->extractSummary($loanType, $product, $startDate ?? now()->toDateString());
    }

    /**
     * Compare ProductiveLoan vs EmergencyLoan side-by-side for the given parameters.
     *
     * @return array<string, array<string, mixed>>
     */
    public function compareProducts(
        float $principal,
        int $tenorMonths,
        ?string $startDate = null
    ): array {
        $effectiveStartDate = $startDate ?? now()->toDateString();
        $results = [];

        foreach (['productive', 'emergency'] as $type) {
            try {
                $product = LoanProductFactory::make($type, $principal, $tenorMonths);
                $results[$type] = array_merge(
                    ['available' => true, 'error' => null],
                    $this->extractSummary($type, $product, $effectiveStartDate)
                );
            } catch (InvalidTenorException|InvalidArgumentException $e) {
                $results[$type] = [
                    'available' => false,
                    'loan_type' => $type,
                    'product_name' => $type === 'productive' ? 'Pinjaman Produktif / Usaha' : 'Pinjaman Darurat',
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }

    /**
     * Extract normalized calculation summary from a polymorphic LoanProduct instance.
     *
     * @return array<string, mixed>
     */
    private function extractSummary(string $loanType, LoanProduct $product, string $startDate): array
    {
        $totalInterest = $product->calculateTotalInterest();
        $principal = $product->getPrincipal();

        return [
            'product_name' => $product->getProductName(),
            'loan_type' => $loanType,
            'principal' => $principal,
            'tenor_months' => $product->getTenorMonths(),
            'interest_rate' => $product->getInterestRate(),
            'admin_fee' => $product->calculateAdminFee(),
            'total_interest' => $totalInterest,
            'total_payable' => round($principal + $totalInterest, 2),
            'monthly_installment' => $product->calculateMonthlyInstallment(),
            'schedule' => $product->generateSchedule($startDate),
        ];
    }
}
