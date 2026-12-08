@extends('layouts.app')

@section('title', 'Riwayat Simpanan')
@section('header', 'Riwayat Simpanan Pribadi')

@section('content')
    <div class="mb-5">
        <p class="text-sm leading-6 text-slate-600">Periksa saldo tiap jenis simpanan dan catatan transaksi yang masuk ke akun Anda.</p>
    </div>

    <section aria-labelledby="savings-balance-heading" class="mb-8">
        <div class="mb-4">
            <h2 id="savings-balance-heading" class="text-lg font-semibold text-slate-900">Ringkasan saldo</h2>
            <p class="mt-1 text-sm text-slate-600">Saldo yang tercatat untuk masing-masing jenis simpanan.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-medium text-slate-600">Simpanan pokok</h3>
                <p class="mt-3 break-words text-xl font-bold text-slate-900">Rp {{ number_format($savingsBreakdown['pokok'], 0, ',', '.') }}</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-medium text-slate-600">Simpanan wajib</h3>
                <p class="mt-3 break-words text-xl font-bold text-slate-900">Rp {{ number_format($savingsBreakdown['wajib'], 0, ',', '.') }}</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-medium text-slate-600">Simpanan sukarela</h3>
                <p class="mt-3 break-words text-xl font-bold text-slate-900">Rp {{ number_format($savingsBreakdown['sukarela'], 0, ',', '.') }}</p>
            </article>
            <article class="rounded-xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
                <h3 class="text-sm font-semibold text-emerald-800">Total saldo simpanan</h3>
                <p class="mt-3 break-words text-xl font-bold text-emerald-900">Rp {{ number_format($savingsBreakdown['total'], 0, ',', '.') }}</p>
            </article>
        </div>
    </section>

    <section aria-labelledby="savings-history-heading" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <header class="border-b border-slate-200 px-5 py-4">
            <h2 id="savings-history-heading" class="font-semibold text-slate-900">Daftar transaksi</h2>
            <p class="mt-1 text-sm text-slate-600">Tanggal, jenis simpanan, nominal, dan keterangan transaksi.</p>
        </header>

        <div class="divide-y divide-slate-100">
            @forelse ($savings as $saving)
                <article class="px-5 py-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h3 class="font-semibold text-slate-900">Simpanan {{ ucfirst($saving->type) }}</h3>
                            <p class="mt-1 text-sm text-slate-600">Tanggal transaksi: {{ $saving->transaction_date->format('d/m/Y') }}</p>
                        </div>
                        <p class="text-base font-bold text-emerald-700">+ Rp {{ number_format((float) $saving->amount, 0, ',', '.') }}</p>
                    </div>
                    <div class="mt-3 rounded-lg bg-slate-50 px-3 py-2.5">
                        <p class="text-xs font-medium text-slate-600">Keterangan</p>
                        <p class="mt-1 break-words text-sm text-slate-800">{{ $saving->notes ?: 'Tidak ada keterangan.' }}</p>
                    </div>
                </article>
            @empty
                <div class="px-5 py-10 text-center">
                    <h3 class="font-semibold text-slate-900">Belum ada transaksi simpanan</h3>
                    <p class="mt-1 text-sm text-slate-600">Transaksi yang tercatat akan muncul di halaman ini.</p>
                </div>
            @endforelse
        </div>

        @if ($savings->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">{{ $savings->links() }}</div>
        @endif
    </section>
@endsection
