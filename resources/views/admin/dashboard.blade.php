@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Pengurus Koperasi')

@section('content')
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">Anggota Aktif</div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($activeMembersCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-xs text-emerald-600">Terdaftar &amp; aktif</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Kas Simpanan</div>
            <div class="mt-2 text-2xl font-bold text-emerald-700">Rp {{ number_format($totalSavings, 0, ',', '.') }}</div>
            <div class="mt-1 text-xs text-slate-500">Pokok, wajib, &amp; sukarela</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">Pinjaman Beredar</div>
            <div class="mt-2 text-2xl font-bold text-indigo-700">Rp {{ number_format($totalActiveLoans, 0, ',', '.') }}</div>
            <div class="mt-1 text-xs text-slate-500">Status disetujui (aktif)</div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">Angsuran Jatuh Tempo</div>
            <div class="mt-2 text-2xl font-bold text-amber-600">{{ $overdueInstallmentsCount }}</div>
            <div class="mt-1 text-xs text-slate-500">Belum dibayar s.d. hari ini</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pending Loans -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900 text-sm">Pengajuan Pinjaman Menunggu</h2>
                @if (Route::has('admin.loans.index'))
                    <a href="{{ route('admin.loans.index', ['status' => 'pending']) }}" class="text-xs font-medium text-emerald-600 hover:text-emerald-700">
                        Lihat Semua
                    </a>
                @endif
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($pendingLoans as $loan)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <div class="font-medium text-slate-900">{{ $loan->member->user->name }}</div>
                            <div class="text-xs text-slate-500">
                                {{ $loan->loan_code }} • {{ $loan->loan_type === 'productive' ? 'Produktif' : 'Darurat' }} • {{ $loan->tenor_months }} bln
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-semibold text-slate-900">Rp {{ number_format((float) $loan->principal_amount, 0, ',', '.') }}</div>
                            <span class="inline-block px-2 py-0.5 rounded-full text-[11px] font-medium bg-amber-100 text-amber-800">
                                Menunggu
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">
                        Tidak ada pengajuan pinjaman yang menunggu persetujuan.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Savings -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900 text-sm">Transaksi Simpanan Terbaru</h2>
                <a href="{{ route('admin.savings.index') }}" class="text-xs font-medium text-emerald-600 hover:text-emerald-700">
                    Lihat Semua
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentSavings as $saving)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <div class="font-medium text-slate-900">{{ $saving->member->user->name }}</div>
                            <div class="text-xs text-slate-500">
                                Simpanan {{ ucfirst($saving->type) }} • {{ $saving->transaction_date->format('d/m/Y') }}
                            </div>
                        </div>
                        <div class="font-semibold text-emerald-700">
                            + Rp {{ number_format((float) $saving->amount, 0, ',', '.') }}
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">
                        Belum ada transaksi simpanan tercatat.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
