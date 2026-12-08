<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domain\Rules\CooperativeRule;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMemberRequest;
use App\Http\Requests\Admin\UpdateMemberRequest;
use App\Models\Member;
use App\Models\User;
use App\Services\SavingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function __construct(
        private readonly SavingService $savingService
    ) {
    }

    /**
     * Display a searchable, filterable list of cooperative members.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $members = Member::with('user')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('member_code', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($status, ['active', 'inactive'], true), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.members.index', compact('members', 'search', 'status'));
    }

    /**
     * Show the form for creating a new member.
     */
    public function create(): View
    {
        return view('admin.members.create');
    }

    /**
     * Store a newly created member and its user account.
     */
    public function store(StoreMemberRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated): void {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'member',
            ]);

            Member::create([
                'user_id' => $user->id,
                'member_code' => $this->generateMemberCode(),
                'nik' => $validated['nik'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'join_date' => $validated['join_date'],
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data anggota baru berhasil ditambahkan.');
    }

    /**
     * Display the specified member with savings summary and loan history.
     */
    public function show(Member $member): View
    {
        $member->load([
            'user',
            'savings' => fn ($q) => $q->latest('transaction_date')->latest('id'),
            'loans' => fn ($q) => $q->latest(),
        ]);

        $savingsBreakdown = $this->savingService->getSavingsBreakdownForMember($member);
        $maxLoanLimit = CooperativeRule::calculateMaxLoanLimit($savingsBreakdown['total']);

        return view('admin.members.show', compact('member', 'savingsBreakdown', 'maxLoanLimit'));
    }

    /**
     * Show the form for editing the specified member.
     */
    public function edit(Member $member): View
    {
        $member->load('user');

        return view('admin.members.edit', compact('member'));
    }

    /**
     * Update the specified member and linked user account.
     */
    public function update(UpdateMemberRequest $request, Member $member): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($member, $validated): void {
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            if (! empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $member->user->update($userData);

            $member->update([
                'nik' => $validated['nik'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'join_date' => $validated['join_date'],
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('admin.members.show', $member)
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    /**
     * Deactivate or delete a member.
     */
    public function destroy(Member $member): RedirectResponse
    {
        if ($member->loans()->exists() || $member->savings()->exists()) {
            $member->update(['status' => 'inactive']);

            return redirect()
                ->route('admin.members.index')
                ->with('success', 'Anggota memiliki riwayat transaksi sehingga statusnya dinonaktifkan.');
        }

        DB::transaction(function () use ($member): void {
            $user = $member->user;
            $member->delete();
            $user->delete();
        });

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data anggota berhasil dihapus.');
    }

    /**
     * Generate a sequential member code (e.g., KOP-0006).
     */
    private function generateMemberCode(): string
    {
        $latestMember = Member::orderByDesc('id')->first();
        $nextNumber = 1;

        if ($latestMember !== null) {
            $parts = explode('-', $latestMember->member_code);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return sprintf('KOP-%04d', $nextNumber);
    }
}
