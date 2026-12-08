<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSavingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'type' => ['required', 'in:pokok,wajib,sukarela'],
            'amount' => ['required', 'numeric', 'min:1000'],
            'transaction_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'member_id.required' => 'Anggota wajib dipilih.',
            'type.required' => 'Jenis simpanan wajib dipilih.',
            'amount.required' => 'Nominal simpanan wajib diisi.',
            'amount.min' => 'Nominal simpanan minimal Rp 1.000.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
        ];
    }
}
