@extends('layouts.guest')

@section('title', 'Masuk — Koperasi Simpan Pinjam')

@section('content')
    <div class="mb-6">
        <h2 id="login-heading" class="text-xl font-semibold text-slate-900">Masuk ke akun Anda</h2>
        <p class="mt-1 text-sm leading-6 text-slate-600">Masukkan email dan kata sandi yang terdaftar untuk melanjutkan.</p>
    </div>

    <form method="POST" action="{{ route('login.attempt') }}" aria-labelledby="login-heading" class="space-y-5">
        @csrf

        <div class="space-y-2">
            <label for="email" class="block text-sm font-medium text-slate-800">Alamat email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" autocapitalize="none" spellcheck="false" required
                   placeholder="nama@contoh.com"
                   class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-3 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/15">
        </div>

        <div class="space-y-2">
            <label for="password" class="block text-sm font-medium text-slate-800">Kata sandi</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required
                   class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-3 text-base text-slate-900 focus:border-emerald-600 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/15">
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
            <label class="inline-flex items-center gap-2 text-slate-700">
                <input type="checkbox" name="remember" class="size-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                Ingat saya
            </label>
            <p class="text-slate-600">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-emerald-700 underline decoration-emerald-300 underline-offset-2 hover:text-emerald-800">
                    Daftar anggota
                </a>
            </p>
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-emerald-700 py-3 text-base font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-emerald-600/25">
            Masuk
        </button>
    </form>

    <aside aria-labelledby="demo-accounts-heading" class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4">
        <h3 id="demo-accounts-heading" class="text-sm font-semibold text-slate-900">Ingin mencoba aplikasi?</h3>
        <p class="mt-1 text-sm leading-5 text-slate-600">
            Gunakan salah satu akun demo berikut. Kata sandi untuk semuanya:
            <code class="whitespace-nowrap rounded bg-white px-1.5 py-0.5 font-semibold text-slate-800 ring-1 ring-slate-200">password</code>
        </p>
        <dl class="mt-4 space-y-3 text-sm">
            <div class="flex flex-col gap-1 border-t border-slate-200 pt-3 sm:flex-row sm:items-center sm:justify-between sm:gap-3 sm:border-0 sm:pt-0">
                <dt class="font-medium text-slate-700">Pengurus</dt>
                <dd><code class="break-all text-slate-600">admin@koperasi.test</code></dd>
            </div>
            <div class="flex flex-col gap-1 border-t border-slate-200 pt-3 sm:flex-row sm:items-center sm:justify-between sm:gap-3">
                <dt class="font-medium text-slate-700">Anggota</dt>
                <dd><code class="break-all text-slate-600">budi@koperasi.test</code></dd>
            </div>
        </dl>
    </aside>
@endsection
