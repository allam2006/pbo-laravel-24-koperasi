<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\LoanLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanLog extends Model
{
    /** @use HasFactory<LoanLogFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'loan_id',
        'user_id',
        'from_status',
        'to_status',
        'notes',
    ];

    /**
     * Get the loan associated with this audit log entry.
     */
    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * Get the user who triggered this loan status change.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
