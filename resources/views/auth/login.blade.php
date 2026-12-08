@extends('layouts.guest')

@section('title', 'Masuk — Koperasi Simpan Pinjam')

@section('content')
    <h2 class="text-lg font-semibold text-slate-900 mb-1">Masuk ke Akun Anda</h2>
    <p class="text-xs text-slate-500 mb-5">Gunakan email dan kata sandi yang terdaftar.</p>

    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi</label>
            <input id="password" name="password" type="password" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
        </div>

        <div class="flex items-center justify-between text-xs">
            <label class="inline-flex items-center gap-2 text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                Ingat saya
            </label>
            <a href="{{ route('register') }}" class="font-medium text-emerald-600 hover:text-emerald-700">
                Daftar Anggota Baru
            </a>
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 text-sm transition">
            Masuk
        </button>
    </form>

    <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-1">
        <div class="font-semibold text-slate-600">Akun Demo (kata sandi: <code class="bg-slate-100 px-1 rounded">password</code>):</div>
        <div>Admin: <code class="bg-slate-100 px-1 rounded">admin@koperasi.test</code></div>
        <div>Anggota: <code class="bg-slate-100 px-1 rounded">budi@koperasi.test</code> / <code class="bg-slate-100 px-1 rounded">siti@koperasi.test</code></div>
    </div>
@endsection
