@extends('layouts.app')

@section('title', 'Profil Saya')
@section('header', 'Pengaturan Profil')

@section('content')
    <div class="mx-auto w-full max-w-3xl">
        <section aria-labelledby="profile-form-heading" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <header class="border-b border-slate-200 bg-slate-50 px-4 py-5 sm:px-6">
                <p class="text-sm text-slate-600">Perbarui informasi kontak akun anggota Anda.</p>
                <h2 id="profile-form-heading" class="mt-1 text-lg font-semibold text-slate-900">Informasi pribadi</h2>
            </header>

            <form method="POST" action="{{ route('member.profile.update') }}" class="space-y-5 p-4 sm:p-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" autocomplete="name" required
                               class="min-h-12 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 sm:text-sm">
                        @error('name')
                            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Alamat email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" inputmode="email" required
                               class="min-h-12 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 sm:text-sm">
                        @error('email')
                            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="mb-1.5 block text-sm font-medium text-slate-700">Nomor telepon</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone', $member->phone) }}" autocomplete="tel" inputmode="tel" required
                               class="min-h-12 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 sm:text-sm">
                        @error('phone')
                            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="member_code" class="mb-1.5 block text-sm font-medium text-slate-700">Kode anggota</label>
                        <input id="member_code" type="text" value="{{ $member->member_code }}" readonly
                               class="min-h-12 w-full rounded-lg border border-slate-200 bg-slate-100 px-3 py-2.5 text-base text-slate-600 sm:text-sm">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="address" class="mb-1.5 block text-sm font-medium text-slate-700">Alamat</label>
                        <textarea id="address" name="address" rows="4" autocomplete="street-address" required
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20 sm:text-sm">{{ old('address', $member->address) }}</textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('member.dashboard') }}"
                       class="inline-flex min-h-12 items-center justify-center rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-slate-500">
                        Kembali
                    </a>
                    <button type="submit"
                            class="inline-flex min-h-12 items-center justify-center rounded-lg bg-emerald-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/25">
                        Simpan perubahan
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
