<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Loan;
use App\Models\Member;
use App\Models\Saving;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_savings_and_loan_charts_for_the_last_six_months(): void
    {
        $this->travelTo(Carbon::parse('2026-12-09 12:00:00'));

        $admin = User::factory()->admin()->create();
        $member = Member::factory()->create();

        Saving::factory()->for($member)->create([
            'amount' => 250000,
            'transaction_date' => '2026-11-10',
            'recorded_by' => $admin->id,
        ]);
        Saving::factory()->for($member)->create([
            'amount' => 125000,
            'transaction_date' => '2026-12-08',
            'recorded_by' => $admin->id,
        ]);
        Saving::factory()->for($member)->create([
            'amount' => 999000,
            'transaction_date' => '2026-06-30',
            'recorded_by' => $admin->id,
        ]);

        Loan::factory()->for($member)->count(2)->create(['status' => 'pending']);
        Loan::factory()->for($member)->create(['status' => 'approved']);
        Loan::factory()->for($member)->create(['status' => 'rejected']);
        Loan::factory()->for($member)->create(['status' => 'paid_off']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSeeText('Tren simpanan bulanan')
            ->assertSeeText('Status pinjaman');
        $response->assertViewHas('monthlySavings', function ($monthlySavings): bool {
            $this->assertSame(['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'], $monthlySavings->pluck('label')->all());
            $this->assertSame([0.0, 0.0, 0.0, 0.0, 250000.0, 125000.0], $monthlySavings->pluck('amount')->all());
            $this->assertSame([0, 0, 0, 0, 100, 50], $monthlySavings->pluck('percentage')->all());

            return true;
        });
        $response->assertViewHas('loanStatusDistribution', function ($loanStatusDistribution): bool {
            $this->assertSame(['Menunggu', 'Disetujui', 'Lunas', 'Ditolak'], $loanStatusDistribution->pluck('label')->all());
            $this->assertSame([2, 1, 1, 1], $loanStatusDistribution->pluck('count')->all());
            $this->assertSame([40, 20, 20, 20], $loanStatusDistribution->pluck('percentage')->all());

            return true;
        });
    }

    public function test_admin_dashboard_charts_handle_empty_data(): void
    {
        $this->travelTo(Carbon::parse('2026-12-09 12:00:00'));

        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewHas('monthlySavings', function ($monthlySavings): bool {
                $this->assertCount(6, $monthlySavings);
                $this->assertSame([0.0, 0.0, 0.0, 0.0, 0.0, 0.0], $monthlySavings->pluck('amount')->all());
                $this->assertSame([0, 0, 0, 0, 0, 0], $monthlySavings->pluck('percentage')->all());

                return true;
            })
            ->assertViewHas('loanStatusDistribution', function ($loanStatusDistribution): bool {
                $this->assertSame([0, 0, 0, 0], $loanStatusDistribution->pluck('count')->all());
                $this->assertSame([0, 0, 0, 0], $loanStatusDistribution->pluck('percentage')->all());

                return true;
            });
    }
}
