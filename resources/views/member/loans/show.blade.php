@extends('layouts.app')

@section('title', 'Detail Pinjaman ' . $loan->loan_code)
@section('header', 'Detail Pinjaman — ' . $loan->loan_code)

@section('content')
    <div class="mb-4">
        <a href="{{ route('member.loans.index') }}" class="text-sm text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Pinjaman Saya
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs mb-6 text-sm space-y-3">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <span class="font-mono font-bold text-base">{{ $loan->loan_code }}</span>
            <span class="px-3 py-1 rounded-full text-xs font-semibold
                {{ $loan->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : '' }}
                {{ $loan->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                {{ $loan->status === 'rejected' ? 'bg-rose-100 text-rose-800' : '' }}
                {{ $loan->status === 'paid_off' ? 'bg-indigo-100 text-indigo-800' : '' }}">
                {{ match ($loan->status) {
                    'approved' => 'Disetujui',
                    'pending' => 'Menunggu Persetujuan',
                    'rejected' => 'Ditolak',
                    'paid_off' => 'Lunas',
                    default => $loan->status,
                } }}
            </span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div><div class="text-xs text-slate-500">Produk</div><div class="font-semibold">{{ $loan->loan_type === 'productive' ? 'Produktif' : 'Darurat' }}</div></div>
            <div><div class="text-xs text-slate-500">Pokok</div><div class="font-semibold">Rp {{ number_format((float) $loan->principal_amount, 0, ',', '.') }}</div></div>
            <div><div class="text-xs text-slate-500">Total Bunga</div><div class="font-semibold">Rp {{ number_format((float) $loan->total_interest, 0, ',', '.') }}</div></div>
            <div><div class="text-xs text-slate-500">Total Tagihan</div><div class="font-bold text-emerald-700">Rp {{ number_format((float) $loan->total_payable, 0, ',', '.') }}</div></div>
        </div>

        @if ($loan->rejection_reason)
            <div class="rounded-lg bg-rose-50 border border-rose-200 p-3 text-xs text-rose-800">
                <strong>Alasan Penolakan:</strong> {{ $loan->rejection_reason }}
            </div>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 font-semibold text-sm text-slate-900">Jadwal Angsuran Anda</div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3 text-center">Ke-</th>
                        <th class="px-4 py-3 text-left">Jatuh Tempo</th>
                        <th class="px-4 py-3 text-right">Pokok</th>
                        <th class="px-4 py-3 text-right">Bunga</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-right">Denda</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($loan->installments as $inst)
                        <tr>
                            <td class="px-4 py-3 text-center font-semibold">{{ $inst->installment_number }}</td>
                            <td class="px-4 py-3">{{ $inst->due_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format((float) $inst->principal_portion, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format((float) $inst->interest_portion, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format((float) $inst->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-rose-600">
                                {{ (float) $inst->late_fine > 0 ? 'Rp ' . number_format((float) $inst->late_fine, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $inst->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $inst->status === 'paid' ? 'Lunas' : 'Belum Bayar' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-6 text-center text-slate-500">Jadwal angsuran akan tampil setelah pinjaman disetujui pengurus.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
