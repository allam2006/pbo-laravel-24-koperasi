@extends('layouts.app')

@section('title', 'Riwayat Simpanan')
@section('header', 'Riwayat Simpanan Pribadi')

@section('content')
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <div class="text-xs text-slate-500">Simpanan Pokok</div>
            <div class="mt-1 text-lg font-bold text-slate-900">Rp {{ number_format($savingsBreakdown['pokok'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <div class="text-xs text-slate-500">Simpanan Wajib</div>
            <div class="mt-1 text-lg font-bold text-slate-900">Rp {{ number_format($savingsBreakdown['wajib'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <div class="text-xs text-slate-500">Simpanan Sukarela</div>
            <div class="mt-1 text-lg font-bold text-slate-900">Rp {{ number_format($savingsBreakdown['sukarela'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-emerald-50 rounded-xl border border-emerald-200 p-4 shadow-xs">
            <div class="text-xs text-emerald-700 font-medium">Total Saldo Simpanan</div>
            <div class="mt-1 text-lg font-bold text-emerald-900">Rp {{ number_format($savingsBreakdown['total'], 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold">Tanggal</th>
                        <th class="px-5 py-3 text-left font-semibold">Jenis Simpanan</th>
                        <th class="px-5 py-3 text-right font-semibold">Nominal</th>
                        <th class="px-5 py-3 text-left font-semibold">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($savings as $saving)
                        <tr>
                            <td class="px-5 py-3.5 text-slate-600">{{ $saving->transaction_date->format('d/m/Y') }}</td>
                            <td class="px-5 py-3.5 font-medium">{{ ucfirst($saving->type) }}</td>
                            <td class="px-5 py-3.5 text-right font-semibold text-emerald-700">Rp {{ number_format((float) $saving->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $saving->notes ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada transaksi simpanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($savings->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">{{ $savings->links() }}</div>
        @endif
    </div>
@endsection
