<?php

declare(strict_types=1);

namespace App\Http\Requests\Member;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoanApplicationRequest extends FormRequest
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
            'loan_type' => ['required', 'in:productive,emergency'],
            'principal_amount' => ['required', 'numeric', 'min:100000'],
            'tenor_months' => ['required', 'integer', 'min:1'],
            'purpose' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'loan_type.required' => 'Jenis produk pinjaman wajib dipilih.',
            'loan_type.in' => 'Jenis produk pinjaman tidak valid.',
            'principal_amount.required' => 'Nominal pinjaman wajib diisi.',
            'principal_amount.numeric' => 'Nominal pinjaman harus berupa angka.',
            'principal_amount.min' => 'Nominal pengajuan pinjaman minimal Rp 100.000.',
            'tenor_months.required' => 'Tenor pinjaman wajib diisi.',
            'tenor_months.integer' => 'Tenor pinjaman harus berupa bilangan bulat.',
            'tenor_months.min' => 'Tenor minimal 1 bulan.',
            'purpose.required' => 'Tujuan penggunaan pinjaman wajib diisi.',
            'purpose.min' => 'Tujuan pinjaman minimal 5 karakter.',
        ];
    }
}
