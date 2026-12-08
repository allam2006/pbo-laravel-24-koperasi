<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectLoanRequest;
use App\Models\Loan;
use App\Models\User;
use App\Services\LoanService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class LoanController extends Controller
{
    public function __construct(
        private readonly LoanService $loanService
    ) {
    }

    /**
     * Display a filterable list of all member loan applications.
     */
    public function index(Request $request): View
    {
        $status = $request->string('status')->trim()->toString();
        $loanType = $request->string('loan_type')->trim()->toString();

        $loans = Loan::with('member.user')
            ->when(in_array($status, ['pending', 'approved', 'rejected', 'paid_off'], true), function ($q) use ($status): void {
                $q->where('status', $status);
            })
            ->when(in_array($loanType, ['productive', 'emergency'], true), function ($q) use ($loanType): void {
                $q->where('loan_type', $loanType);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.loans.index', compact('loans', 'status', 'loanType'));
    }

    /**
     * Display detailed loan information, installment schedule, and audit logs.
     */
    public function show(Loan $loan): View
    {
        $loan->load([
            'member.user',
            'approver',
            'installments' => fn ($q) => $q->orderBy('installment_number'),
            'loanLogs' => fn ($q) => $q->with('user')->latest(),
        ]);

        return view('admin.loans.show', compact('loan'));
    }

    /**
     * Approve a pending loan and generate its installment schedule.
     */
    public function approve(Request $request, Loan $loan): RedirectResponse
    {
        try {
            /** @var User $admin */
            $admin = $request->user();
            $this->loanService->approveLoan($loan, $admin);

            return redirect()
                ->route('admin.loans.show', $loan)
                ->with('success', 'Pinjaman berhasil disetujui dan jadwal angsuran telah dibuat.');
        } catch (DomainException|InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Reject a pending loan application with a reason.
     */
    public function reject(RejectLoanRequest $request, Loan $loan): RedirectResponse
    {
        try {
            /** @var User $admin */
            $admin = $request->user();
            $this->loanService->rejectLoan(
                $loan,
                $admin,
                (string) $request->validated('rejection_reason')
            );

            return redirect()
                ->route('admin.loans.show', $loan)
                ->with('success', 'Pengajuan pinjaman telah ditolak.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
