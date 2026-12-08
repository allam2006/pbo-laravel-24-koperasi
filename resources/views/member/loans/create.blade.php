@extends('layouts.app')

@section('title', 'Ajukan Pinjaman')
@section('header', 'Formulir Pengajuan Pinjaman Online')

@section('content')
    <div class="max-w-2xl space-y-6">
        <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4 text-sm text-indigo-900 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <div class="text-xs text-indigo-700">Total Simpanan Anda: <strong>Rp {{ number_format($totalSavings, 0, ',', '.') }}</strong></div>
                <div class="font-bold text-base">Plafon Pinjaman Maksimal: Rp {{ number_format($maxLoanLimit, 0, ',', '.') }}</div>
            </div>
            <a href="{{ route('member.simulations.index') }}" class="text-xs font-semibold text-indigo-700 underline">
                Cek Simulasi Bunga &rarr;
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
            <form method="POST" action="{{ route('member.loans.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="loan_type" class="block text-sm font-medium text-slate-700 mb-1">Produk Pinjaman</label>
                    <select id="loan_type" name="loan_type" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                        <option value="productive" @selected(old('loan_type', 'productive') === 'productive')>
                            Pinjaman Produktif / Usaha (Bunga Efektif 1,0%/bln, Admin 1,5%, Tenor 3–36 bln)
                        </option>
                        <option value="emergency" @selected(old('loan_type') === 'emergency')>
                            Pinjaman Darurat (Bunga Flat 0,5%/bln, Bebas Admin 0%, Tenor 1–6 bln)
                        </option>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="principal_amount" class="block text-sm font-medium text-slate-700 mb-1">Nominal Pinjaman (Rp)</label>
                        <input id="principal_amount" name="principal_amount" type="number" min="100000" step="50000"
                               value="{{ old('principal_amount') }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="tenor_months" class="block text-sm font-medium text-slate-700 mb-1">Tenor (Bulan)</label>
                        <input id="tenor_months" name="tenor_months" type="number" min="1" max="36"
                               value="{{ old('tenor_months', 6) }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="purpose" class="block text-sm font-medium text-slate-700 mb-1">Tujuan Penggunaan Pinjaman</label>
                    <textarea id="purpose" name="purpose" rows="3" required placeholder="Jelaskan keperluan pengajuan pinjaman..."
                              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">{{ old('purpose') }}</textarea>
                </div>

                <div class="pt-3 flex items-center gap-3">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                        Kirim Pengajuan
                    </button>
                    <a href="{{ route('member.loans.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
