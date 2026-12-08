<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Loan;
use App\Models\Member;
use App\Models\Saving;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_loan_application_admin_approval_and_full_installment_payoff(): void
    {
        $admin = User::factory()->admin()->create();
        $member = Member::factory()->create();
        $memberUser = $member->user;

        // Seed 2,000,000 savings => max loan limit = 6,000,000
        Saving::factory()->create([
            'member_id' => $member->id,
            'type' => 'sukarela',
            'amount' => 2000000,
            'recorded_by' => $admin->id,
        ]);

        // 1. Member submits EmergencyLoan (principal 3,000,000, tenor 3 months)
        $applyResponse = $this->actingAs($memberUser)->post(route('member.loans.store'), [
            'loan_type' => 'emergency',
            'principal_amount' => 3000000,
            'tenor_months' => 3,
            'purpose' => 'Biaya pengobatan keluarga',
        ]);

        $loan = Loan::where('member_id', $member->id)->firstOrFail();
        $applyResponse->assertRedirect(route('member.loans.show', $loan));
        $this->assertSame('pending', $loan->status);
        $this->assertDatabaseHas('loan_logs', [
            'loan_id' => $loan->id,
            'to_status' => 'pending',
        ]);

        // 2. Admin approves loan -> generates 3 installments & audit log
        $approveResponse = $this->actingAs($admin)->post(route('admin.loans.approve', $loan));
        $approveResponse->assertRedirect(route('admin.loans.show', $loan));

        $loan->refresh();
        $this->assertSame('approved', $loan->status);
        $this->assertCount(3, $loan->installments);
        $this->assertDatabaseHas('loan_logs', [
            'loan_id' => $loan->id,
            'from_status' => 'pending',
            'to_status' => 'approved',
        ]);

        // 3. Admin pays all 3 installments (last one 5 days late to verify fine calculation)
        $installments = $loan->installments()->orderBy('installment_number')->get();

        foreach ($installments as $index => $installment) {
            $paymentDate = $index === 2
                ? $installment->due_date->copy()->addDays(5)->toDateString()
                : $installment->due_date->toDateString();

            $this->actingAs($admin)->post(route('admin.installments.pay', $installment), [
                'payment_date' => $paymentDate,
            ])->assertRedirect(route('admin.loans.show', $loan->id));
        }

        $loan->refresh();
        $this->assertSame('paid_off', $loan->status);

        $lastInstallment = $installments[2]->fresh();
        $this->assertSame('paid', $lastInstallment->status);
        $this->assertSame(5, $lastInstallment->late_days);
        $this->assertGreaterThan(0.0, (float) $lastInstallment->late_fine);

        $this->assertDatabaseHas('loan_logs', [
            'loan_id' => $loan->id,
            'from_status' => 'approved',
            'to_status' => 'paid_off',
        ]);
    }

    public function test_member_sees_error_flash_when_loan_exceeds_limit(): void
    {
        $admin = User::factory()->admin()->create();
        $member = Member::factory()->create();

        Saving::factory()->create([
            'member_id' => $member->id,
            'type' => 'pokok',
            'amount' => 500000,
            'recorded_by' => $admin->id,
        ]);

        $response = $this->actingAs($member->user)->post(route('member.loans.store'), [
            'loan_type' => 'productive',
            'principal_amount' => 2000000, // exceeds 3 x 500,000 = 1,500,000
            'tenor_months' => 6,
            'purpose' => 'Ekspansi usaha',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseCount('loans', 0);
    }

    public function test_admin_can_reject_pending_loan_with_reason(): void
    {
        $admin = User::factory()->admin()->create();
        $loan = Loan::factory()->create(['status' => 'pending']);

        $response = $this->actingAs($admin)->post(route('admin.loans.reject', $loan), [
            'rejection_reason' => 'Dokumen pendukung belum lengkap.',
        ]);

        $response->assertRedirect(route('admin.loans.show', $loan));
        $loan->refresh();
        $this->assertSame('rejected', $loan->status);
        $this->assertSame('Dokumen pendukung belum lengkap.', $loan->rejection_reason);
    }
}
