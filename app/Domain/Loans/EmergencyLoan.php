<?php

declare(strict_types=1);

namespace App\Domain\Loans;

use App\Exceptions\InvalidTenorException;
use Carbon\Carbon;

/**
 * Emergency Loan using flat monthly interest with zero administration fee.
 */
class EmergencyLoan extends LoanProduct
{
    public const MIN_TENOR = 1;

    public const MAX_TENOR = 6;

    public const MONTHLY_INTEREST_RATE = 0.5;

    public const ADMIN_FEE_RATE = 0.0;

    /**
     * Create a new EmergencyLoan instance.
     *
     * @throws InvalidTenorException If tenor is outside the 1–6 month range.
     */
    public function __construct(float $principal, int $tenorMonths)
    {
        if ($tenorMonths < self::MIN_TENOR || $tenorMonths > self::MAX_TENOR) {
            throw new InvalidTenorException(
                sprintf('Tenor Pinjaman Darurat harus antara %d hingga %d bulan.', self::MIN_TENOR, self::MAX_TENOR)
            );
        }

        parent::__construct($principal, $tenorMonths, self::ADMIN_FEE_RATE);
    }

    /**
     * {@inheritDoc}
     */
    public function getProductName(): string
    {
        return 'Pinjaman Darurat';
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
     * Calculate total flat interest based on initial principal.
     */
    public function calculateTotalInterest(): float
    {
        return round($this->principal * (self::MONTHLY_INTEREST_RATE / 100) * $this->tenorMonths, 2);
    }

    /**
     * Calculate equal monthly installment (flat principal + flat interest).
     */
    public function calculateMonthlyInstallment(): float
    {
        $totalPayable = $this->principal + $this->calculateTotalInterest();

        return round($totalPayable / $this->tenorMonths, 2);
    }

    /**
     * Generate an equal-installment flat-interest schedule.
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
        $monthlyInterestPortion = round($this->principal * (self::MONTHLY_INTEREST_RATE / 100), 2);

        for ($month = 1; $month <= $this->tenorMonths; $month++) {
            $principalPortion = ($month === $this->tenorMonths)
                ? round($remainingPrincipal, 2)
                : $basePrincipalPortion;

            $remainingPrincipal = max(0.0, round($remainingPrincipal - $principalPortion, 2));
            $totalAmount = round($principalPortion + $monthlyInterestPortion, 2);

            $schedule[] = [
                'installment_number' => $month,
                'due_date' => $baseDate->copy()->addMonths($month)->toDateString(),
                'principal_portion' => $principalPortion,
                'interest_portion' => $monthlyInterestPortion,
                'total_amount' => $totalAmount,
                'remaining_principal' => $remainingPrincipal,
            ];
        }

        return $schedule;
    }
}
