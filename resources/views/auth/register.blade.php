@extends('layouts.guest')

@section('title', 'Daftar Anggota — Koperasi Simpan Pinjam')

@section('content')
    <h2 class="text-lg font-semibold text-slate-900 mb-1">Pendaftaran Anggota Baru</h2>
    <p class="text-xs text-slate-500 mb-5">Lengkapi data diri Anda untuk menjadi anggota koperasi.</p>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="nik" class="block text-sm font-medium text-slate-700 mb-1">NIK (16 Digit)</label>
                <input id="nik" name="nik" type="text" maxlength="16" value="{{ old('nik') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">No. Telepon</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            </div>
        </div>

        <div>
            <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap</label>
            <textarea id="address" name="address" rows="2" required
                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">{{ old('address') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            </div>
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 text-sm transition">
            Daftar Sekarang
        </button>

        <div class="text-center text-xs text-slate-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-emerald-600 hover:text-emerald-700">Masuk di sini</a>
        </div>
    </form>
@endsection
