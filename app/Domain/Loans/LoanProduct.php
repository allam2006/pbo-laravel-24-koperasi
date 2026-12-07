<?php

declare(strict_types=1);

namespace App\Domain\Loans;

use App\Interfaces\InstallmentCalculableInterface;
use App\Traits\CurrencyFormatterTrait;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

/**
 * Abstract base class representing a cooperative loan product.
 *
 * Demonstrates encapsulation, constructor/destructor lifecycle, and abstraction.
 */
abstract class LoanProduct implements InstallmentCalculableInterface
{
    use CurrencyFormatterTrait;

    protected float $principal;

    protected int $tenorMonths;

    private float $adminFeeRate;

    protected string $loanCode;

    /**
     * Initialize a loan product instance with validated parameters.
     *
     * @throws InvalidArgumentException If principal, tenor, or admin fee rate is invalid.
     */
    public function __construct(float $principal, int $tenorMonths, float $adminFeeRate = 0.0)
    {
        $this->setPrincipal($principal);
        $this->setTenorMonths($tenorMonths);

        if ($adminFeeRate < 0) {
            throw new InvalidArgumentException('Persentase biaya admin tidak boleh negatif.');
        }

        $this->adminFeeRate = $adminFeeRate;
        $this->loanCode = 'SIM-'.strtoupper(substr(md5((string) microtime(true)), 0, 6));
    }

    /**
     * Lifecycle destructor to log object cleanup in debug mode.
     */
    public function __destruct()
    {
        if (function_exists('app') && app()->bound('log')) {
            Log::debug('LoanProduct instance destroyed', [
                'loan_code' => $this->loanCode,
                'product' => static::class,
            ]);
        }
    }

    /**
     * Get the loan principal amount.
     */
    public function getPrincipal(): float
    {
        return $this->principal;
    }

    /**
     * Set and validate the loan principal amount.
     *
     * @throws InvalidArgumentException If principal is not positive.
     */
    public function setPrincipal(float $principal): void
    {
        if ($principal <= 0) {
            throw new InvalidArgumentException('Pokok pinjaman harus lebih besar dari 0.');
        }

        $this->principal = $principal;
    }

    /**
     * Get the loan tenor in months.
     */
    public function getTenorMonths(): int
    {
        return $this->tenorMonths;
    }

    /**
     * Set and validate the loan tenor in months.
     *
     * @throws InvalidArgumentException If tenor is not positive.
     */
    public function setTenorMonths(int $tenorMonths): void
    {
        if ($tenorMonths <= 0) {
            throw new InvalidArgumentException('Tenor pinjaman harus lebih besar dari 0 bulan.');
        }

        $this->tenorMonths = $tenorMonths;
    }

    /**
     * Get the administration fee rate percentage.
     */
    public function getAdminFeeRate(): float
    {
        return $this->adminFeeRate;
    }

    /**
     * Get the generated or assigned loan code.
     */
    public function getLoanCode(): string
    {
        return $this->loanCode;
    }

    /**
     * Set the loan code.
     */
    public function setLoanCode(string $loanCode): void
    {
        $this->loanCode = $loanCode;
    }

    /**
     * Calculate the administration fee from the principal and encapsulated fee rate.
     */
    public function calculateAdminFee(): float
    {
        return round($this->principal * ($this->adminFeeRate / 100), 2);
    }

    /**
     * Calculate total interest over the entire loan tenor.
     */
    abstract public function calculateTotalInterest(): float;

    /**
     * Get the maximum allowed tenor in months for this product.
     */
    abstract public function getMaxTenor(): int;
}
