<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Loans\EmergencyLoan;
use App\Domain\Loans\LoanProduct;
use App\Domain\Loans\LoanProductFactory;
use App\Domain\Loans\ProductiveLoan;
use App\Exceptions\InvalidTenorException;
use App\Interfaces\InstallmentCalculableInterface;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class LoanProductTest extends TestCase
{
    public function test_productive_and_emergency_loans_demonstrate_polymorphism(): void
    {
        $productive = LoanProductFactory::make('productive', 6000000, 6);
        $emergency = LoanProductFactory::make('emergency', 6000000, 6);

        $this->assertInstanceOf(LoanProduct::class, $productive);
        $this->assertInstanceOf(InstallmentCalculableInterface::class, $productive);
        $this->assertInstanceOf(ProductiveLoan::class, $productive);
        $this->assertInstanceOf(EmergencyLoan::class, $emergency);

        // ProductiveLoan: 1.5% admin fee = 90,000; EmergencyLoan: 0% admin fee = 0
        $this->assertSame(90000.0, $productive->calculateAdminFee());
        $this->assertSame(0.0, $emergency->calculateAdminFee());

        // ProductiveLoan declining 1%: 60k + 50k + 40k + 30k + 20k + 10k = 210,000
        $this->assertSame(210000.0, $productive->calculateTotalInterest());
        // EmergencyLoan flat 0.5%: 6,000,000 * 0.005 * 6 = 180,000
        $this->assertSame(180000.0, $emergency->calculateTotalInterest());

        $productiveSchedule = $productive->generateSchedule('2026-01-01');
        $emergencySchedule = $emergency->generateSchedule('2026-01-01');

        $this->assertCount(6, $productiveSchedule);
        $this->assertCount(6, $emergencySchedule);

        // ProductiveLoan interest decreases every month
        $this->assertGreaterThan(
            $productiveSchedule[5]['interest_portion'],
            $productiveSchedule[0]['interest_portion']
        );

        // EmergencyLoan interest stays flat across months
        $this->assertSame(
            $emergencySchedule[0]['interest_portion'],
            $emergencySchedule[5]['interest_portion']
        );
    }

    public function test_invalid_tenor_exception_is_thrown_for_out_of_range_tenor(): void
    {
        $this->expectException(InvalidTenorException::class);

        LoanProductFactory::make('emergency', 2000000, 12);
    }

    public function test_invalid_tenor_exception_is_thrown_for_productive_loan_exceeding_max(): void
    {
        $this->expectException(InvalidTenorException::class);

        new ProductiveLoan(5000000, 48);
    }

    public function test_invalid_argument_exception_is_thrown_for_non_positive_principal(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new EmergencyLoan(0, 3);
    }
}
