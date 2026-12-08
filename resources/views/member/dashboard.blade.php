@extends('layouts.app')

@section('title', 'Dashboard Anggota')
@section('header', 'Dashboard Anggota')

@section('content')
    <div class="mb-6 bg-white rounded-xl border border-slate-200 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="text-xs text-slate-500">Kode Anggota: <span class="font-semibold text-slate-700">{{ $member->member_code }}</span></div>
            <h2 class="text-xl font-bold text-slate-900 mt-0.5">Selamat datang, {{ auth()->user()->name }}</h2>
            <p class="text-xs text-slate-500 mt-1">NIK: {{ $member->nik }} • Bergabung sejak {{ $member->join_date->format('d M Y') }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if (Route::has('member.simulations.index'))
                <a href="{{ route('member.simulations.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Simulasi Bunga
                </a>
            @endif
            @if (Route::has('member.loans.create'))
                <a href="{{ route('member.loans.create') }}" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-xs font-semibold text-white">
                    Ajukan Pinjaman
                </a>
            @endif
        </div>
    </div>

    <!-- Savings & Limit KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-medium text-slate-500 uppercase">Total Simpanan Anda</div>
            <div class="mt-2 text-2xl font-bold text-emerald-700">Rp {{ number_format($savingsBreakdown['total'], 0, ',', '.') }}</div>
            <div class="mt-1 text-xs text-slate-500">Akumulasi seluruh jenis</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-medium text-slate-500 uppercase">Simpanan Pokok &amp; Wajib</div>
            <div class="mt-2 text-xl font-bold text-slate-900">
                Rp {{ number_format($savingsBreakdown['pokok'] + $savingsBreakdown['wajib'], 0, ',', '.') }}
            </div>
            <div class="mt-1 text-xs text-slate-500">
                Pokok: Rp {{ number_format($savingsBreakdown['pokok'], 0, ',', '.') }} • Wajib: Rp {{ number_format($savingsBreakdown['wajib'], 0, ',', '.') }}
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-medium text-slate-500 uppercase">Simpanan Sukarela</div>
            <div class="mt-2 text-xl font-bold text-slate-900">Rp {{ number_format($savingsBreakdown['sukarela'], 0, ',', '.') }}</div>
            <div class="mt-1 text-xs text-slate-500">Saldo sukarela tercatat</div>
        </div>

        <div class="bg-indigo-50 rounded-xl border border-indigo-200 p-5 shadow-xs">
            <div class="text-xs font-medium text-indigo-700 uppercase">Plafon Pinjaman Maksimal</div>
            <div class="mt-2 text-2xl font-bold text-indigo-900">Rp {{ number_format($maxLoanLimit, 0, ',', '.') }}</div>
            <div class="mt-1 text-xs text-indigo-700">3× Total Simpanan Anda</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Active Loan Status -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <h3 class="font-semibold text-slate-900 text-sm mb-3">Status Pinjaman Aktif</h3>
            @if ($activeLoan)
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Kode Pinjaman</span>
                        <span class="font-semibold text-slate-900">{{ $activeLoan->loan_code }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Produk</span>
                        <span class="font-medium">{{ $activeLoan->loan_type === 'productive' ? 'Pinjaman Produktif' : 'Pinjaman Darurat' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Pokok Pinjaman</span>
                        <span class="font-semibold">Rp {{ number_format((float) $activeLoan->principal_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tenor</span>
                        <span>{{ $activeLoan->tenor_months }} bulan</span>
                    </div>
                    <div class="flex justify-between items-center pt-1">
                        <span class="text-slate-500">Status</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $activeLoan->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $activeLoan->status === 'approved' ? 'Disetujui (Berjalan)' : 'Menunggu Persetujuan' }}
                        </span>
                    </div>
                </div>
            @else
                <p class="text-sm text-slate-500">Anda tidak memiliki pinjaman aktif atau pengajuan yang sedang diproses.</p>
            @endif
        </div>

        <!-- Next Installment -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <h3 class="font-semibold text-slate-900 text-sm mb-3">Tagihan Angsuran Terdekat</h3>
            @if ($nextInstallment)
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Angsuran Ke-</span>
                        <span class="font-semibold text-slate-900">{{ $nextInstallment->installment_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Jatuh Tempo</span>
                        <span class="font-medium {{ $nextInstallment->due_date->isPast() ? 'text-rose-600 font-semibold' : 'text-slate-900' }}">
                            {{ $nextInstallment->due_date->format('d M Y') }}
                            @if ($nextInstallment->due_date->isPast())
                                (Terlambat)
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Nominal Tagihan</span>
                        <span class="font-bold text-slate-900">Rp {{ number_format((float) $nextInstallment->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            @else
                <p class="text-sm text-slate-500">Tidak ada tagihan angsuran yang perlu dibayar saat ini.</p>
            @endif
        </div>
    </div>
@endsection
