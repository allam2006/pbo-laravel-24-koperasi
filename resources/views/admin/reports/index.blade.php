@extends('layouts.app')

@section('title', 'Laporan & Cetak')
@section('header', 'Laporan Kas Simpanan & Pinjaman')

@section('content')
    <!-- Filter & Print Controls -->
    <div class="no-print bg-white rounded-xl border border-slate-200 p-5 shadow-xs mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="start_date" class="block text-xs font-medium text-slate-600 mb-1">Dari Tanggal</label>
                <input id="start_date" type="date" name="start_date" value="{{ $startDate }}"
                       class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="end_date" class="block text-xs font-medium text-slate-600 mb-1">Sampai Tanggal</label>
                <input id="end_date" type="date" name="end_date" value="{{ $endDate }}"
                       class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium">
                Tampilkan Laporan
            </button>
        </form>

        <button type="button" onclick="window.print()"
                class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
            Cetak Laporan
        </button>
    </div>

    <!-- Print Header -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs mb-6">
        <div class="border-b border-slate-200 pb-4 mb-5">
            <h2 class="text-lg font-bold text-slate-900">LAPORAN KEUANGAN KOPERASI SIMPAN PINJAM</h2>
            <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s.d. {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                <div class="text-xs text-slate-500">Total Kas Simpanan Masuk</div>
                <div class="mt-1 text-lg font-bold text-emerald-700">Rp {{ number_format($savingsSummary['total'], 0, ',', '.') }}</div>
                <div class="text-[11px] text-slate-500 mt-1">
                    Pokok: Rp {{ number_format($savingsSummary['pokok'], 0, ',', '.') }} | Wajib: Rp {{ number_format($savingsSummary['wajib'], 0, ',', '.') }}
                </div>
            </div>
            <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                <div class="text-xs text-slate-500">Simpanan Sukarela</div>
                <div class="mt-1 text-lg font-bold text-slate-900">Rp {{ number_format($savingsSummary['sukarela'], 0, ',', '.') }}</div>
            </div>
            <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                <div class="text-xs text-slate-500">Pinjaman Disalurkan</div>
                <div class="mt-1 text-lg font-bold text-indigo-700">Rp {{ number_format($loanSummary['total_disbursed'], 0, ',', '.') }}</div>
            </div>
            <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                <div class="text-xs text-slate-500">Angsuran &amp; Denda Masuk</div>
                <div class="mt-1 text-lg font-bold text-slate-900">Rp {{ number_format($loanSummary['total_installments_paid'], 0, ',', '.') }}</div>
                <div class="text-[11px] text-rose-600 mt-1">Termasuk denda: Rp {{ number_format($loanSummary['total_fines_collected'], 0, ',', '.') }}</div>
            </div>
        </div>

        <h3 class="font-semibold text-sm text-slate-900 mb-2">Rincian Transaksi Simpanan</h3>
        <div class="overflow-x-auto mb-6">
            <table class="min-w-full divide-y divide-slate-200 text-xs">
                <thead class="bg-slate-50 text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-2 text-left">Tanggal</th>
                        <th class="px-4 py-2 text-left">Anggota</th>
                        <th class="px-4 py-2 text-left">Jenis</th>
                        <th class="px-4 py-2 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($savings as $s)
                        <tr>
                            <td class="px-4 py-2">{{ $s->transaction_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-2">{{ $s->member->user->name }} ({{ $s->member->member_code }})</td>
                            <td class="px-4 py-2">{{ ucfirst($s->type) }}</td>
                            <td class="px-4 py-2 text-right font-medium">Rp {{ number_format((float) $s->amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-4 text-center text-slate-500">Tidak ada transaksi simpanan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <h3 class="font-semibold text-sm text-slate-900 mb-2">Rincian Pembayaran Angsuran</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-xs">
                <thead class="bg-slate-50 text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-2 text-left">Tanggal Bayar</th>
                        <th class="px-4 py-2 text-left">Kode Pinjaman</th>
                        <th class="px-4 py-2 text-left">Anggota</th>
                        <th class="px-4 py-2 text-center">Angsuran Ke-</th>
                        <th class="px-4 py-2 text-right">Denda</th>
                        <th class="px-4 py-2 text-right">Total Dibayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($paidInstallments as $inst)
                        <tr>
                            <td class="px-4 py-2">{{ $inst->paid_at?->format('d/m/Y') }}</td>
                            <td class="px-4 py-2 font-mono">{{ $inst->loan->loan_code }}</td>
                            <td class="px-4 py-2">{{ $inst->loan->member->user->name }}</td>
                            <td class="px-4 py-2 text-center">{{ $inst->installment_number }}</td>
                            <td class="px-4 py-2 text-right">Rp {{ number_format((float) $inst->late_fine, 0, ',', '.') }}</td>
                            <td class="px-4 py-2 text-right font-medium">Rp {{ number_format((float) $inst->paid_amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-4 text-center text-slate-500">Tidak ada pembayaran angsuran pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
