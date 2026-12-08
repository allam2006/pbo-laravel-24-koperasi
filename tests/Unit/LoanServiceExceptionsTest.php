<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Exceptions\InvalidTenorException;
use App\Exceptions\LoanLimitExceededException;
use App\Exceptions\UnpaidLoanExistsException;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Saving;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanServiceExceptionsTest extends TestCase
{
    use RefreshDatabase;

    private LoanService $loanService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->loanService = app(LoanService::class);
    }

    public function test_throws_loan_limit_exceeded_exception_when_principal_exceeds_3x_savings(): void
    {
        $admin = User::factory()->admin()->create();
        $member = Member::factory()->create();

        // Total savings = 1,000,000 => Max loan limit = 3,000,000
        Saving::factory()->create([
            'member_id' => $member->id,
            'type' => 'sukarela',
            'amount' => 1000000,
            'recorded_by' => $admin->id,
        ]);

        $this->expectException(LoanLimitExceededException::class);

        $this->loanService->applyForLoan($member, [
            'loan_type' => 'productive',
            'principal_amount' => 3500000,
            'tenor_months' => 6,
            'purpose' => 'Modal usaha',
        ], $member->user);
    }

    public function test_throws_invalid_tenor_exception_when_tenor_invalid_for_product(): void
    {
        $admin = User::factory()->admin()->create();
        $member = Member::factory()->create();

        Saving::factory()->create([
            'member_id' => $member->id,
            'type' => 'sukarela',
            'amount' => 5000000,
            'recorded_by' => $admin->id,
        ]);

        $this->expectException(InvalidTenorException::class);

        $this->loanService->applyForLoan($member, [
            'loan_type' => 'emergency',
            'principal_amount' => 1000000,
            'tenor_months' => 10,
            'purpose' => 'Keperluan darurat',
        ], $member->user);
    }

    public function test_throws_unpaid_loan_exists_exception_when_member_has_pending_or_approved_loan(): void
    {
        $admin = User::factory()->admin()->create();
        $member = Member::factory()->create();

        Saving::factory()->create([
            'member_id' => $member->id,
            'type' => 'sukarela',
            'amount' => 5000000,
            'recorded_by' => $admin->id,
        ]);

        Loan::factory()->create([
            'member_id' => $member->id,
            'status' => 'approved',
        ]);

        $this->expectException(UnpaidLoanExistsException::class);

        $this->loanService->applyForLoan($member, [
            'loan_type' => 'emergency',
            'principal_amount' => 1000000,
            'tenor_months' => 3,
            'purpose' => 'Pinjaman kedua',
        ], $member->user);
    }
}
