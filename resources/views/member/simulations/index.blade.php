@extends('layouts.app')

@section('title', 'Simulasi Bunga Pinjaman')
@section('header', 'Simulasi Perbandingan Bunga Pinjaman')

@section('content')
    <div class="mb-6">
        <p class="text-sm leading-6 text-slate-600">Masukkan jumlah dan lama pinjaman untuk membandingkan perkiraan cicilan dari dua jenis pinjaman.</p>
    </div>

    <section aria-labelledby="simulation-input-heading" class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-5">
            <h2 id="simulation-input-heading" class="font-semibold text-slate-900">Tentukan simulasi</h2>
            <p class="mt-1 text-sm text-slate-600">Ubah nilai berikut, lalu pilih Hitung simulasi untuk memperbarui hasil.</p>
        </div>

        <form method="GET" action="{{ route('member.simulations.index') }}" class="grid grid-cols-1 items-end gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <div>
                <label for="principal" class="mb-2 block text-sm font-medium text-slate-800">Nominal pinjaman</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm font-medium text-slate-500">Rp</span>
                    <input id="principal" name="principal" type="number" min="100000" step="100000" value="{{ (int) $principal }}" required
                           class="block w-full rounded-lg border border-slate-300 bg-white py-3 pl-10 pr-3 text-base text-slate-900 focus:border-emerald-600 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/15">
                </div>
                <p class="mt-1.5 text-xs text-slate-500">Minimal Rp 100.000.</p>
            </div>
            <div>
                <label for="tenor_months" class="mb-2 block text-sm font-medium text-slate-800">Lama pinjaman</label>
                <div class="relative">
                    <input id="tenor_months" name="tenor_months" type="number" min="1" max="36" value="{{ $tenorMonths }}" required
                           class="block w-full rounded-lg border border-slate-300 bg-white py-3 pl-3 pr-16 text-base text-slate-900 focus:border-emerald-600 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/15">
                    <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-sm text-slate-500">bulan</span>
                </div>
                <p class="mt-1.5 text-xs text-slate-500">Batas tenor bergantung pada jenis pinjaman.</p>
            </div>
            <button type="submit"
                    class="w-full rounded-lg bg-emerald-700 px-4 py-3 text-base font-semibold text-white transition hover:bg-emerald-800 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/25">
                Hitung simulasi
            </button>
        </form>
    </section>

    <section aria-labelledby="comparison-heading">
        <div class="mb-4">
            <h2 id="comparison-heading" class="font-semibold text-slate-900">Perbandingan jenis pinjaman</h2>
            <p class="mt-1 text-sm text-slate-600">Bandingkan total pengembalian, cicilan bulanan, dan jadwal angsuran.</p>
        </div>

        <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
            @foreach (['productive', 'emergency'] as $key)
                @php $item = $comparison[$key]; @endphp
                <article class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <header class="border-b border-slate-200 px-5 py-4 {{ $key === 'productive' ? 'bg-indigo-50' : 'bg-emerald-50' }}">
                        <p class="text-xs font-semibold uppercase tracking-wide {{ $key === 'productive' ? 'text-indigo-700' : 'text-emerald-700' }}">
                            {{ $key === 'productive' ? 'Pilihan 1 · Produktif' : 'Pilihan 2 · Darurat' }}
                        </p>
                        <h3 class="mt-1 font-bold text-slate-900">{{ $item['product_name'] }}</h3>
                        <p class="mt-2 text-sm leading-5 text-slate-600">
                            {{ $key === 'productive' ? 'Bunga efektif/menurun 1,0% per bulan · biaya admin 1,5% · tenor 3–36 bulan' : 'Bunga flat 0,5% per bulan · tanpa biaya admin · tenor 1–6 bulan' }}
                        </p>
                    </header>

                    @if ($item['available'])
                        <div class="space-y-3 border-b border-slate-200 p-5">
                            <dl class="space-y-3 text-sm">
                                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                                    <dt class="text-slate-600">Pokok pinjaman</dt>
                                    <dd class="font-semibold text-slate-900">Rp {{ number_format($item['principal'], 0, ',', '.') }}</dd>
                                </div>
                                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                                    <dt class="text-slate-600">Biaya administrasi</dt>
                                    <dd class="font-semibold text-slate-900">Rp {{ number_format($item['admin_fee'], 0, ',', '.') }}</dd>
                                </div>
                                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                                    <dt class="text-slate-600">Total bunga ({{ $item['tenor_months'] }} bulan)</dt>
                                    <dd class="font-semibold text-amber-700">Rp {{ number_format($item['total_interest'], 0, ',', '.') }}</dd>
                                </div>
                            </dl>
                            <div class="rounded-lg bg-slate-50 p-4">
                                <dl class="space-y-3 text-sm">
                                    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                                        <dt class="font-medium text-slate-700">Total pengembalian</dt>
                                        <dd class="text-lg font-bold text-slate-900">Rp {{ number_format($item['total_payable'], 0, ',', '.') }}</dd>
                                    </div>
                                    <div class="flex flex-col gap-1 border-t border-slate-200 pt-3 sm:flex-row sm:items-center sm:justify-between">
                                        <dt class="font-medium text-slate-700">Rata-rata cicilan per bulan</dt>
                                        <dd class="font-bold text-emerald-700">Rp {{ number_format($item['monthly_installment'], 0, ',', '.') }}</dd>
                                    </div>
                                </dl>
                            </div>
                        </div>

                        <div class="p-5">
                            <h4 class="mb-3 text-sm font-semibold text-slate-900">Jadwal angsuran bulanan</h4>
                            <div class="max-h-80 overflow-auto rounded-lg border border-slate-200">
                                <table class="min-w-[42rem] divide-y divide-slate-200 text-xs sm:text-sm">
                                    <caption class="sr-only">Jadwal angsuran {{ $item['product_name'] }}</caption>
                                    <thead class="sticky top-0 bg-slate-50 text-slate-600">
                                        <tr>
                                            <th scope="col" class="px-3 py-3 text-center font-semibold">Bulan</th>
                                            <th scope="col" class="px-3 py-3 text-right font-semibold">Pokok</th>
                                            <th scope="col" class="px-3 py-3 text-right font-semibold">Bunga</th>
                                            <th scope="col" class="px-3 py-3 text-right font-semibold">Total cicilan</th>
                                            <th scope="col" class="px-3 py-3 text-right font-semibold">Sisa pokok</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 bg-white">
                                        @foreach ($item['schedule'] as $row)
                                            <tr>
                                                <td class="px-3 py-3 text-center font-medium text-slate-900">{{ $row['installment_number'] }}</td>
                                                <td class="px-3 py-3 text-right text-slate-700">Rp {{ number_format($row['principal_portion'], 0, ',', '.') }}</td>
                                                <td class="px-3 py-3 text-right text-amber-700">Rp {{ number_format($row['interest_portion'], 0, ',', '.') }}</td>
                                                <td class="px-3 py-3 text-right font-semibold text-slate-900">Rp {{ number_format($row['total_amount'], 0, ',', '.') }}</td>
                                                <td class="px-3 py-3 text-right text-slate-600">Rp {{ number_format($row['remaining_principal'], 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="m-5 rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm">
                            <h4 class="font-semibold text-rose-900">Pilihan ini tidak tersedia</h4>
                            <p class="mt-1 text-rose-800">{{ $item['error'] }}</p>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </section>

    <p class="mt-5 text-xs leading-5 text-slate-500">Hasil simulasi adalah perkiraan. Ketentuan akhir mengikuti hasil pemeriksaan dan persetujuan koperasi.</p>
@endsection
