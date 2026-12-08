@extends('layouts.app')

@section('title', 'Catat Simpanan')
@section('header', 'Catat Transaksi Simpanan')

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <form method="POST" action="{{ route('admin.savings.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="member_id" class="block text-sm font-medium text-slate-700 mb-1">Anggota</label>
                <select id="member_id" name="member_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                    <option value="">-- Pilih Anggota --</option>
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}" @selected((int) old('member_id') === $member->id)>
                            {{ $member->member_code }} — {{ $member->user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="type" class="block text-sm font-medium text-slate-700 mb-1">Jenis Simpanan</label>
                    <select id="type" name="type" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                        <option value="pokok" @selected(old('type') === 'pokok')>Simpanan Pokok (Min. Rp 100.000)</option>
                        <option value="wajib" @selected(old('type', 'wajib') === 'wajib')>Simpanan Wajib</option>
                        <option value="sukarela" @selected(old('type') === 'sukarela')>Simpanan Sukarela</option>
                    </select>
                </div>

                <div>
                    <label for="transaction_date" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Transaksi</label>
                    <input id="transaction_date" name="transaction_date" type="date" value="{{ old('transaction_date', now()->toDateString()) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="amount" class="block text-sm font-medium text-slate-700 mb-1">Nominal (Rp)</label>
                <input id="amount" name="amount" type="number" min="1000" step="1000" value="{{ old('amount') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-slate-700 mb-1">Catatan (Opsional)</label>
                <textarea id="notes" name="notes" rows="2"
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">{{ old('notes') }}</textarea>
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                    Simpan Transaksi
                </button>
                <a href="{{ route('admin.savings.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
