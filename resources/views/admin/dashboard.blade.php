@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Pengurus Koperasi')

@section('content')
    <section aria-labelledby="summary-heading" class="mb-8">
        <div class="mb-4">
            <h2 id="summary-heading" class="text-lg font-semibold text-slate-900">Ringkasan koperasi</h2>
            <p class="mt-1 text-sm text-slate-600">Pantau kondisi simpanan, pinjaman, dan angsuran dalam satu tampilan.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-medium text-slate-600">Anggota aktif</h3>
                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ number_format($activeMembersCount, 0, ',', '.') }}</p>
                <p class="mt-2 text-sm text-slate-500">Anggota terdaftar dengan status aktif</p>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-medium text-slate-600">Total simpanan</h3>
                <p class="mt-3 break-words text-2xl font-bold tracking-tight text-emerald-700">Rp {{ number_format($totalSavings, 0, ',', '.') }}</p>
                <p class="mt-2 text-sm text-slate-500">Gabungan simpanan pokok, wajib, dan sukarela</p>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-medium text-slate-600">Pinjaman aktif</h3>
                <p class="mt-3 break-words text-2xl font-bold tracking-tight text-indigo-700">Rp {{ number_format($totalActiveLoans, 0, ',', '.') }}</p>
                <p class="mt-2 text-sm text-slate-500">Total pinjaman yang sudah disetujui</p>
            </article>

            <article class="rounded-xl border p-5 shadow-sm {{ $overdueInstallmentsCount > 0 ? 'border-amber-200 bg-amber-50' : 'border-slate-200 bg-white' }}">
                <h3 class="text-sm font-medium {{ $overdueInstallmentsCount > 0 ? 'text-amber-800' : 'text-slate-600' }}">Angsuran terlambat</h3>
                <p class="mt-3 text-3xl font-bold tracking-tight {{ $overdueInstallmentsCount > 0 ? 'text-amber-700' : 'text-slate-900' }}">{{ number_format($overdueInstallmentsCount, 0, ',', '.') }}</p>
                <p class="mt-2 text-sm {{ $overdueInstallmentsCount > 0 ? 'text-amber-800' : 'text-slate-500' }}">
                    {{ $overdueInstallmentsCount > 0 ? 'Perlu ditindaklanjuti' : 'Tidak ada angsuran yang terlambat' }}
                </p>
            </article>
        </div>
    </section>

    <div class="mb-8 grid grid-cols-1 gap-5 xl:grid-cols-2">
        <section aria-labelledby="monthly-savings-heading" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-5">
                <h2 id="monthly-savings-heading" class="font-semibold text-slate-900">Tren simpanan bulanan</h2>
                <p class="mt-1 text-sm text-slate-500">Jumlah simpanan yang masuk selama enam bulan terakhir.</p>
            </div>
            <ul class="space-y-4">
                @foreach ($monthlySavings as $saving)
                    <li>
                        <div class="mb-1 flex items-center justify-between gap-3 text-sm">
                            <span class="font-medium text-slate-700">{{ $saving['label'] }}</span>
                            <span class="text-right font-semibold text-slate-900">Rp {{ number_format($saving['amount'], 0, ',', '.') }}</span>
                        </div>
                        <div aria-hidden="true" class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-emerald-500 transition-all" style="width: {{ $saving['percentage'] }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        <section aria-labelledby="loan-status-heading" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-5">
                <h2 id="loan-status-heading" class="font-semibold text-slate-900">Status pinjaman</h2>
                <p class="mt-1 text-sm text-slate-500">Perbandingan seluruh pengajuan berdasarkan statusnya.</p>
            </div>
            <ul class="space-y-4">
                @foreach ($loanStatusDistribution as $loanStatus)
                    <li>
                        <div class="mb-1 flex items-center justify-between gap-3 text-sm">
                            <span class="font-medium text-slate-700">{{ $loanStatus['label'] }}</span>
                            <span class="text-right text-slate-600">
                                <span class="font-semibold text-slate-900">{{ number_format($loanStatus['count'], 0, ',', '.') }}</span>
                                <span aria-hidden="true">·</span>
                                {{ $loanStatus['percentage'] }}%
                            </span>
                        </div>
                        <div aria-hidden="true" class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-indigo-500 transition-all" style="width: {{ $loanStatus['percentage'] }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <section aria-labelledby="pending-loans-heading" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 id="pending-loans-heading" class="font-semibold text-slate-900">Pengajuan pinjaman</h2>
                    <p class="mt-1 text-sm text-slate-500">Pengajuan yang menunggu keputusan pengurus.</p>
                </div>
                @if (Route::has('admin.loans.index'))
                    <a href="{{ route('admin.loans.index', ['status' => 'pending']) }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600">
                        Lihat pengajuan
                    </a>
                @endif
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($pendingLoans as $loan)
                    <article class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <h3 class="font-semibold text-slate-900">{{ $loan->member->user->name }}</h3>
                            <p class="mt-1 text-sm text-slate-600">
                                {{ $loan->loan_code }} <span aria-hidden="true">·</span>
                                Pinjaman {{ $loan->loan_type === 'productive' ? 'produktif' : 'darurat' }} <span aria-hidden="true">·</span>
                                {{ $loan->tenor_months }} bulan
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3 sm:justify-end">
                            <div class="font-semibold text-slate-900">Rp {{ number_format((float) $loan->principal_amount, 0, ',', '.') }}</div>
                            <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">
                                Menunggu keputusan
                            </span>
                        </div>
                    </article>
                @empty
                    <div class="px-5 py-8 text-center">
                        <p class="font-medium text-slate-800">Tidak ada pengajuan yang menunggu.</p>
                        <p class="mt-1 text-sm text-slate-500">Pengajuan baru akan muncul di bagian ini.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section aria-labelledby="recent-savings-heading" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 id="recent-savings-heading" class="font-semibold text-slate-900">Simpanan terbaru</h2>
                    <p class="mt-1 text-sm text-slate-500">Transaksi simpanan anggota yang terakhir dicatat.</p>
                </div>
                <a href="{{ route('admin.savings.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600">
                    Lihat transaksi
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentSavings as $saving)
                    <article class="flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                        <div class="min-w-0">
                            <h3 class="truncate font-semibold text-slate-900">{{ $saving->member->user->name }}</h3>
                            <p class="mt-1 text-sm text-slate-600">
                                Simpanan {{ ucfirst($saving->type) }} <span aria-hidden="true">·</span>
                                {{ $saving->transaction_date->format('d/m/Y') }}
                            </p>
                        </div>
                        <p class="shrink-0 font-semibold text-emerald-700">
                            + Rp {{ number_format((float) $saving->amount, 0, ',', '.') }}
                        </p>
                    </article>
                @empty
                    <div class="px-5 py-8 text-center">
                        <p class="font-medium text-slate-800">Belum ada transaksi simpanan.</p>
                        <p class="mt-1 text-sm text-slate-500">Transaksi yang dicatat akan muncul di bagian ini.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
