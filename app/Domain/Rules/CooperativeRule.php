<?php

declare(strict_types=1);

namespace App\Domain\Rules;

/**
 * Immutable cooperative business rules and static calculation helpers.
 */
final class CooperativeRule
{
    /**
     * Maximum loan multiplier relative to member's total savings (3x).
     */
    public const MAX_LOAN_MULTIPLIER = 3;

    /**
     * Daily late payment fine rate (0.2% per day of installment amount).
     */
    public const DAILY_LATE_FINE_RATE = 0.002;

    /**
     * Minimum required principal saving (Simpanan Pokok) in Rupiah.
     */
    public const MIN_PRINCIPAL_SAVING = 100000;

    /**
     * Calculate the maximum loan limit based on total member savings.
     */
    public static function calculateMaxLoanLimit(float $totalSavings): float
    {
        if ($totalSavings <= 0) {
            return 0.0;
        }

        return round($totalSavings * self::MAX_LOAN_MULTIPLIER, 2);
    }

    /**
     * Calculate the late payment fine for an overdue installment.
     */
    public static function calculateLateFine(float $installmentAmount, int $lateDays): float
    {
        if ($installmentAmount <= 0 || $lateDays <= 0) {
            return 0.0;
        }

        return round($installmentAmount * self::DAILY_LATE_FINE_RATE * $lateDays, 2);
    }
}
