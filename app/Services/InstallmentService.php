<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Rules\CooperativeRule;
use App\Models\Installment;
use App\Models\User;
use App\Traits\HasLoanAuditTrait;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * Service for processing installment payments, late fine calculations, and loan payoff completion.
 */
class InstallmentService
{
    use HasLoanAuditTrait;

    /**
     * Record payment for an unpaid installment, automatically calculating late days and fines.
     *
     * @throws DomainException If the installment has already been paid.
     */
    public function payInstallment(Installment $installment, User $admin, ?string $paymentDate = null): Installment
    {
        if ($installment->status === 'paid') {
            throw new DomainException('Angsuran ini sudah berstatus lunas.');
        }

        return DB::transaction(function () use ($installment, $admin, $paymentDate): Installment {
            $payDate = $paymentDate !== null ? Carbon::parse($paymentDate) : now();
            $dueDate = Carbon::parse($installment->due_date)->startOfDay();
            $payDay = $payDate->copy()->startOfDay();

            $lateDays = $payDay->gt($dueDate)
                ? (int) $dueDate->diffInDays($payDay)
                : 0;

            $lateFine = CooperativeRule::calculateLateFine(
                (float) $installment->total_amount,
                $lateDays
            );

            $paidAmount = round((float) $installment->total_amount + $lateFine, 2);

            $installment->update([
                'late_days' => $lateDays,
                'late_fine' => $lateFine,
                'paid_amount' => $paidAmount,
                'paid_at' => $payDate,
                'status' => 'paid',
            ]);

            $loan = $installment->loan;
            $hasRemainingUnpaid = $loan->installments()
                ->where('status', 'unpaid')
                ->exists();

            if (! $hasRemainingUnpaid && $loan->status !== 'paid_off') {
                $previousStatus = $loan->status;
                $loan->update(['status' => 'paid_off']);

                $this->recordLoanAudit(
                    $loan,
                    $admin->id,
                    $previousStatus,
                    'paid_off',
                    'Seluruh angsuran telah dilunasi.'
                );
            }

            return $installment->fresh(['loan']);
        });
    }
}
