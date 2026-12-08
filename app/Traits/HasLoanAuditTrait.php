<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\Loan;
use App\Models\LoanLog;

/**
 * Provides automatic loan status transition audit logging to the loan_logs table.
 */
trait HasLoanAuditTrait
{
    /**
     * Record a loan status transition in the audit log.
     */
    protected function recordLoanAudit(
        Loan $loan,
        int $userId,
        ?string $fromStatus,
        string $toStatus,
        ?string $notes = null
    ): LoanLog {
        return LoanLog::create([
            'loan_id' => $loan->id,
            'user_id' => $userId,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'notes' => $notes,
        ]);
    }
}
