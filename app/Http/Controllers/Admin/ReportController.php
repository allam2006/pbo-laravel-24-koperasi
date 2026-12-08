<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Installment;
use App\Models\Loan;
use App\Models\Saving;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display printable cooperative savings and loans report filtered by date range.
     */
    public function index(Request $request): View
    {
        $startDate = $request->string('start_date')->trim()->toString()
            ?: now()->startOfMonth()->toDateString();
        $endDate = $request->string('end_date')->trim()->toString()
            ?: now()->toDateString();

        $savings = Saving::with('member.user')
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate)
            ->orderBy('transaction_date')
            ->get();

        $savingsSummary = [
            'pokok' => (float) $savings->where('type', 'pokok')->sum('amount'),
            'wajib' => (float) $savings->where('type', 'wajib')->sum('amount'),
            'sukarela' => (float) $savings->where('type', 'sukarela')->sum('amount'),
            'total' => (float) $savings->sum('amount'),
        ];

        $loans = Loan::with('member.user')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->orderBy('created_at')
            ->get();

        $paidInstallments = Installment::with('loan.member.user')
            ->where('status', 'paid')
            ->whereDate('paid_at', '>=', $startDate)
            ->whereDate('paid_at', '<=', $endDate)
            ->orderBy('paid_at')
            ->get();

        $loanSummary = [
            'total_disbursed' => (float) $loans->whereIn('status', ['approved', 'paid_off'])->sum('principal_amount'),
            'total_installments_paid' => (float) $paidInstallments->sum('paid_amount'),
            'total_fines_collected' => (float) $paidInstallments->sum('late_fine'),
        ];

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'savings',
            'savingsSummary',
            'loans',
            'paidInstallments',
            'loanSummary'
        ));
    }
}
