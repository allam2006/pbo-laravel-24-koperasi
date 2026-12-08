<?php

declare(strict_types=1);

namespace App\Http\Controllers\Member;

use App\Domain\Rules\CooperativeRule;
use App\Exceptions\InvalidTenorException;
use App\Exceptions\LoanLimitExceededException;
use App\Exceptions\UnpaidLoanExistsException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Member\StoreLoanApplicationRequest;
use App\Models\Loan;
use App\Models\User;
use App\Services\LoanService;
use App\Services\SavingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class LoanController extends Controller
{
    public function __construct(
        private readonly LoanService $loanService,
        private readonly SavingService $savingService
    ) {
    }

    /**
     * Display the authenticated member's loan history.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $loans = $user->member->loans()->latest()->paginate(10);

        return view('member.loans.index', compact('loans'));
    }

    /**
     * Show the online loan application form with current loan limit info.
     */
    public function create(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $member = $user->member;

        $totalSavings = $this->savingService->getTotalSavingsForMember($member);
        $maxLoanLimit = CooperativeRule::calculateMaxLoanLimit($totalSavings);

        return view('member.loans.create', compact('totalSavings', 'maxLoanLimit'));
    }

    /**
     * Submit a loan application via LoanService, catching domain exceptions cleanly.
     */
    public function store(StoreLoanApplicationRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        try {
            $loan = $this->loanService->applyForLoan(
                $user->member,
                $request->validated(),
                $user
            );

            return redirect()
                ->route('member.loans.show', $loan)
                ->with('success', 'Pengajuan pinjaman '.$loan->loan_code.' berhasil dikirim dan menunggu persetujuan pengurus.');
        } catch (UnpaidLoanExistsException|LoanLimitExceededException|InvalidTenorException|InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display the authenticated member's loan details and installment schedule.
     */
    public function show(Request $request, Loan $loan): View
    {
        /** @var User $user */
        $user = $request->user();
        abort_if($loan->member_id !== $user->member->id, 403, 'Anda tidak berhak mengakses data pinjaman ini.');

        $loan->load([
            'installments' => fn ($q) => $q->orderBy('installment_number'),
            'loanLogs' => fn ($q) => $q->with('user')->latest(),
        ]);

        return view('member.loans.show', compact('loan'));
    }
}
