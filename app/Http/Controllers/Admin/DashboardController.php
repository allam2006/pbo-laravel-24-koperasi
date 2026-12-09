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

        $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlySavingsMonths = collect(range(5, 0))
            ->map(function (int $monthsAgo) use ($monthLabels): array {
                $month = now()->startOfMonth()->subMonths($monthsAgo);

                return [
                    'label' => $monthLabels[(int) $month->format('n') - 1],
                    'start' => $month->toDateString(),
                    'end' => $month->copy()->endOfMonth()->toDateString(),
                ];
            });
        $monthlySavingsSelects = $monthlySavingsMonths->keys()
            ->map(fn (int $monthIndex): string => "COALESCE(SUM(CASE WHEN transaction_date BETWEEN ? AND ? THEN amount ELSE 0 END), 0) AS month_{$monthIndex}")
            ->implode(', ');
        $monthlySavingsBindings = $monthlySavingsMonths
            ->flatMap(fn (array $month): array => [$month['start'], $month['end']])
            ->all();
        $monthlySavingsTotals = Saving::query()
            ->selectRaw($monthlySavingsSelects, $monthlySavingsBindings)
            ->first();
        $monthlySavings = $monthlySavingsMonths->map(
            fn (array $month, int $monthIndex): array => [
                'label' => $month['label'],
                'amount' => (float) $monthlySavingsTotals->{'month_'.$monthIndex},
            ]
        );

        $maximumMonthlySavings = (float) $monthlySavings->max('amount');
        $monthlySavings = $monthlySavings->map(function (array $monthlySaving) use ($maximumMonthlySavings): array {
            $monthlySaving['percentage'] = $maximumMonthlySavings > 0
                ? (int) round($monthlySaving['amount'] / $maximumMonthlySavings * 100)
                : 0;

            return $monthlySaving;
        });

        $loanStatusLabels = [
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'paid_off' => 'Lunas',
            'rejected' => 'Ditolak',
        ];
        $loanStatusCounts = Loan::query()
            ->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $totalLoansByStatus = (int) $loanStatusCounts->sum();
        $loanStatusDistribution = collect($loanStatusLabels)
            ->map(function (string $label, string $status) use ($loanStatusCounts, $totalLoansByStatus): array {
                $count = (int) ($loanStatusCounts[$status] ?? 0);

                return [
                    'status' => $status,
                    'label' => $label,
                    'count' => $count,
                    'percentage' => $totalLoansByStatus > 0
                        ? (int) round($count / $totalLoansByStatus * 100)
                        : 0,
                ];
            })
            ->values();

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
            'monthlySavings',
            'loanStatusDistribution',
            'pendingLoans',
            'recentSavings'
        ));
    }
}
