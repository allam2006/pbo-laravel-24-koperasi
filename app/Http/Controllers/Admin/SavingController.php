<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSavingRequest;
use App\Http\Requests\Admin\UpdateSavingRequest;
use App\Models\Member;
use App\Models\Saving;
use App\Models\User;
use App\Services\SavingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class SavingController extends Controller
{
    public function __construct(
        private readonly SavingService $savingService
    ) {
    }

    /**
     * Display a filterable list of savings transactions and summary totals.
     */
    public function index(Request $request): View
    {
        $memberId = $request->integer('member_id') ?: null;
        $type = $request->string('type')->trim()->toString();
        $startDate = $request->string('start_date')->trim()->toString();
        $endDate = $request->string('end_date')->trim()->toString();

        $baseQuery = Saving::query()
            ->when($memberId !== null, fn ($q) => $q->where('member_id', $memberId))
            ->when(in_array($type, ['pokok', 'wajib', 'sukarela'], true), fn ($q) => $q->where('type', $type))
            ->when($startDate !== '', fn ($q) => $q->whereDate('transaction_date', '>=', $startDate))
            ->when($endDate !== '', fn ($q) => $q->whereDate('transaction_date', '<=', $endDate));

        $summary = [
            'pokok' => (float) (clone $baseQuery)->where('type', 'pokok')->sum('amount'),
            'wajib' => (float) (clone $baseQuery)->where('type', 'wajib')->sum('amount'),
            'sukarela' => (float) (clone $baseQuery)->where('type', 'sukarela')->sum('amount'),
        ];
        $summary['total'] = $summary['pokok'] + $summary['wajib'] + $summary['sukarela'];

        $savings = $baseQuery->with(['member.user', 'recorder'])
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $members = Member::with('user')->orderBy('member_code')->get();

        return view('admin.savings.index', compact(
            'savings',
            'members',
            'summary',
            'memberId',
            'type',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Show the form for recording a new saving transaction.
     */
    public function create(): View
    {
        $members = Member::with('user')->where('status', 'active')->orderBy('member_code')->get();

        return view('admin.savings.create', compact('members'));
    }

    /**
     * Store a newly recorded saving transaction via SavingService.
     */
    public function store(StoreSavingRequest $request): RedirectResponse
    {
        try {
            /** @var User $recorder */
            $recorder = $request->user();
            $this->savingService->recordSaving($request->validated(), $recorder);

            return redirect()
                ->route('admin.savings.index')
                ->with('success', 'Transaksi simpanan berhasil dicatat.');
        } catch (InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->withErrors(['amount' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing a saving transaction.
     */
    public function edit(Saving $saving): View
    {
        $members = Member::with('user')->orderBy('member_code')->get();

        return view('admin.savings.edit', compact('saving', 'members'));
    }

    /**
     * Update a saving transaction via SavingService.
     */
    public function update(UpdateSavingRequest $request, Saving $saving): RedirectResponse
    {
        try {
            $this->savingService->updateSaving($saving, $request->validated());

            return redirect()
                ->route('admin.savings.index')
                ->with('success', 'Data simpanan berhasil diperbarui.');
        } catch (InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->withErrors(['amount' => $e->getMessage()]);
        }
    }

    /**
     * Delete a saving transaction via SavingService.
     */
    public function destroy(Saving $saving): RedirectResponse
    {
        $this->savingService->deleteSaving($saving);

        return redirect()
            ->route('admin.savings.index')
            ->with('success', 'Transaksi simpanan berhasil dihapus.');
    }
}
