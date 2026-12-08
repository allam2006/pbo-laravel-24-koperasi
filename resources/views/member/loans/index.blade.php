@extends('layouts.app')

@section('title', 'Pinjaman Saya')
@section('header', 'Daftar Pinjaman & Pengajuan')

@section('content')
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="max-w-2xl text-sm leading-6 text-slate-600">Pantau status pengajuan, jumlah pinjaman, dan jadwal dari setiap pinjaman Anda.</p>
        <a href="{{ route('member.loans.create') }}"
           class="inline-flex justify-center rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/25">
            Ajukan pinjaman baru
        </a>
    </div>

    <section aria-label="Daftar pinjaman" class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        @forelse ($loans as $loan)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Kode pinjaman</p>
                        <h2 class="mt-1 font-mono text-base font-semibold text-slate-900">{{ $loan->loan_code }}</h2>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                        {{ $loan->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : '' }}
                        {{ $loan->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                        {{ $loan->status === 'rejected' ? 'bg-rose-100 text-rose-800' : '' }}
                        {{ $loan->status === 'paid_off' ? 'bg-indigo-100 text-indigo-800' : '' }}">
                        {{ match ($loan->status) {
                            'approved' => 'Disetujui',
                            'pending' => 'Menunggu persetujuan',
                            'rejected' => 'Ditolak',
                            'paid_off' => 'Lunas',
                            default => $loan->status,
                        } }}
                    </span>
                </div>

                <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm text-slate-600">Jenis pinjaman</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $loan->loan_type === 'productive' ? 'Pinjaman produktif' : 'Pinjaman darurat' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-slate-600">Lama pinjaman</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $loan->tenor_months }} bulan</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-sm text-slate-600">Pokok pinjaman</dt>
                        <dd class="mt-1 text-lg font-bold text-slate-900">Rp {{ number_format((float) $loan->principal_amount, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <div class="mt-5 border-t border-slate-100 pt-4">
                    <a href="{{ route('member.loans.show', $loan) }}" class="inline-flex rounded-lg px-3 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600">
                        Lihat detail dan jadwal angsuran
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-slate-300 bg-white px-5 py-10 text-center">
                <h2 class="font-semibold text-slate-900">Belum ada pinjaman</h2>
                <p class="mt-1 text-sm text-slate-600">Pengajuan atau riwayat pinjaman Anda akan tampil di sini.</p>
                <a href="{{ route('member.loans.create') }}" class="mt-4 inline-flex rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/25">
                    Ajukan pinjaman
                </a>
            </div>
        @endforelse
    </section>

    @if ($loans->hasPages())
        <div class="mt-5 rounded-xl border border-slate-200 bg-white px-5 py-4">{{ $loans->links() }}</div>
    @endif
@endsection
