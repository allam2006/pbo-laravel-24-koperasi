<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PayInstallmentRequest;
use App\Models\Installment;
use App\Models\User;
use App\Services\InstallmentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InstallmentController extends Controller
{
    public function __construct(
        private readonly InstallmentService $installmentService
    ) {
    }

    /**
     * Record payment for an installment and compute late fines if overdue.
     */
    public function pay(PayInstallmentRequest $request, Installment $installment): RedirectResponse
    {
        try {
            /** @var User $admin */
            $admin = $request->user();
            $paymentDate = $request->validated('payment_date');

            $paid = $this->installmentService->payInstallment($installment, $admin, $paymentDate);

            $message = 'Pembayaran angsuran ke-'.$paid->installment_number.' berhasil dicatat.';
            if ((int) $paid->late_days > 0) {
                $message .= ' Keterlambatan '.$paid->late_days.' hari dikenakan denda.';
            }

            return redirect()
                ->route('admin.loans.show', $paid->loan_id)
                ->with('success', $message);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display a printable receipt for a paid installment.
     */
    public function receipt(Installment $installment): View
    {
        $installment->load(['loan.member.user']);

        return view('admin.installments.receipt', compact('installment'));
    }
}
