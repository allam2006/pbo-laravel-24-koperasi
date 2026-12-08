<?php

declare(strict_types=1);

namespace App\Traits;

/**
 * Provides Indonesian Rupiah currency formatting helpers.
 */
trait CurrencyFormatterTrait
{
    /**
     * Format a numeric amount into Indonesian Rupiah string (e.g., "Rp 1.500.000").
     */
    public function formatRupiah(float|int $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}
