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
    <div class="flex min-h-screen flex-col">
        <!-- Sidebar -->
        <aside class="no-print relative flex w-full shrink-0 flex-col bg-slate-900 text-slate-100">
            <div class="flex items-center justify-between gap-3 border-b border-slate-800 p-4 sm:p-5">
                <div class="flex items-center gap-3">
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
                <button id="navigation-toggle"
                        type="button"
                        class="inline-flex size-10 items-center justify-center rounded-lg text-slate-200 transition hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-400"
                        aria-controls="navigation-panel"
                        aria-expanded="false"
                        aria-label="Buka menu navigasi">
                    <svg id="menu-open-icon" aria-hidden="true" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="menu-close-icon" aria-hidden="true" class="hidden size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <button id="navigation-backdrop"
                    type="button"
                    class="fixed inset-0 z-40 hidden bg-slate-950/60"
                    aria-label="Tutup menu navigasi"></button>

            <div id="navigation-panel" class="fixed inset-y-0 right-0 z-50 hidden w-[min(20rem,85vw)] flex flex-col overflow-y-auto border-l border-slate-700 bg-slate-900 text-slate-100 shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-800 px-4 py-4">
                    <span class="text-sm font-semibold">Menu navigasi</span>
                    <button id="navigation-close"
                            type="button"
                            class="inline-flex size-10 items-center justify-center rounded-lg text-slate-200 transition hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-400"
                            aria-label="Tutup menu navigasi">
                        <svg aria-hidden="true" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <nav aria-label="Navigasi utama" class="flex flex-col gap-1 p-3 text-sm sm:p-4">
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Dashboard Admin
                        </a>
                        <a href="{{ route('admin.members.index') }}"
                           class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('admin.members.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Data Anggota
                        </a>
                        <a href="{{ route('admin.savings.index') }}"
                           class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('admin.savings.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Simpanan Anggota
                        </a>
                        @if (Route::has('admin.loans.index'))
                            <a href="{{ route('admin.loans.index') }}"
                               class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('admin.loans.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Manajemen Pinjaman
                            </a>
                        @endif
                        @if (Route::has('admin.reports.index'))
                            <a href="{{ route('admin.reports.index') }}"
                               class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('admin.reports.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Laporan &amp; Cetak
                            </a>
                        @endif
                    @else
                        <a href="{{ route('member.dashboard') }}"
                           class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('member.dashboard') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Dashboard Anggota
                        </a>
                        @if (Route::has('member.simulations.index'))
                            <a href="{{ route('member.simulations.index') }}"
                               class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('member.simulations.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Simulasi Bunga
                            </a>
                        @endif
                        @if (Route::has('member.loans.index'))
                            <a href="{{ route('member.loans.index') }}"
                               class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('member.loans.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Pinjaman &amp; Angsuran
                            </a>
                        @endif
                        @if (Route::has('member.savings.index'))
                            <a href="{{ route('member.savings.index') }}"
                               class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('member.savings.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Riwayat Simpanan
                            </a>
                        @endif
                        @if (Route::has('member.profile.edit'))
                            <a href="{{ route('member.profile.edit') }}"
                               class="block rounded-lg px-3 py-2 transition {{ request()->routeIs('member.profile.*') ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                Profil Saya
                            </a>
                        @endif
                    @endif
                </nav>

                <div class="mt-auto flex flex-col items-stretch gap-3 border-t border-slate-800 p-3 text-xs sm:p-4">
                    <div class="min-w-0 flex-1">
                        <div class="truncate font-medium text-slate-300">{{ auth()->user()->name }}</div>
                        <div class="truncate text-slate-400">{{ auth()->user()->email }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit"
                                class="rounded-lg bg-slate-800 px-3 py-2 text-left font-medium text-slate-200 transition hover:bg-rose-600 hover:text-white">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex min-w-0 flex-1 flex-col print-full">
            <header class="no-print flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-3 sm:px-6 sm:py-4">
                <h1 class="text-base font-semibold text-slate-900 sm:text-lg">@yield('header', 'Dashboard')</h1>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ auth()->user()->isAdmin() ? 'bg-indigo-100 text-indigo-800' : 'bg-emerald-100 text-emerald-800' }}">
                    {{ auth()->user()->isAdmin() ? 'Pengurus / Admin' : 'Anggota Aktif' }}
                </span>
            </header>

            <main class="mx-auto w-full max-w-7xl flex-1 p-4 sm:p-6">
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
    <script>
        const navigationToggle = document.getElementById('navigation-toggle');
        const navigationPanel = document.getElementById('navigation-panel');
        const navigationBackdrop = document.getElementById('navigation-backdrop');
        const navigationClose = document.getElementById('navigation-close');
        const menuOpenIcon = document.getElementById('menu-open-icon');
        const menuCloseIcon = document.getElementById('menu-close-icon');

        const setNavigationExpanded = (isExpanded) => {
            navigationToggle.setAttribute('aria-expanded', String(isExpanded));
            navigationToggle.setAttribute('aria-label', isExpanded ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            navigationPanel.classList.toggle('hidden', !isExpanded);
            navigationBackdrop.classList.toggle('hidden', !isExpanded);
            menuOpenIcon.classList.toggle('hidden', isExpanded);
            menuCloseIcon.classList.toggle('hidden', !isExpanded);
        };

        navigationToggle.addEventListener('click', () => {
            const isExpanded = navigationToggle.getAttribute('aria-expanded') === 'true';

            setNavigationExpanded(!isExpanded);

            if (!isExpanded) {
                navigationClose.focus();
            }
        });

        navigationClose.addEventListener('click', () => {
            setNavigationExpanded(false);
            navigationToggle.focus();
        });

        navigationBackdrop.addEventListener('click', () => {
            setNavigationExpanded(false);
            navigationToggle.focus();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && navigationToggle.getAttribute('aria-expanded') === 'true') {
                setNavigationExpanded(false);
                navigationToggle.focus();
            }
        });
    </script>
</body>
</html>
