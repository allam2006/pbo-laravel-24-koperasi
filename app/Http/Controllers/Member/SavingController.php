<?php

declare(strict_types=1);

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SavingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SavingController extends Controller
{
    public function __construct(
        private readonly SavingService $savingService
    ) {
    }

    /**
     * Display the authenticated member's personal savings history and breakdown.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $member = $user->member;

        $savingsBreakdown = $this->savingService->getSavingsBreakdownForMember($member);
        $savings = $member->savings()
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(12);

        return view('member.savings.index', compact('savingsBreakdown', 'savings'));
    }
}
