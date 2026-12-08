@extends('layouts.app')

@section('title', 'Manajemen Pinjaman')
@section('header', 'Manajemen Pengajuan & Pinjaman')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <form method="GET" action="{{ route('admin.loans.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected($status === 'pending')>Menunggu Persetujuan</option>
                    <option value="approved" @selected($status === 'approved')>Disetujui (Berjalan)</option>
                    <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
                    <option value="paid_off" @selected($status === 'paid_off')>Lunas</option>
                </select>
                <select name="loan_type" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                    <option value="">Semua Produk</option>
                    <option value="productive" @selected($loanType === 'productive')>Pinjaman Produktif</option>
                    <option value="emergency" @selected($loanType === 'emergency')>Pinjaman Darurat</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium">
                    Filter
                </button>
                @if ($status !== '' || $loanType !== '')
                    <a href="{{ route('admin.loans.index') }}" class="px-3 py-2 text-sm text-slate-600 hover:text-slate-900">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold">Kode</th>
                        <th class="px-5 py-3 text-left font-semibold">Anggota</th>
                        <th class="px-5 py-3 text-left font-semibold">Produk</th>
                        <th class="px-5 py-3 text-right font-semibold">Pokok Pinjaman</th>
                        <th class="px-5 py-3 text-center font-semibold">Tenor</th>
                        <th class="px-5 py-3 text-left font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($loans as $loan)
                        @php
                            $badgeClass = match ($loan->status) {
                                'approved' => 'bg-emerald-100 text-emerald-800',
                                'pending' => 'bg-amber-100 text-amber-800',
                                'rejected' => 'bg-rose-100 text-rose-800',
                                'paid_off' => 'bg-indigo-100 text-indigo-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                            $statusLabel = match ($loan->status) {
                                'approved' => 'Disetujui',
                                'pending' => 'Menunggu',
                                'rejected' => 'Ditolak',
                                'paid_off' => 'Lunas',
                                default => $loan->status,
                            };
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5 font-mono font-semibold text-slate-800">{{ $loan->loan_code }}</td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-slate-900">{{ $loan->member->user->name }}</div>
                                <div class="text-xs text-slate-500 font-mono">{{ $loan->member->member_code }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                {{ $loan->loan_type === 'productive' ? 'Pinjaman Produktif' : 'Pinjaman Darurat' }}
                            </td>
                            <td class="px-5 py-3.5 text-right font-semibold text-slate-900">
                                Rp {{ number_format((float) $loan->principal_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 text-center">{{ $loan->tenor_months }} bln</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.loans.show', $loan) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                    Kelola &amp; Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-slate-500">Belum ada data pinjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($loans->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $loans->links() }}
            </div>
        @endif
    </div>
@endsection
