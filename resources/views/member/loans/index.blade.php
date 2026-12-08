@extends('layouts.app')

@section('title', 'Pinjaman Saya')
@section('header', 'Daftar Pinjaman & Pengajuan')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('member.loans.create') }}"
           class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
            + Ajukan Pinjaman Baru
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold">Kode</th>
                        <th class="px-5 py-3 text-left font-semibold">Produk</th>
                        <th class="px-5 py-3 text-right font-semibold">Pokok Pinjaman</th>
                        <th class="px-5 py-3 text-center font-semibold">Tenor</th>
                        <th class="px-5 py-3 text-left font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($loans as $loan)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5 font-mono font-semibold text-slate-800">{{ $loan->loan_code }}</td>
                            <td class="px-5 py-3.5">{{ $loan->loan_type === 'productive' ? 'Pinjaman Produktif' : 'Pinjaman Darurat' }}</td>
                            <td class="px-5 py-3.5 text-right font-semibold">Rp {{ number_format((float) $loan->principal_amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-center">{{ $loan->tenor_months }} bln</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $loan->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                    {{ $loan->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                    {{ $loan->status === 'rejected' ? 'bg-rose-100 text-rose-800' : '' }}
                                    {{ $loan->status === 'paid_off' ? 'bg-indigo-100 text-indigo-800' : '' }}">
                                    {{ match ($loan->status) {
                                        'approved' => 'Disetujui',
                                        'pending' => 'Menunggu',
                                        'rejected' => 'Ditolak',
                                        'paid_off' => 'Lunas',
                                        default => $loan->status,
                                    } }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('member.loans.show', $loan) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                    Detail &amp; Jadwal
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500">Anda belum memiliki riwayat pinjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($loans->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">{{ $loans->links() }}</div>
        @endif
    </div>
@endsection
