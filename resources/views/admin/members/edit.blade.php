@extends('layouts.app')

@section('title', 'Ubah Data Anggota')
@section('header', 'Ubah Data Anggota')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <div class="mb-4 text-xs text-slate-500">Kode Anggota: <span class="font-mono font-semibold text-slate-800">{{ $member->member_code }}</span></div>

        <form method="POST" action="{{ route('admin.members.update', $member) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $member->user->name) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $member->user->email) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nik" class="block text-sm font-medium text-slate-700 mb-1">NIK (16 Digit)</label>
                    <input id="nik" name="nik" type="text" maxlength="16" value="{{ old('nik', $member->nik) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">No. Telepon</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $member->phone) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                <textarea id="address" name="address" rows="2" required
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">{{ old('address', $member->address) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="join_date" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Bergabung</label>
                    <input id="join_date" name="join_date" type="date" value="{{ old('join_date', $member->join_date->toDateString()) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                    <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                        <option value="active" @selected(old('status', $member->status) === 'active')>Aktif</option>
                        <option value="inactive" @selected(old('status', $member->status) === 'inactive')>Nonaktif</option>
                    </select>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi Baru (Opsional)</label>
                    <input id="password" name="password" type="password" placeholder="Kosongkan jika tetap"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                    Perbarui Data
                </button>
                <a href="{{ route('admin.members.show', $member) }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
