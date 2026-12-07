<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Installment;
use App\Models\Loan;
use App\Models\LoanLog;
use App\Models\Member;
use App\Models\Saving;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $admin = User::create([
            'name' => 'Pengurus Koperasi',
            'email' => 'admin@koperasi.test',
            'email_verified_at' => now(),
            'password' => $password,
            'role' => 'admin',
        ]);

        $memberProfiles = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@koperasi.test',
                'member_code' => 'KOP-0001',
                'nik' => '3273011205920001',
                'phone' => '081234567801',
                'address' => 'Jl. Merdeka No. 12, Bandung',
                'join_date' => now()->subMonths(12)->toDateString(),
                'sukarela_amount' => 3150000,
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@koperasi.test',
                'member_code' => 'KOP-0002',
                'nik' => '3273024508940002',
                'phone' => '081234567802',
                'address' => 'Jl. Asia Afrika No. 45, Bandung',
                'join_date' => now()->subMonths(10)->toDateString(),
                'sukarela_amount' => 2150000,
            ],
            [
                'name' => 'Andi Wijaya',
                'email' => 'andi@koperasi.test',
                'member_code' => 'KOP-0003',
                'nik' => '3273031803900003',
                'phone' => '081234567803',
                'address' => 'Jl. Dago No. 88, Bandung',
                'join_date' => now()->subMonths(8)->toDateString(),
                'sukarela_amount' => 1650000,
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@koperasi.test',
                'member_code' => 'KOP-0004',
                'nik' => '3273046011950004',
                'phone' => '081234567804',
                'address' => 'Jl. Buah Batu No. 21, Bandung',
                'join_date' => now()->subMonths(7)->toDateString(),
                'sukarela_amount' => 2400000,
            ],
            [
                'name' => 'Rudi Hartono',
                'email' => 'rudi@koperasi.test',
                'member_code' => 'KOP-0005',
                'nik' => '3273050907890005',
                'phone' => '081234567805',
                'address' => 'Jl. Soekarno Hatta No. 103, Bandung',
                'join_date' => now()->subMonths(6)->toDateString(),
                'sukarela_amount' => 1400000,
            ],
        ];

        $members = [];

        foreach ($memberProfiles as $profile) {
            $user = User::create([
                'name' => $profile['name'],
                'email' => $profile['email'],
                'email_verified_at' => now(),
                'password' => $password,
                'role' => 'member',
            ]);

            $member = Member::create([
                'user_id' => $user->id,
                'member_code' => $profile['member_code'],
                'nik' => $profile['nik'],
                'phone' => $profile['phone'],
                'address' => $profile['address'],
                'join_date' => $profile['join_date'],
                'status' => 'active',
            ]);

            $members[$profile['email']] = $member;

            // Simpanan Pokok
            Saving::create([
                'member_id' => $member->id,
                'type' => 'pokok',
                'amount' => 250000,
                'transaction_date' => $profile['join_date'],
                'notes' => 'Setoran simpanan pokok pendaftaran anggota.',
                'recorded_by' => $admin->id,
            ]);

            // Simpanan Wajib 6 bulan terakhir (Rp 100.000/bulan)
            for ($monthOffset = 5; $monthOffset >= 0; $monthOffset--) {
                $txDate = now()->subMonths($monthOffset)->startOfMonth()->addDays(4);

                Saving::create([
                    'member_id' => $member->id,
                    'type' => 'wajib',
                    'amount' => 100000,
                    'transaction_date' => $txDate->toDateString(),
                    'notes' => 'Simpanan wajib bulan '.$txDate->translatedFormat('F Y'),
                    'recorded_by' => $admin->id,
                ]);
            }

            // Simpanan Sukarela
            Saving::create([
                'member_id' => $member->id,
                'type' => 'sukarela',
                'amount' => $profile['sukarela_amount'],
                'transaction_date' => now()->subMonths(2)->toDateString(),
                'notes' => 'Setoran simpanan sukarela anggota.',
                'recorded_by' => $admin->id,
            ]);
        }

        // 1. Pinjaman Productive (Approved) untuk Budi Santoso
        $budiMember = $members['budi@koperasi.test'];
        $principal = 6000000.00;
        $tenor = 12;
        $monthlyPrincipal = 500000.00;
        $approvedAt = now()->subMonths(3)->startOfDay();

        // Hitung total bunga menurun (1% per bulan dari sisa pokok)
        $totalInterest = 0.0;
        for ($i = 1; $i <= $tenor; $i++) {
            $remainingPrincipal = $principal - (($i - 1) * $monthlyPrincipal);
            $totalInterest += round($remainingPrincipal * 0.01, 2);
        }

        $approvedLoan = Loan::create([
            'loan_code' => 'LN-'.now()->format('Y').'-0001',
            'member_id' => $budiMember->id,
            'loan_type' => 'productive',
            'principal_amount' => $principal,
            'tenor_months' => $tenor,
            'interest_rate' => 1.00,
            'admin_fee' => round($principal * 0.015, 2),
            'total_interest' => $totalInterest,
            'total_payable' => $principal + $totalInterest,
            'monthly_installment' => round(($principal + $totalInterest) / $tenor, 2),
            'purpose' => 'Modal kerja pengembangan usaha toko kelontong.',
            'status' => 'approved',
            'approved_by' => $admin->id,
            'approved_at' => $approvedAt,
            'rejection_reason' => null,
        ]);

        LoanLog::create([
            'loan_id' => $approvedLoan->id,
            'user_id' => $budiMember->user_id,
            'from_status' => null,
            'to_status' => 'pending',
            'notes' => 'Pengajuan pinjaman produktif dikirim oleh anggota.',
        ]);

        LoanLog::create([
            'loan_id' => $approvedLoan->id,
            'user_id' => $admin->id,
            'from_status' => 'pending',
            'to_status' => 'approved',
            'notes' => 'Pinjaman disetujui oleh pengurus dan jadwal angsuran diterbitkan.',
        ]);

        for ($i = 1; $i <= $tenor; $i++) {
            $remainingPrincipal = $principal - (($i - 1) * $monthlyPrincipal);
            $interestPortion = round($remainingPrincipal * 0.01, 2);
            $totalAmount = $monthlyPrincipal + $interestPortion;
            $dueDate = Carbon::parse($approvedAt)->addMonths($i);

            $isPaid = $i <= 2;

            Installment::create([
                'loan_id' => $approvedLoan->id,
                'installment_number' => $i,
                'due_date' => $dueDate->toDateString(),
                'principal_portion' => $monthlyPrincipal,
                'interest_portion' => $interestPortion,
                'total_amount' => $totalAmount,
                'late_days' => 0,
                'late_fine' => 0.00,
                'paid_amount' => $isPaid ? $totalAmount : 0.00,
                'paid_at' => $isPaid ? $dueDate->copy()->subDays(1) : null,
                'status' => $isPaid ? 'paid' : 'unpaid',
            ]);
        }

        // 2. Pinjaman Emergency (Pending) untuk Siti Aminah
        $sitiMember = $members['siti@koperasi.test'];
        $emergencyPrincipal = 2000000.00;
        $emergencyTenor = 4;
        $emergencyTotalInterest = round($emergencyPrincipal * 0.005 * $emergencyTenor, 2);
        $emergencyTotalPayable = $emergencyPrincipal + $emergencyTotalInterest;

        $pendingLoan = Loan::create([
            'loan_code' => 'LN-'.now()->format('Y').'-0002',
            'member_id' => $sitiMember->id,
            'loan_type' => 'emergency',
            'principal_amount' => $emergencyPrincipal,
            'tenor_months' => $emergencyTenor,
            'interest_rate' => 0.50,
            'admin_fee' => 0.00,
            'total_interest' => $emergencyTotalInterest,
            'total_payable' => $emergencyTotalPayable,
            'monthly_installment' => round($emergencyTotalPayable / $emergencyTenor, 2),
            'purpose' => 'Biaya darurat perbaikan atap rumah.',
            'status' => 'pending',
            'approved_by' => null,
            'approved_at' => null,
            'rejection_reason' => null,
        ]);

        LoanLog::create([
            'loan_id' => $pendingLoan->id,
            'user_id' => $sitiMember->user_id,
            'from_status' => null,
            'to_status' => 'pending',
            'notes' => 'Pengajuan pinjaman darurat menunggu verifikasi pengurus.',
        ]);
    }
}
