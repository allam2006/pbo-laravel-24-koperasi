<?php

declare(strict_types=1);

namespace App\Interfaces;

/**
 * Contract for loan products capable of calculating fees, interest, and installment schedules.
 */
interface InstallmentCalculableInterface
{
    /**
     * Get the human-readable product name.
     */
    public function getProductName(): string;

    /**
     * Get the monthly interest rate percentage (e.g., 1.0 for 1.0%).
     */
    public function getInterestRate(): float;

    /**
     * Calculate the one-time administration fee based on principal.
     */
    public function calculateAdminFee(): float;

    /**
     * Calculate total interest over the entire loan tenor.
     */
    public function calculateTotalInterest(): float;

    /**
     * Calculate the representative monthly installment amount.
     */
    public function calculateMonthlyInstallment(): float;

    /**
     * Generate the full monthly installment schedule starting from a given date.
     *
     * @return array<int, array{
     *     installment_number: int,
     *     due_date: string,
     *     principal_portion: float,
     *     interest_portion: float,
     *     total_amount: float,
     *     remaining_principal: float
     * }>
     */
    public function generateSchedule(string $startDate): array;
}
