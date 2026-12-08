@extends('layouts.app')

@section('title', 'Simulasi Bunga Pinjaman')
@section('header', 'Simulasi Perbandingan Bunga Pinjaman')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs mb-6">
        <form method="GET" action="{{ route('member.simulations.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label for="principal" class="block text-sm font-medium text-slate-700 mb-1">Nominal Pinjaman (Rp)</label>
                <input id="principal" name="principal" type="number" min="100000" step="100000" value="{{ (int) $principal }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            </div>
            <div>
                <label for="tenor_months" class="block text-sm font-medium text-slate-700 mb-1">Tenor (Bulan)</label>
                <input id="tenor_months" name="tenor_months" type="number" min="1" max="36" value="{{ $tenorMonths }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            </div>
            <div>
                <button type="submit"
                        class="w-full py-2 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition">
                    Hitung Simulasi
                </button>
            </div>
        </form>
    </div>

    <!-- Side-by-Side Comparison -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach (['productive', 'emergency'] as $key)
            @php $item = $comparison[$key]; @endphp
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden flex flex-col">
                <div class="px-5 py-4 border-b border-slate-100 {{ $key === 'productive' ? 'bg-indigo-50' : 'bg-emerald-50' }}">
                    <h2 class="font-bold text-slate-900">{{ $item['product_name'] }}</h2>
                    <p class="text-xs text-slate-600 mt-0.5">
                        {{ $key === 'productive' ? 'Bunga efektif/menurun 1,0%/bulan • Biaya admin 1,5% • Tenor 3–36 bln' : 'Bunga flat 0,5%/bulan • Bebas biaya admin 0% • Tenor 1–6 bln' }}
                    </p>
                </div>

                @if ($item['available'])
                    <div class="p-5 space-y-2 text-sm border-b border-slate-100">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Pokok Pinjaman</span>
                            <span class="font-semibold">Rp {{ number_format($item['principal'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Biaya Admin</span>
                            <span class="font-semibold">Rp {{ number_format($item['admin_fee'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Total Bunga ({{ $item['tenor_months'] }} bln)</span>
                            <span class="font-semibold text-amber-700">Rp {{ number_format($item['total_interest'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Total Pengembalian</span>
                            <span class="font-bold text-slate-900">Rp {{ number_format($item['total_payable'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-slate-100">
                            <span class="text-slate-600 font-medium">Rata-rata Cicilan / Bulan</span>
                            <span class="font-bold text-emerald-700">Rp {{ number_format($item['monthly_installment'], 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="overflow-x-auto max-h-80 overflow-y-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-xs">
                            <thead class="bg-slate-50 text-slate-600 uppercase sticky top-0">
                                <tr>
                                    <th class="px-3 py-2 text-center">Bln</th>
                                    <th class="px-3 py-2 text-right">Pokok</th>
                                    <th class="px-3 py-2 text-right">Bunga</th>
                                    <th class="px-3 py-2 text-right">Total</th>
                                    <th class="px-3 py-2 text-right">Sisa Pokok</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($item['schedule'] as $row)
                                    <tr>
                                        <td class="px-3 py-2 text-center font-medium">{{ $row['installment_number'] }}</td>
                                        <td class="px-3 py-2 text-right">Rp {{ number_format($row['principal_portion'], 0, ',', '.') }}</td>
                                        <td class="px-3 py-2 text-right text-amber-700">Rp {{ number_format($row['interest_portion'], 0, ',', '.') }}</td>
                                        <td class="px-3 py-2 text-right font-semibold">Rp {{ number_format($row['total_amount'], 0, ',', '.') }}</td>
                                        <td class="px-3 py-2 text-right text-slate-500">Rp {{ number_format($row['remaining_principal'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-6 text-sm text-rose-700 bg-rose-50 m-5 rounded-lg border border-rose-200">
                        {{ $item['error'] }}
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@endsection
