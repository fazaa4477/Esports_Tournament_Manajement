<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Captain Dashboard — MyTournament')</title>
    <x-head-assets />
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#111827] font-sans">
    <div class="min-h-screen flex">
        <!-- Mobile Sidebar Backdrop -->
        <div id="captain-backdrop" class="fixed inset-0 z-30 bg-[#0A192F]/60 hidden lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="captain-sidebar"
               class="fixed inset-y-0 left-0 z-40 w-64 bg-[#0A192F] text-white flex flex-col transform -translate-x-full lg:translate-x-0 lg:static lg:inset-auto mt-transition">
            <div class="h-16 px-5 flex items-center justify-between border-b border-white/10">
                <a href="{{ route('captain.dashboard') }}" class="focus:outline-none">
                    <x-brand-logo variant="light" />
                </a>
                <button type="button" id="captain-close" class="lg:hidden text-slate-300 hover:text-white p-1" aria-label="Tutup sidebar">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="px-5 py-4 border-b border-white/10">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Area Pengguna</p>
                <p class="mt-0.5 text-sm font-bold text-[#60A5FA]">Captain Panel</p>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1" aria-label="Navigasi Captain">
                <a href="{{ route('captain.dashboard') }}"
                   class="mt-transition flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('captain.dashboard') ? 'bg-[#1769AA] text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
                    Dashboard
                </a>

                <div class="pt-3 pb-1 px-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Segera Hadir</p>
                </div>

                <span class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-500 cursor-not-allowed">
                    <i data-lucide="trophy" class="w-4 h-4 shrink-0"></i>
                    Katalog Turnamen
                </span>
                <span class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-500 cursor-not-allowed">
                    <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                    Tim & Pendaftaran
                </span>
                <span class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-500 cursor-not-allowed">
                    <i data-lucide="receipt" class="w-4 h-4 shrink-0"></i>
                    Status Pembayaran
                </span>
            </nav>

            <div class="p-4 border-t border-white/10 space-y-3">
                <a href="{{ route('home') }}"
                   class="mt-transition flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                    <i data-lucide="globe" class="w-4 h-4"></i>
                    Lihat Halaman Publik
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="mt-transition w-full flex items-center justify-center gap-2 rounded-lg bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-400">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button type="button" id="captain-open"
                            class="lg:hidden rounded-lg p-2 text-slate-600 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-[#1769AA]"
                            aria-label="Buka sidebar">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-[#0A192F] truncate">
                        @yield('page_title', 'Dashboard Captain')
                    </h1>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-[#111827] leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">Captain</p>
                    </div>
                    <div class="h-9 w-9 rounded-lg bg-[#1769AA] text-white flex items-center justify-center font-bold text-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if (session('success'))
                    <div class="mb-6 flex items-center gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 text-emerald-600"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('captain-sidebar');
            const backdrop = document.getElementById('captain-backdrop');
            const openBtn = document.getElementById('captain-open');
            const closeBtn = document.getElementById('captain-close');

            function toggleSidebar(open) {
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
            }

            openBtn?.addEventListener('click', () => toggleSidebar(true));
            closeBtn?.addEventListener('click', () => toggleSidebar(false));
            backdrop?.addEventListener('click', () => toggleSidebar(false));
        })();
    </script>
    @stack('scripts')
</body>
</html>
