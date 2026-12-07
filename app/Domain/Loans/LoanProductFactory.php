<?php

declare(strict_types=1);

namespace App\Domain\Loans;

use InvalidArgumentException;

/**
 * Factory for instantiating concrete LoanProduct implementations by product type.
 */
class LoanProductFactory
{
    /**
     * Create a LoanProduct instance for the given loan type.
     *
     * @throws InvalidArgumentException If the loan type is unsupported.
     */
    public static function make(string $type, float $principal, int $tenorMonths): LoanProduct
    {
        return match ($type) {
            'productive' => new ProductiveLoan($principal, $tenorMonths),
            'emergency' => new EmergencyLoan($principal, $tenorMonths),
            default => throw new InvalidArgumentException("Jenis produk pinjaman '{$type}' tidak dikenali."),
        };
    }
}
