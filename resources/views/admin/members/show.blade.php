@extends('layouts.app')

@section('title', 'Detail Anggota')
@section('header', 'Detail Anggota — ' . $member->user->name)

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('admin.members.index') }}" class="text-sm text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Daftar Anggota
        </a>
        <a href="{{ route('admin.members.edit', $member) }}" class="px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold">
            Ubah Data
        </a>
    </div>

    <!-- Profile & Savings Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-2 text-sm">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <span class="font-semibold text-slate-900">Profil Anggota</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $member->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                    {{ $member->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            <div class="flex justify-between"><span class="text-slate-500">Kode</span><span class="font-mono font-semibold">{{ $member->member_code }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Email</span><span>{{ $member->user->email }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">NIK</span><span class="font-mono">{{ $member->nik }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Telepon</span><span>{{ $member->phone }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Bergabung</span><span>{{ $member->join_date->format('d M Y') }}</span></div>
            <div class="pt-1 text-xs text-slate-600">{{ $member->address }}</div>
        </div>

        <div class="lg:col-span-2 grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                <div class="text-xs text-slate-500">Simpanan Pokok</div>
                <div class="mt-1 text-lg font-bold text-slate-900">Rp {{ number_format($savingsBreakdown['pokok'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                <div class="text-xs text-slate-500">Simpanan Wajib</div>
                <div class="mt-1 text-lg font-bold text-slate-900">Rp {{ number_format($savingsBreakdown['wajib'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
                <div class="text-xs text-slate-500">Simpanan Sukarela</div>
                <div class="mt-1 text-lg font-bold text-slate-900">Rp {{ number_format($savingsBreakdown['sukarela'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-emerald-50 rounded-xl border border-emerald-200 p-4 shadow-xs">
                <div class="text-xs text-emerald-700 font-medium">Total Simpanan</div>
                <div class="mt-1 text-lg font-bold text-emerald-900">Rp {{ number_format($savingsBreakdown['total'], 0, ',', '.') }}</div>
                <div class="mt-1 text-[11px] text-emerald-700">Plafon: Rp {{ number_format($maxLoanLimit, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Savings History -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 font-semibold text-sm text-slate-900">Riwayat Simpanan</div>
            <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                @forelse ($member->savings as $saving)
                    <div class="px-5 py-3 flex justify-between text-sm">
                        <div>
                            <div class="font-medium text-slate-800">Simpanan {{ ucfirst($saving->type) }}</div>
                            <div class="text-xs text-slate-500">{{ $saving->transaction_date->format('d/m/Y') }}</div>
                        </div>
                        <div class="font-semibold text-emerald-700">Rp {{ number_format((float) $saving->amount, 0, ',', '.') }}</div>
                    </div>
                @empty
                    <div class="px-5 py-6 text-center text-sm text-slate-500">Belum ada riwayat simpanan.</div>
                @endforelse
            </div>
        </div>

        <!-- Loan History -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 font-semibold text-sm text-slate-900">Riwayat Pinjaman</div>
            <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                @forelse ($member->loans as $loan)
                    <div class="px-5 py-3 flex justify-between items-center text-sm">
                        <div>
                            <div class="font-medium text-slate-900">{{ $loan->loan_code }} ({{ $loan->loan_type === 'productive' ? 'Produktif' : 'Darurat' }})</div>
                            <div class="text-xs text-slate-500">{{ $loan->tenor_months }} bulan • {{ $loan->created_at->format('d/m/Y') }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-semibold text-slate-900">Rp {{ number_format((float) $loan->principal_amount, 0, ',', '.') }}</div>
                            <span class="text-xs font-medium text-slate-600">{{ strtoupper($loan->status) }}</span>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-6 text-center text-sm text-slate-500">Belum ada riwayat pinjaman.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
