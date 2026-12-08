@extends('layouts.app')

@section('title', 'Data Anggota')
@section('header', 'Manajemen Data Anggota')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <form method="GET" action="{{ route('admin.members.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, kode, atau NIK..."
                       class="rounded-lg border border-slate-300 px-3 py-2 text-sm w-64 focus:border-emerald-500 focus:outline-none">
                <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="active" @selected($status === 'active')>Aktif</option>
                    <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium">
                    Filter
                </button>
                @if ($search !== '' || $status !== '')
                    <a href="{{ route('admin.members.index') }}" class="px-3 py-2 text-sm text-slate-600 hover:text-slate-900">
                        Reset
                    </a>
                @endif
            </form>

            <a href="{{ route('admin.members.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                + Tambah Anggota
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold">Kode</th>
                        <th class="px-5 py-3 text-left font-semibold">Nama &amp; Email</th>
                        <th class="px-5 py-3 text-left font-semibold">NIK</th>
                        <th class="px-5 py-3 text-left font-semibold">Telepon</th>
                        <th class="px-5 py-3 text-left font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($members as $member)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5 font-mono font-semibold text-slate-800">{{ $member->member_code }}</td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-slate-900">{{ $member->user->name }}</div>
                                <div class="text-xs text-slate-500">{{ $member->user->email }}</div>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-600">{{ $member->nik }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $member->phone }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $member->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $member->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.members.show', $member) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Detail</a>
                                <a href="{{ route('admin.members.edit', $member) }}" class="text-amber-600 hover:text-amber-800 font-medium">Ubah</a>
                                <form method="POST" action="{{ route('admin.members.destroy', $member) }}" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus/menonaktifkan anggota ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500">Data anggota tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($members->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $members->links() }}
            </div>
        @endif
    </div>
@endsection
