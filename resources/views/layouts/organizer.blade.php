<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Organizer Panel — MyTournament')</title>
    <x-head-assets />
</head>
<body class="min-h-screen bg-[#F1F5F9] text-[#111827] font-sans selection:bg-[#1769AA] selection:text-white">
    <div class="min-h-screen flex">
        <!-- Mobile Sidebar Backdrop -->
        <div id="organizer-backdrop" class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm hidden lg:hidden"></div>

        <!-- Esports Gaming Organizer Sidebar (Deep Navy Identity) -->
        <aside id="organizer-sidebar"
               class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0A192F] text-white flex flex-col transform -translate-x-full lg:translate-x-0 lg:static lg:inset-auto mt-transition">
            <!-- Brand & Mobile Close -->
            <div class="h-18 px-5 flex items-center justify-between border-b border-white/10">
                <a href="{{ route('organizer.dashboard') }}" class="focus:outline-none">
                    <x-brand-logo variant="dark" :showTagline="true" size="sm" />
                </a>
                <button type="button" id="organizer-close" class="lg:hidden text-slate-400 hover:text-white p-1" aria-label="Tutup menu">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Role Badge Banner -->
            <div class="px-5 py-3.5 bg-white/5 border-b border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span class="text-[10px] font-black uppercase tracking-wider text-[#38BDF8]">Organizer Panel</span>
                </div>
                <span class="text-[9px] font-mono text-slate-300 px-1.5 py-0.5 rounded bg-white/10">PANITIA</span>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto" aria-label="Navigasi Organizer">
                <!-- 1. Dashboard -->
                <a href="{{ route('organizer.dashboard') }}"
                   class="mt-transition flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-bold uppercase tracking-wider {{ request()->routeIs('organizer.dashboard') ? 'bg-[#1769AA] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0 text-[#38BDF8]"></i>
                    <span>Dashboard</span>
                </a>

                <!-- 2. Turnamen Saya -->
                <a href="{{ route('organizer.tournaments') }}"
                   class="mt-transition flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-bold uppercase tracking-wider {{ request()->routeIs('organizer.tournaments') ? 'bg-[#1769AA] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="trophy" class="w-4 h-4 shrink-0 text-amber-400"></i>
                    <span>Turnamen Saya</span>
                </a>

                <!-- 3. Verifikasi Pembayaran -->
                <a href="{{ route('organizer.payments') }}"
                   class="mt-transition flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-bold uppercase tracking-wider {{ request()->routeIs('organizer.payments') ? 'bg-[#1769AA] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="shield-check" class="w-4 h-4 shrink-0 text-emerald-400"></i>
                    <span>Verifikasi Pembayaran</span>
                </a>

                <!-- 4. Kelola Pertandingan -->
                <a href="{{ route('organizer.matches') }}"
                   class="mt-transition flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-bold uppercase tracking-wider {{ request()->routeIs('organizer.matches') ? 'bg-[#1769AA] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="swords" class="w-4 h-4 shrink-0 text-[#38BDF8]"></i>
                    <span>Kelola Pertandingan</span>
                </a>

                <!-- 5. Bracket & Klasemen -->
                <a href="{{ route('organizer.standings') }}"
                   class="mt-transition flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-bold uppercase tracking-wider {{ request()->routeIs('organizer.standings') ? 'bg-[#1769AA] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="network" class="w-4 h-4 shrink-0 text-cyan-300"></i>
                    <span>Bracket &amp; Klasemen</span>
                </a>

                <!-- 6. Pengumuman -->
                <a href="{{ route('organizer.announcements') }}"
                   class="mt-transition flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-bold uppercase tracking-wider {{ request()->routeIs('organizer.announcements') ? 'bg-[#1769AA] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="megaphone" class="w-4 h-4 shrink-0 text-purple-400"></i>
                    <span>Pengumuman</span>
                </a>

                <!-- 7. Export Data -->
                <a href="{{ route('organizer.reports') }}"
                   class="mt-transition flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-bold uppercase tracking-wider {{ request()->routeIs('organizer.reports') ? 'bg-[#1769AA] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 shrink-0 text-emerald-400"></i>
                    <span>Export CSV</span>
                </a>
            </nav>

            <!-- Bottom Navigation Section -->
            <div class="p-3 border-t border-white/10 bg-black/20 space-y-2">
                <a href="{{ route('home') }}"
                   class="mt-transition flex items-center gap-2 rounded-xl border border-white/20 bg-white/5 px-3 py-2 text-xs font-bold text-slate-300 hover:bg-white/10 hover:text-white">
                    <i data-lucide="globe" class="w-4 h-4 text-[#38BDF8]"></i>
                    <span>Lihat Halaman Publik</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="mt-transition w-full flex items-center justify-center gap-2 rounded-xl bg-white/5 hover:bg-rose-600 px-3 py-2 text-xs font-bold text-slate-300 hover:text-white">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                        <span>Keluar Panel</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace Area (Clean Light Background for High Usability) -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Header Bar -->
            <header class="h-18 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-30 shadow-sm">
                <div class="flex items-center gap-3">
                    <button type="button" id="organizer-open"
                            class="lg:hidden rounded-lg p-2 text-slate-600 hover:text-[#0A192F] hover:bg-slate-100 focus:outline-none"
                            aria-label="Buka menu">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#1769AA] block">Workspace Penyelenggara</span>
                        <h1 class="text-sm sm:text-base font-black uppercase text-[#111827] truncate">
                            @yield('page_title', 'Dashboard Organizer')
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <x-notification-panel role="organizer" />
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-bold text-[#111827] leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-slate-500 font-medium">Panitia Turnamen</p>
                    </div>
                    <div class="h-8 w-8 rounded-lg bg-[#0A192F] text-white flex items-center justify-center font-extrabold text-xs shadow-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto">
                @if (session('success'))
                    <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-semibold text-emerald-800 shadow-sm">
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
            const sidebar = document.getElementById('organizer-sidebar');
            const backdrop = document.getElementById('organizer-backdrop');
            const openBtn = document.getElementById('organizer-open');
            const closeBtn = document.getElementById('organizer-close');

            function toggle(open) {
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
            }

            openBtn?.addEventListener('click', () => toggle(true));
            closeBtn?.addEventListener('click', () => toggle(false));
            backdrop?.addEventListener('click', () => toggle(false));
        })();
    </script>
    @stack('scripts')
</body>
</html>
