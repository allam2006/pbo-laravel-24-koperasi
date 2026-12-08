<?php

declare(strict_types=1);

namespace App\Http\Controllers\Member;

use App\Domain\Rules\CooperativeRule;
use App\Http\Controllers\Controller;
use App\Models\Installment;
use App\Models\User;
use App\Services\SavingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly SavingService $savingService
    ) {
    }

    /**
     * Display the member dashboard with personal savings, loan limit, active loan, and upcoming installment.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $member = $user->member;

        $savingsBreakdown = $this->savingService->getSavingsBreakdownForMember($member);
        $maxLoanLimit = CooperativeRule::calculateMaxLoanLimit($savingsBreakdown['total']);

        $activeLoan = $member->loans()
            ->whereIn('status', ['pending', 'approved'])
            ->latest()
            ->first();

        $nextInstallment = null;
        if ($activeLoan !== null && $activeLoan->status === 'approved') {
            $nextInstallment = Installment::where('loan_id', $activeLoan->id)
                ->where('status', 'unpaid')
                ->orderBy('installment_number')
                ->first();
        }

        return view('member.dashboard', compact(
            'member',
            'savingsBreakdown',
            'maxLoanLimit',
            'activeLoan',
            'nextInstallment'
        ));
    }
}
