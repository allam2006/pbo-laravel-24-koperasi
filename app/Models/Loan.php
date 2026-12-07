<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\LoanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    /** @use HasFactory<LoanFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'loan_code',
        'member_id',
        'loan_type',
        'principal_amount',
        'tenor_months',
        'interest_rate',
        'admin_fee',
        'total_interest',
        'total_payable',
        'monthly_installment',
        'purpose',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'principal_amount' => 'decimal:2',
            'tenor_months' => 'integer',
            'interest_rate' => 'decimal:2',
            'admin_fee' => 'decimal:2',
            'total_interest' => 'decimal:2',
            'total_payable' => 'decimal:2',
            'monthly_installment' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * Get the member who applied for this loan.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the admin user who approved this loan.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get all installment schedules for this loan.
     */
    public function installments(): HasMany
    {
        return $this->hasMany(Installment::class);
    }

    /**
     * Get all status transition audit logs for this loan.
     */
    public function loanLogs(): HasMany
    {
        return $this->hasMany(LoanLog::class);
    }
}
