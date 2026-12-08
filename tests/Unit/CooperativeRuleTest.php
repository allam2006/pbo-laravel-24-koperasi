<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Rules\CooperativeRule;
use App\Traits\CurrencyFormatterTrait;
use PHPUnit\Framework\TestCase;

class CooperativeRuleTest extends TestCase
{
    use CurrencyFormatterTrait;

    public function test_calculate_max_loan_limit_is_three_times_total_savings(): void
    {
        $this->assertSame(12000000.0, CooperativeRule::calculateMaxLoanLimit(4000000));
        $this->assertSame(0.0, CooperativeRule::calculateMaxLoanLimit(0));
        $this->assertSame(0.0, CooperativeRule::calculateMaxLoanLimit(-500000));
    }

    public function test_calculate_late_fine_uses_daily_rate_of_point_two_percent(): void
    {
        // 500,000 * 0.002 * 5 days = 5,000
        $this->assertSame(5000.0, CooperativeRule::calculateLateFine(500000, 5));
        $this->assertSame(0.0, CooperativeRule::calculateLateFine(500000, 0));
        $this->assertSame(0.0, CooperativeRule::calculateLateFine(500000, -3));
    }

    public function test_currency_formatter_trait_formats_rupiah_correctly(): void
    {
        $this->assertSame('Rp 1.500.000', $this->formatRupiah(1500000));
        $this->assertSame('Rp 0', $this->formatRupiah(0));
    }
}
