<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Loan;
use App\Models\LoanLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LoanLog>
 */
class LoanLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'loan_id' => Loan::factory(),
            'user_id' => User::factory(),
            'from_status' => null,
            'to_status' => 'pending',
            'notes' => 'Pengajuan pinjaman baru dibuat.',
        ];
    }
}
