<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Rules\CooperativeRule;
use App\Models\Member;
use App\Models\Saving;
use App\Models\User;
use App\Traits\CurrencyFormatterTrait;
use InvalidArgumentException;

/**
 * Service for managing member savings transactions and balance aggregations.
 */
class SavingService
{
    use CurrencyFormatterTrait;

    /**
     * Get the total savings balance across all types for a given member.
     */
    public function getTotalSavingsForMember(Member $member): float
    {
        return (float) $member->savings()->sum('amount');
    }

    /**
     * Get a breakdown of savings by type (pokok, wajib, sukarela) and total for a member.
     *
     * @return array{pokok: float, wajib: float, sukarela: float, total: float}
     */
    public function getSavingsBreakdownForMember(Member $member): array
    {
        $grouped = $member->savings()
            ->selectRaw('type, COALESCE(SUM(amount), 0) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $pokok = (float) ($grouped['pokok'] ?? 0);
        $wajib = (float) ($grouped['wajib'] ?? 0);
        $sukarela = (float) ($grouped['sukarela'] ?? 0);

        return [
            'pokok' => $pokok,
            'wajib' => $wajib,
            'sukarela' => $sukarela,
            'total' => round($pokok + $wajib + $sukarela, 2),
        ];
    }

    /**
     * Record a new saving transaction for a member.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws InvalidArgumentException If principal saving is below the cooperative minimum.
     */
    public function recordSaving(array $data, User $recorder): Saving
    {
        $amount = (float) $data['amount'];

        if (($data['type'] ?? null) === 'pokok' && $amount < CooperativeRule::MIN_PRINCIPAL_SAVING) {
            throw new InvalidArgumentException(
                'Simpanan pokok minimal adalah '.$this->formatRupiah(CooperativeRule::MIN_PRINCIPAL_SAVING).'.'
            );
        }

        return Saving::create([
            'member_id' => $data['member_id'],
            'type' => $data['type'],
            'amount' => $amount,
            'transaction_date' => $data['transaction_date'],
            'notes' => $data['notes'] ?? null,
            'recorded_by' => $recorder->id,
        ]);
    }

    /**
     * Update an existing saving transaction.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws InvalidArgumentException If principal saving is below the cooperative minimum.
     */
    public function updateSaving(Saving $saving, array $data): Saving
    {
        $amount = (float) $data['amount'];

        if (($data['type'] ?? $saving->type) === 'pokok' && $amount < CooperativeRule::MIN_PRINCIPAL_SAVING) {
            throw new InvalidArgumentException(
                'Simpanan pokok minimal adalah '.$this->formatRupiah(CooperativeRule::MIN_PRINCIPAL_SAVING).'.'
            );
        }

        $saving->update([
            'member_id' => $data['member_id'] ?? $saving->member_id,
            'type' => $data['type'] ?? $saving->type,
            'amount' => $amount,
            'transaction_date' => $data['transaction_date'] ?? $saving->transaction_date,
            'notes' => $data['notes'] ?? $saving->notes,
        ]);

        return $saving->fresh();
    }

    /**
     * Delete a saving transaction record.
     */
    public function deleteSaving(Saving $saving): void
    {
        $saving->delete();
    }
}
