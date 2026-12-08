<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Loans\LoanProductFactory;
use App\Domain\Rules\CooperativeRule;
use App\Exceptions\InvalidTenorException;
use App\Exceptions\LoanLimitExceededException;
use App\Exceptions\UnpaidLoanExistsException;
use App\Models\Installment;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use App\Traits\CurrencyFormatterTrait;
use App\Traits\HasLoanAuditTrait;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * Service handling loan applications, domain rule validations, approvals, and rejections.
 */
class LoanService
{
    use CurrencyFormatterTrait;
    use HasLoanAuditTrait;

    public function __construct(
        private readonly SavingService $savingService
    ) {
    }

    /**
     * Submit a new loan application after validating all cooperative business rules.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws UnpaidLoanExistsException|InvalidTenorException|LoanLimitExceededException
     */
    public function applyForLoan(Member $member, array $data, User $actor): Loan
    {
        $hasUnpaidLoan = $member->loans()
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($hasUnpaidLoan) {
            throw new UnpaidLoanExistsException(
                'Pengajuan ditolak: anggota masih memiliki pinjaman yang sedang berjalan atau menunggu persetujuan.'
            );
        }

        $loanType = (string) $data['loan_type'];
        $principal = (float) $data['principal_amount'];
        $tenorMonths = (int) $data['tenor_months'];

        // Instantiates the polymorphic LoanProduct and validates tenor via domain rules
        $product = LoanProductFactory::make($loanType, $principal, $tenorMonths);

        $totalSavings = $this->savingService->getTotalSavingsForMember($member);
        $maxLimit = CooperativeRule::calculateMaxLoanLimit($totalSavings);

        if ($principal > $maxLimit) {
            throw new LoanLimitExceededException(
                sprintf(
                    'Nominal pengajuan (%s) melebihi batas maksimal pinjaman Anda (%s, yaitu 3x total simpanan %s).',
                    $this->formatRupiah($principal),
                    $this->formatRupiah($maxLimit),
                    $this->formatRupiah($totalSavings)
                )
            );
        }

        return DB::transaction(function () use ($member, $data, $actor, $loanType, $product, $principal, $tenorMonths): Loan {
            $totalInterest = $product->calculateTotalInterest();

            $loan = Loan::create([
                'loan_code' => $this->generateLoanCode(),
                'member_id' => $member->id,
                'loan_type' => $loanType,
                'principal_amount' => $principal,
                'tenor_months' => $tenorMonths,
                'interest_rate' => $product->getInterestRate(),
                'admin_fee' => $product->calculateAdminFee(),
                'total_interest' => $totalInterest,
                'total_payable' => round($principal + $totalInterest, 2),
                'monthly_installment' => $product->calculateMonthlyInstallment(),
                'purpose' => (string) $data['purpose'],
                'status' => 'pending',
            ]);

            $this->recordLoanAudit(
                $loan,
                $actor->id,
                null,
                'pending',
                'Pengajuan pinjaman baru dikirim.'
            );

            return $loan;
        });
    }

    /**
     * Approve a pending loan application and generate its installment schedule atomically.
     *
     * @throws DomainException If the loan is not in pending status.
     */
    public function approveLoan(Loan $loan, User $admin): Loan
    {
        if ($loan->status !== 'pending') {
            throw new DomainException('Hanya pinjaman berstatus menunggu (pending) yang dapat disetujui.');
        }

        return DB::transaction(function () use ($loan, $admin): Loan {
            $approvedAt = now();

            $product = LoanProductFactory::make(
                $loan->loan_type,
                (float) $loan->principal_amount,
                (int) $loan->tenor_months
            );

            $loan->update([
                'status' => 'approved',
                'approved_by' => $admin->id,
                'approved_at' => $approvedAt,
                'rejection_reason' => null,
            ]);

            $schedule = $product->generateSchedule($approvedAt->toDateString());

            foreach ($schedule as $row) {
                Installment::create([
                    'loan_id' => $loan->id,
                    'installment_number' => $row['installment_number'],
                    'due_date' => $row['due_date'],
                    'principal_portion' => $row['principal_portion'],
                    'interest_portion' => $row['interest_portion'],
                    'total_amount' => $row['total_amount'],
                    'late_days' => 0,
                    'late_fine' => 0.00,
                    'paid_amount' => 0.00,
                    'paid_at' => null,
                    'status' => 'unpaid',
                ]);
            }

            $this->recordLoanAudit(
                $loan,
                $admin->id,
                'pending',
                'approved',
                'Pinjaman disetujui dan jadwal angsuran otomatis dibuat.'
            );

            return $loan->fresh(['installments', 'loanLogs']);
        });
    }

    /**
     * Reject a pending loan application with a mandatory reason.
     *
     * @throws DomainException If the loan is not in pending status.
     */
    public function rejectLoan(Loan $loan, User $admin, string $reason): Loan
    {
        if ($loan->status !== 'pending') {
            throw new DomainException('Hanya pinjaman berstatus menunggu (pending) yang dapat ditolak.');
        }

        return DB::transaction(function () use ($loan, $admin, $reason): Loan {
            $loan->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
            ]);

            $this->recordLoanAudit(
                $loan,
                $admin->id,
                'pending',
                'rejected',
                'Pinjaman ditolak: '.$reason
            );

            return $loan->fresh(['loanLogs']);
        });
    }

    /**
     * Generate a unique sequential loan code for the current year (e.g., LN-2026-0001).
     */
    public function generateLoanCode(): string
    {
        $year = now()->format('Y');
        $prefix = "LN-{$year}-";

        $latestLoan = Loan::where('loan_code', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;
        if ($latestLoan !== null) {
            $parts = explode('-', $latestLoan->loan_code);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return sprintf('%s%04d', $prefix, $nextNumber);
    }
}
