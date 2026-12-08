@extends('layouts.app')

@section('title', 'Dashboard Anggota')
@section('header', 'Dashboard Anggota')

@section('content')
    <section aria-labelledby="member-welcome-heading" class="mb-6 flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <div class="min-w-0">
            <p class="text-sm text-slate-600">
                Kode anggota:
                <span class="font-semibold text-slate-900">{{ $member->member_code }}</span>
            </p>
            <h2 id="member-welcome-heading" class="mt-2 text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
                Selamat datang, {{ auth()->user()->name }}
            </h2>
            <p class="mt-2 text-sm text-slate-600">
                NIK {{ $member->nik }} <span aria-hidden="true">·</span>
                Anggota sejak {{ $member->join_date->format('d M Y') }}
            </p>
        </div>
        <nav aria-label="Aksi anggota" class="flex flex-wrap gap-2">
            @if (Route::has('member.simulations.index'))
                <a href="{{ route('member.simulations.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600">
                    Simulasi bunga
                </a>
            @endif
            @if (Route::has('member.loans.create'))
                <a href="{{ route('member.loans.create') }}" class="rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/25">
                    Ajukan pinjaman
                </a>
            @endif
        </nav>
    </section>

    <section aria-labelledby="savings-summary-heading" class="mb-8">
        <div class="mb-4">
            <h2 id="savings-summary-heading" class="text-lg font-semibold text-slate-900">Ringkasan simpanan dan pinjaman</h2>
            <p class="mt-1 text-sm text-slate-600">Lihat saldo simpanan dan batas pinjaman Anda saat ini.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-medium text-slate-600">Total simpanan</h3>
                <p class="mt-3 break-words text-2xl font-bold tracking-tight text-emerald-700">Rp {{ number_format($savingsBreakdown['total'], 0, ',', '.') }}</p>
                <p class="mt-2 text-sm text-slate-500">Gabungan seluruh jenis simpanan</p>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-medium text-slate-600">Simpanan pokok dan wajib</h3>
                <p class="mt-3 break-words text-2xl font-bold tracking-tight text-slate-900">
                    Rp {{ number_format($savingsBreakdown['pokok'] + $savingsBreakdown['wajib'], 0, ',', '.') }}
                </p>
                <p class="mt-2 text-sm text-slate-500">
                    Pokok Rp {{ number_format($savingsBreakdown['pokok'], 0, ',', '.') }}
                    <span aria-hidden="true">·</span>
                    Wajib Rp {{ number_format($savingsBreakdown['wajib'], 0, ',', '.') }}
                </p>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-medium text-slate-600">Simpanan sukarela</h3>
                <p class="mt-3 break-words text-2xl font-bold tracking-tight text-slate-900">Rp {{ number_format($savingsBreakdown['sukarela'], 0, ',', '.') }}</p>
                <p class="mt-2 text-sm text-slate-500">Saldo sukarela yang tercatat</p>
            </article>

            <article class="rounded-xl border border-indigo-200 bg-indigo-50 p-5 shadow-sm">
                <h3 class="text-sm font-medium text-indigo-800">Batas pinjaman maksimal</h3>
                <p class="mt-3 break-words text-2xl font-bold tracking-tight text-indigo-900">Rp {{ number_format($maxLoanLimit, 0, ',', '.') }}</p>
                <p class="mt-2 text-sm text-indigo-800">Maksimal 3 kali total simpanan</p>
            </article>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <section aria-labelledby="active-loan-heading" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-4">
                <h2 id="active-loan-heading" class="font-semibold text-slate-900">Status pinjaman</h2>
                <p class="mt-1 text-sm text-slate-600">Informasi pinjaman yang sedang berjalan atau diproses.</p>
            </div>
            @if ($activeLoan)
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <dt class="text-slate-600">Kode pinjaman</dt>
                        <dd class="font-semibold text-slate-900">{{ $activeLoan->loan_code }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <dt class="text-slate-600">Jenis pinjaman</dt>
                        <dd class="font-medium text-slate-900">{{ $activeLoan->loan_type === 'productive' ? 'Pinjaman produktif' : 'Pinjaman darurat' }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <dt class="text-slate-600">Pokok pinjaman</dt>
                        <dd class="font-semibold text-slate-900">Rp {{ number_format((float) $activeLoan->principal_amount, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <dt class="text-slate-600">Lama pinjaman</dt>
                        <dd class="font-medium text-slate-900">{{ $activeLoan->tenor_months }} bulan</dd>
                    </div>
                    <div class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <dt class="text-slate-600">Status</dt>
                        <dd>
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $activeLoan->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $activeLoan->status === 'approved' ? 'Disetujui · sedang berjalan' : 'Menunggu persetujuan' }}
                            </span>
                        </dd>
                    </div>
                </dl>
            @else
                <div class="rounded-lg bg-slate-50 p-4">
                    <p class="font-medium text-slate-800">Belum ada pinjaman aktif.</p>
                    <p class="mt-1 text-sm text-slate-600">Pengajuan yang sedang diproses atau pinjaman aktif akan muncul di sini.</p>
                </div>
            @endif
        </section>

        <section aria-labelledby="next-installment-heading" class="rounded-xl border p-5 shadow-sm sm:p-6 {{ $nextInstallment && $nextInstallment->due_date->isPast() ? 'border-amber-200 bg-amber-50' : 'border-slate-200 bg-white' }}">
            <div class="mb-4">
                <h2 id="next-installment-heading" class="font-semibold text-slate-900">Tagihan angsuran berikutnya</h2>
                <p class="mt-1 text-sm text-slate-600">Periksa tanggal jatuh tempo dan jumlah yang perlu dibayar.</p>
            </div>
            @if ($nextInstallment)
                <dl class="divide-y divide-slate-200/70 text-sm">
                    <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <dt class="text-slate-600">Angsuran ke</dt>
                        <dd class="font-semibold text-slate-900">{{ $nextInstallment->installment_number }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <dt class="text-slate-600">Jatuh tempo</dt>
                        <dd class="font-medium {{ $nextInstallment->due_date->isPast() ? 'text-rose-700' : 'text-slate-900' }}">
                            {{ $nextInstallment->due_date->format('d M Y') }}
                            @if ($nextInstallment->due_date->isPast())
                                <span class="font-semibold">(Terlambat)</span>
                            @endif
                        </dd>
                    </div>
                    <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <dt class="text-slate-600">Jumlah tagihan</dt>
                        <dd class="text-lg font-bold text-slate-900">Rp {{ number_format((float) $nextInstallment->total_amount, 0, ',', '.') }}</dd>
                    </div>
                </dl>
                @if (Route::has('member.loans.index'))
                    <a href="{{ route('member.loans.index') }}" class="mt-4 inline-flex rounded-lg px-3 py-2 text-sm font-semibold text-emerald-700 hover:bg-white/70 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600">
                        Lihat pinjaman dan angsuran
                    </a>
                @endif
            @else
                <div class="rounded-lg bg-white/70 p-4">
                    <p class="font-medium text-slate-800">Tidak ada tagihan yang perlu dibayar saat ini.</p>
                    <p class="mt-1 text-sm text-slate-600">Tagihan berikutnya akan muncul di bagian ini.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
