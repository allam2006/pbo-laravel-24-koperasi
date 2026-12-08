<?php

declare(strict_types=1);

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Services\LoanCalculatorService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SimulationController extends Controller
{
    public function __construct(
        private readonly LoanCalculatorService $calculatorService
    ) {
    }

    /**
     * Display the interactive side-by-side loan interest simulation page.
     */
    public function index(Request $request): View
    {
        $principal = (float) ($request->input('principal', 6000000));
        $tenorMonths = (int) ($request->input('tenor_months', 6));

        $principal = max(100000, $principal);
        $tenorMonths = max(1, min(36, $tenorMonths));

        $comparison = $this->calculatorService->compareProducts($principal, $tenorMonths);

        return view('member.simulations.index', compact(
            'principal',
            'tenorMonths',
            'comparison'
        ));
    }
}
