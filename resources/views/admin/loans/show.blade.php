@extends('layouts.app')

@section('title', 'Detail Pinjaman ' . $loan->loan_code)
@section('header', 'Detail Pinjaman — ' . $loan->loan_code)

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.loans.index') }}" class="text-sm text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Daftar Pinjaman
        </a>
    </div>

    <!-- Summary & Action Panel -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-3 text-sm">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <div class="font-mono font-bold text-base text-slate-900">{{ $loan->loan_code }}</div>
                    <div class="text-xs text-slate-500">Pemohon: {{ $loan->member->user->name }} ({{ $loan->member->member_code }})</div>
                </div>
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

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-1">
                <div>
                    <div class="text-xs text-slate-500">Produk Pinjaman</div>
                    <div class="font-semibold">{{ $loan->loan_type === 'productive' ? 'Pinjaman Produktif' : 'Pinjaman Darurat' }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Pokok Pinjaman</div>
                    <div class="font-semibold">Rp {{ number_format((float) $loan->principal_amount, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Tenor &amp; Bunga</div>
                    <div class="font-semibold">{{ $loan->tenor_months }} bln ({{ number_format((float) $loan->interest_rate, 1) }}%/bln)</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Biaya Admin</div>
                    <div class="font-semibold">Rp {{ number_format((float) $loan->admin_fee, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Total Bunga</div>
                    <div class="font-semibold">Rp {{ number_format((float) $loan->total_interest, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Total Pengembalian</div>
                    <div class="font-bold text-emerald-700">Rp {{ number_format((float) $loan->total_payable, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100">
                <span class="text-xs text-slate-500">Tujuan Pinjaman:</span>
                <p class="text-slate-800 mt-0.5">{{ $loan->purpose }}</p>
            </div>

            @if ($loan->rejection_reason)
                <div class="rounded-lg bg-rose-50 border border-rose-200 p-3 text-xs text-rose-800">
                    <strong>Alasan Penolakan:</strong> {{ $loan->rejection_reason }}
                </div>
            @endif
        </div>

        <!-- Approval / Rejection Actions -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <h3 class="font-semibold text-slate-900 text-sm mb-3">Tindakan Pengurus</h3>
            @if ($loan->status === 'pending')
                <form method="POST" action="{{ route('admin.loans.approve', $loan) }}" class="mb-4"
                      onsubmit="return confirm('Setujui pinjaman ini dan terbitkan jadwal angsuran?')">
                    @csrf
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition">
                        Setujui &amp; Generate Angsuran
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.loans.reject', $loan) }}" class="space-y-3 pt-3 border-t border-slate-100">
                    @csrf
                    <div>
                        <label for="rejection_reason" class="block text-xs font-medium text-slate-700 mb-1">Alasan Penolakan</label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="2" required placeholder="Tuliskan alasan penolakan..."
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs focus:border-rose-500 focus:outline-none"></textarea>
                    </div>
                    <button type="submit"
                            class="w-full py-2 px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold transition">
                        Tolak Pengajuan
                    </button>
                </form>
            @else
                <div class="text-xs text-slate-500 space-y-1">
                    <p>Pengajuan ini sudah diproses.</p>
                    @if ($loan->approver)
                        <p>Diproses oleh: <strong class="text-slate-800">{{ $loan->approver->name }}</strong></p>
                    @endif
                    @if ($loan->approved_at)
                        <p>Tanggal: {{ $loan->approved_at->format('d M Y H:i') }}</p>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Installment Schedule -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-slate-100 font-semibold text-sm text-slate-900">
            Jadwal &amp; Pembayaran Angsuran
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3 text-center font-semibold">Ke-</th>
                        <th class="px-4 py-3 text-left font-semibold">Jatuh Tempo</th>
                        <th class="px-4 py-3 text-right font-semibold">Pokok</th>
                        <th class="px-4 py-3 text-right font-semibold">Bunga</th>
                        <th class="px-4 py-3 text-right font-semibold">Total Tagihan</th>
                        <th class="px-4 py-3 text-right font-semibold">Denda</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($loan->installments as $inst)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-center font-semibold">{{ $inst->installment_number }}</td>
                            <td class="px-4 py-3">{{ $inst->due_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format((float) $inst->principal_portion, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format((float) $inst->interest_portion, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format((float) $inst->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-rose-600">
                                @if ((float) $inst->late_fine > 0)
                                    Rp {{ number_format((float) $inst->late_fine, 0, ',', '.') }} ({{ $inst->late_days }} hr)
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $inst->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $inst->status === 'paid' ? 'Lunas' : 'Belum Bayar' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if ($inst->status === 'unpaid')
                                    <form method="POST" action="{{ route('admin.installments.pay', $inst) }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        <input type="date" name="payment_date" value="{{ now()->toDateString() }}"
                                               class="rounded border border-slate-300 px-2 py-1 text-xs" title="Tanggal bayar">
                                        <button type="submit"
                                                class="px-3 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                            Bayar
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.installments.receipt', $inst) }}" target="_blank"
                                       class="text-indigo-600 hover:text-indigo-800 text-xs font-semibold">
                                        Cetak Kwitansi
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-6 text-center text-slate-500">
                                Jadwal angsuran akan dibuat otomatis setelah pinjaman disetujui.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Loan Audit Logs -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 font-semibold text-sm text-slate-900">
            Riwayat Audit Status (Loan Logs)
        </div>
        <div class="divide-y divide-slate-100">
            @foreach ($loan->loanLogs as $log)
                <div class="px-5 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs">
                    <div>
                        <span class="font-semibold text-slate-800">{{ $log->user->name }}</span>
                        mengubah status:
                        <span class="font-mono bg-slate-100 px-1.5 py-0.5 rounded">{{ $log->from_status ?? 'baru' }}</span>
                        &rarr;
                        <span class="font-mono bg-emerald-50 text-emerald-800 px-1.5 py-0.5 rounded font-semibold">{{ $log->to_status }}</span>
                        @if ($log->notes)
                            <div class="text-slate-500 mt-1">{{ $log->notes }}</div>
                        @endif
                    </div>
                    <div class="text-slate-400">{{ $log->created_at->format('d/m/Y H:i') }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
