<?php

declare(strict_types=1);

namespace App\Domain\Loans;

use App\Exceptions\InvalidTenorException;
use Carbon\Carbon;

/**
 * Productive / Business Loan using effective (declining balance) monthly interest.
 */
class ProductiveLoan extends LoanProduct
{
    public const MIN_TENOR = 3;

    public const MAX_TENOR = 36;

    public const MONTHLY_INTEREST_RATE = 1.0;

    public const ADMIN_FEE_RATE = 1.5;

    /**
     * Create a new ProductiveLoan instance.
     *
     * @throws InvalidTenorException If tenor is outside the 3–36 month range.
     */
    public function __construct(float $principal, int $tenorMonths)
    {
        if ($tenorMonths < self::MIN_TENOR || $tenorMonths > self::MAX_TENOR) {
            throw new InvalidTenorException(
                sprintf('Tenor Pinjaman Produktif harus antara %d hingga %d bulan.', self::MIN_TENOR, self::MAX_TENOR)
            );
        }

        parent::__construct($principal, $tenorMonths, self::ADMIN_FEE_RATE);
    }

    /**
     * {@inheritDoc}
     */
    public function getProductName(): string
    {
        return 'Pinjaman Produktif / Usaha';
    }

    /**
     * {@inheritDoc}
     */
    public function getInterestRate(): float
    {
        return self::MONTHLY_INTEREST_RATE;
    }

    /**
     * {@inheritDoc}
     */
    public function getMaxTenor(): int
    {
        return self::MAX_TENOR;
    }

    /**
     * Calculate total declining-balance interest across all monthly installments.
     */
    public function calculateTotalInterest(): float
    {
        $totalInterest = 0.0;
        $remainingPrincipal = $this->principal;
        $basePrincipalPortion = round($this->principal / $this->tenorMonths, 2);

        for ($month = 1; $month <= $this->tenorMonths; $month++) {
            $interestPortion = round($remainingPrincipal * (self::MONTHLY_INTEREST_RATE / 100), 2);
            $principalPortion = ($month === $this->tenorMonths)
                ? round($remainingPrincipal, 2)
                : $basePrincipalPortion;

            $totalInterest += $interestPortion;
            $remainingPrincipal = round($remainingPrincipal - $principalPortion, 2);
        }

        return round($totalInterest, 2);
    }

    /**
     * Calculate average monthly installment (total payable divided by tenor).
     */
    public function calculateMonthlyInstallment(): float
    {
        $totalPayable = $this->principal + $this->calculateTotalInterest();

        return round($totalPayable / $this->tenorMonths, 2);
    }

    /**
     * Generate a declining-interest installment schedule where interest shrinks each month.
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
    public function generateSchedule(string $startDate): array
    {
        $schedule = [];
        $baseDate = Carbon::parse($startDate);
        $remainingPrincipal = $this->principal;
        $basePrincipalPortion = round($this->principal / $this->tenorMonths, 2);

        for ($month = 1; $month <= $this->tenorMonths; $month++) {
            $interestPortion = round($remainingPrincipal * (self::MONTHLY_INTEREST_RATE / 100), 2);
            $principalPortion = ($month === $this->tenorMonths)
                ? round($remainingPrincipal, 2)
                : $basePrincipalPortion;

            $remainingPrincipal = max(0.0, round($remainingPrincipal - $principalPortion, 2));
            $totalAmount = round($principalPortion + $interestPortion, 2);

            $schedule[] = [
                'installment_number' => $month,
                'due_date' => $baseDate->copy()->addMonths($month)->toDateString(),
                'principal_portion' => $principalPortion,
                'interest_portion' => $interestPortion,
                'total_amount' => $totalAmount,
                'remaining_principal' => $remainingPrincipal,
            ];
        }

        return $schedule;
    }
}
