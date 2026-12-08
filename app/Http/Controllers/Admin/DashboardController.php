<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Installment;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Saving;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the administrator dashboard with KPI metrics and recent activity.
     */
    public function index(): View
    {
        $activeMembersCount = Member::where('status', 'active')->count();
        $totalSavings = (float) Saving::sum('amount');
        $totalActiveLoans = (float) Loan::where('status', 'approved')->sum('principal_amount');
        $overdueInstallmentsCount = Installment::where('status', 'unpaid')
            ->whereDate('due_date', '<=', now()->toDateString())
            ->count();

        $pendingLoans = Loan::with('member.user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentSavings = Saving::with('member.user')
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'activeMembersCount',
            'totalSavings',
            'totalActiveLoans',
            'overdueInstallmentsCount',
            'pendingLoans',
            'recentSavings'
        ));
    }
}
