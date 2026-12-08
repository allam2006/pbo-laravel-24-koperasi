<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Koperasi Simpan Pinjam</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        @media print {
            .no-print { display: none !important; }
            .print-full { width: 100% !important; margin: 0 !important; padding: 0 !important; }
            body { background: #ffffff !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Sidebar -->
        <aside class="no-print w-full md:w-64 bg-slate-900 text-slate-100 shrink-0 flex flex-col">
            <div class="p-5 border-b border-slate-800 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-emerald-500 text-white font-bold flex items-center justify-center">
                    K
                </div>
                <div>
                    <div class="font-semibold text-sm leading-tight">Koperasi Simpan Pinjam</div>
                    <div class="text-xs text-slate-400">
                        {{ auth()->user()->isAdmin() ? 'Panel Pengurus' : 'Portal Anggota' }}
                    </div>
                </div>
            </div>

            <nav class="flex-1 p-4 space-y-1 text-sm">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Dashboard Admin
                    </a>
                    <a href="{{ route('admin.members.index') }}"
                       class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.members.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Data Anggota
                    </a>
                    <a href="{{ route('admin.savings.index') }}"
                       class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.savings.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Simpanan Anggota
                    </a>
                    @if (Route::has('admin.loans.index'))
                        <a href="{{ route('admin.loans.index') }}"
                           class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.loans.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Manajemen Pinjaman
                        </a>
                    @endif
                    @if (Route::has('admin.reports.index'))
                        <a href="{{ route('admin.reports.index') }}"
                           class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.reports.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Laporan &amp; Cetak
                        </a>
                    @endif
                @else
                    <a href="{{ route('member.dashboard') }}"
                       class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('member.dashboard') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Dashboard Anggota
                    </a>
                    @if (Route::has('member.simulations.index'))
                        <a href="{{ route('member.simulations.index') }}"
                           class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('member.simulations.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Simulasi Bunga
                        </a>
                    @endif
                    @if (Route::has('member.loans.index'))
                        <a href="{{ route('member.loans.index') }}"
                           class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('member.loans.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Pinjaman &amp; Angsuran
                        </a>
                    @endif
                    @if (Route::has('member.savings.index'))
                        <a href="{{ route('member.savings.index') }}"
                           class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('member.savings.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Riwayat Simpanan
                        </a>
                    @endif
                @endif
            </nav>

            <div class="p-4 border-t border-slate-800 text-xs">
                <div class="text-slate-300 font-medium truncate">{{ auth()->user()->name }}</div>
                <div class="text-slate-400 truncate mb-3">{{ auth()->user()->email }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full py-2 px-3 rounded-lg bg-slate-800 hover:bg-rose-600 text-slate-200 hover:text-white transition text-left font-medium">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 print-full">
            <header class="no-print bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
                <h1 class="text-lg font-semibold text-slate-900">@yield('header', 'Dashboard')</h1>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ auth()->user()->isAdmin() ? 'bg-indigo-100 text-indigo-800' : 'bg-emerald-100 text-emerald-800' }}">
                    {{ auth()->user()->isAdmin() ? 'Pengurus / Admin' : 'Anggota Aktif' }}
                </span>
            </header>

            <main class="flex-1 p-6 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div class="no-print mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="no-print mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="no-print mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                        <div class="font-semibold mb-1">Terjadi kesalahan input:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
