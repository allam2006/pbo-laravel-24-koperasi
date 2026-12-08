@extends('layouts.app')

@section('title', 'Simpanan Anggota')
@section('header', 'Manajemen Simpanan Anggota')

@section('content')
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <div class="text-xs text-slate-500">Total Simpanan Pokok</div>
            <div class="mt-1 text-lg font-bold text-slate-900">Rp {{ number_format($summary['pokok'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <div class="text-xs text-slate-500">Total Simpanan Wajib</div>
            <div class="mt-1 text-lg font-bold text-slate-900">Rp {{ number_format($summary['wajib'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
            <div class="text-xs text-slate-500">Total Simpanan Sukarela</div>
            <div class="mt-1 text-lg font-bold text-slate-900">Rp {{ number_format($summary['sukarela'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-emerald-50 rounded-xl border border-emerald-200 p-4 shadow-xs">
            <div class="text-xs text-emerald-700 font-medium">Total Rekap Terfilter</div>
            <div class="mt-1 text-lg font-bold text-emerald-900">Rp {{ number_format($summary['total'], 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <form method="GET" action="{{ route('admin.savings.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="member_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                    <option value="">Semua Anggota</option>
                    @foreach ($members as $m)
                        <option value="{{ $m->id }}" @selected($memberId === $m->id)>
                            {{ $m->member_code }} — {{ $m->user->name }}
                        </option>
                    @endforeach
                </select>
                <select name="type" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                    <option value="">Semua Jenis</option>
                    <option value="pokok" @selected($type === 'pokok')>Simpanan Pokok</option>
                    <option value="wajib" @selected($type === 'wajib')>Simpanan Wajib</option>
                    <option value="sukarela" @selected($type === 'sukarela')>Simpanan Sukarela</option>
                </select>
                <input type="date" name="start_date" value="{{ $startDate }}"
                       class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none" title="Dari tanggal">
                <input type="date" name="end_date" value="{{ $endDate }}"
                       class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none" title="Sampai tanggal">
                <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium">
                    Filter
                </button>
                @if ($memberId !== null || $type !== '' || $startDate !== '' || $endDate !== '')
                    <a href="{{ route('admin.savings.index') }}" class="px-3 py-2 text-sm text-slate-600 hover:text-slate-900">
                        Reset
                    </a>
                @endif
            </form>

            <a href="{{ route('admin.savings.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shrink-0">
                + Catat Simpanan
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold">Tanggal</th>
                        <th class="px-5 py-3 text-left font-semibold">Anggota</th>
                        <th class="px-5 py-3 text-left font-semibold">Jenis</th>
                        <th class="px-5 py-3 text-right font-semibold">Nominal</th>
                        <th class="px-5 py-3 text-left font-semibold">Catatan</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($savings as $saving)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5 text-slate-600">{{ $saving->transaction_date->format('d/m/Y') }}</td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-slate-900">{{ $saving->member->user->name }}</div>
                                <div class="text-xs text-slate-500 font-mono">{{ $saving->member->member_code }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                                    {{ ucfirst($saving->type) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right font-semibold text-emerald-700">
                                Rp {{ number_format((float) $saving->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-600 max-w-xs truncate">{{ $saving->notes ?: '-' }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.savings.edit', $saving) }}" class="text-amber-600 hover:text-amber-800 font-medium">Ubah</a>
                                <form method="POST" action="{{ route('admin.savings.destroy', $saving) }}" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi simpanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada transaksi simpanan yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($savings->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $savings->links() }}
            </div>
        @endif
    </div>
@endsection
