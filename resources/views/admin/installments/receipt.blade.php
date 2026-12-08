@extends('layouts.app')

@section('title', 'Kwitansi Angsuran #' . $installment->installment_number)
@section('header', 'Kwitansi Pembayaran Angsuran')

@section('content')
    <div class="no-print mb-4 flex items-center justify-between">
        <a href="{{ route('admin.loans.show', $installment->loan_id) }}" class="text-sm text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Detail Pinjaman
        </a>
        <button type="button" onclick="window.print()"
                class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold">
            Cetak Kwitansi
        </button>
    </div>

    <div class="max-w-2xl mx-auto bg-white border border-slate-300 rounded-xl p-8 shadow-xs">
        <div class="border-b border-slate-200 pb-4 mb-6 flex justify-between items-start">
            <div>
                <h2 class="text-xl font-bold text-slate-900">KOPERASI SIMPAN PINJAM</h2>
                <p class="text-xs text-slate-500">Bukti Pembayaran Angsuran Resmi</p>
            </div>
            <div class="text-right text-xs text-slate-600">
                <div>No. Pinjaman: <strong class="font-mono">{{ $installment->loan->loan_code }}</strong></div>
                <div>Tanggal Bayar: <strong>{{ $installment->paid_at?->format('d/m/Y H:i') }}</strong></div>
            </div>
        </div>

        <div class="space-y-2.5 text-sm mb-6">
            <div class="flex justify-between">
                <span class="text-slate-500">Nama Anggota</span>
                <span class="font-semibold">{{ $installment->loan->member->user->name }} ({{ $installment->loan->member->member_code }})</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Angsuran Ke-</span>
                <span class="font-semibold">{{ $installment->installment_number }} dari {{ $installment->loan->tenor_months }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Tanggal Jatuh Tempo</span>
                <span>{{ $installment->due_date->format('d/m/Y') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Angsuran Pokok</span>
                <span>Rp {{ number_format((float) $installment->principal_portion, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Bunga</span>
                <span>Rp {{ number_format((float) $installment->interest_portion, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Denda Keterlambatan ({{ $installment->late_days }} hari)</span>
                <span class="text-rose-600">Rp {{ number_format((float) $installment->late_fine, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between pt-3 border-t border-slate-200 text-base font-bold text-slate-900">
                <span>Total Dibayarkan</span>
                <span>Rp {{ number_format((float) $installment->paid_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="pt-6 border-t border-dashed border-slate-300 flex justify-between text-xs text-slate-500">
            <div>Status: <strong class="text-emerald-700 uppercase">LUNAS</strong></div>
            <div>Pengurus Koperasi</div>
        </div>
    </div>
@endsection
