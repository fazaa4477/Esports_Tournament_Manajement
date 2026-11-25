<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MyTournament — Modern Esports Tournament Platform')</title>
    <x-head-assets />
</head>
<body class="min-h-screen flex flex-col bg-[#F1F5F9] text-[#111827] font-sans selection:bg-[#1769AA] selection:text-white">

    <!-- Top Announcement Strip -->
    <div class="bg-[#0A192F] text-xs text-slate-300 py-2 px-4 border-b border-[#0F2A56] hidden sm:block">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="font-semibold text-white">MyTournament</span> &bull; <span>Platform Turnamen Esports Indonesia</span>
            </div>
            <div class="flex items-center gap-4 text-[11px] font-medium text-slate-400">
                <span>Mobile Legends</span>
                <span>&bull;</span>
                <span>Valorant</span>
                <span>&bull;</span>
                <span>Free Fire</span>
                <span>&bull;</span>
                <span>PUBG Mobile</span>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-18 items-center justify-between gap-4">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="focus:outline-none focus:ring-2 focus:ring-[#1769AA] rounded-lg shrink-0">
                    <x-brand-logo variant="light" :showTagline="true" size="md" />
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center gap-1 lg:gap-2" aria-label="Navigasi Utama">
                    <a href="{{ route('home') }}"
                       class="mt-transition px-3.5 py-2 rounded-lg text-sm font-bold uppercase tracking-wider {{ request()->routeIs('home') ? 'text-[#1769AA] bg-slate-100' : 'text-[#64748B] hover:text-[#0A192F] hover:bg-slate-50' }}">
                        Beranda
                    </a>
                    <a href="{{ route('tournaments.index') }}"
                       class="mt-transition px-3.5 py-2 rounded-lg text-sm font-bold uppercase tracking-wider {{ request()->routeIs('tournaments.*') ? 'text-[#1769AA] bg-slate-100' : 'text-[#64748B] hover:text-[#0A192F] hover:bg-slate-50' }}">
                        Turnamen
                    </a>
                    <a href="{{ route('home') }}#cara-kerja"
                       class="mt-transition px-3.5 py-2 rounded-lg text-sm font-bold uppercase tracking-wider text-[#64748B] hover:text-[#0A192F] hover:bg-slate-50">
                        Cara Kerja
                    </a>
                </nav>

                <!-- Search Input Bar (Desktop) -->
                <form action="{{ route('tournaments.index') }}" method="GET" class="hidden lg:flex items-center relative w-60">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 pointer-events-none"></i>
                    <input type="text"
                           name="search"
                           placeholder="Cari turnamen..."
                           value="{{ request('search') }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-9 pr-3 py-1.5 text-xs text-[#111827] placeholder:text-slate-400 focus:bg-white focus:border-[#1769AA] focus:outline-none focus:ring-1 focus:ring-[#1769AA]">
                </form>

                <!-- User Profile / Auth Area -->
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        @if (auth()->user()->isOrganizer())
                            <!-- Organizer Quick Link -->
                            <a href="{{ route('organizer.dashboard') }}"
                               class="mt-transition inline-flex items-center gap-2 rounded-xl bg-[#0A192F] hover:bg-[#1769AA] px-4 py-2 text-xs font-bold uppercase tracking-wider text-white shadow-sm">
                                <i data-lucide="layout-dashboard" class="w-4 h-4 text-[#38BDF8]"></i>
                                <span>Panel Organizer</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="mt-transition inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-slate-600 hover:text-rose-600 hover:border-rose-300 focus:outline-none">
                                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        @else
                            <!-- Captain Profile Dropdown Menu (Clean, Modern, No Sidebar Layout) -->
                            <div class="relative" id="captain-dropdown-container">
                                <button type="button"
                                        id="captain-dropdown-btn"
                                        class="mt-transition flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3 py-1.5 text-left shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1769AA]"
                                        aria-expanded="false"
                                        aria-haspopup="true">
                                    <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-[#1769AA] to-[#0A192F] text-white flex items-center justify-center font-extrabold text-xs shadow-sm">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <div class="leading-none text-left">
                                        <p class="text-xs font-bold text-[#111827] truncate max-w-[120px]">{{ auth()->user()->name }}</p>
                                        <span class="inline-block mt-0.5 text-[10px] font-extrabold uppercase tracking-wider text-[#1769AA]">
                                            Captain
                                        </span>
                                    </div>
                                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 mt-transition" id="captain-dropdown-arrow"></i>
                                </button>

                                <!-- Dropdown Menu Popover -->
                                <div id="captain-dropdown-menu"
                                     class="hidden absolute right-0 mt-2 w-64 rounded-2xl border border-slate-200 bg-white shadow-2xl py-2 z-50 transform origin-top-right">
                                    <div class="px-4 py-3 border-b border-slate-100">
                                        <p class="text-[11px] text-slate-500">Masuk sebagai</p>
                                        <p class="text-sm font-bold text-[#111827] truncate">{{ auth()->user()->name }}</p>
                                        <p class="text-[11px] text-[#1769AA] font-mono truncate">{{ auth()->user()->email }}</p>
                                    </div>

                                    <div class="py-1">
                                        <a href="{{ route('captain.teams') }}"
                                           class="mt-transition flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-[#111827] hover:bg-slate-50 hover:text-[#1769AA]">
                                            <i data-lucide="users" class="w-4 h-4 text-[#1769AA]"></i>
                                            <span>Tim &amp; Pendaftaran</span>
                                        </a>

                                        <a href="{{ route('captain.payments') }}"
                                           class="mt-transition flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-[#111827] hover:bg-slate-50 hover:text-[#1769AA]">
                                            <i data-lucide="receipt" class="w-4 h-4 text-emerald-600"></i>
                                            <span>Status Pembayaran</span>
                                        </a>

                                        <a href="{{ route('captain.history') }}"
                                           class="mt-transition flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-[#111827] hover:bg-slate-50 hover:text-[#1769AA]">
                                            <i data-lucide="history" class="w-4 h-4 text-amber-600"></i>
                                            <span>Riwayat Pendaftaran</span>
                                        </a>

                                        <a href="{{ route('captain.announcements') }}"
                                           class="mt-transition flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-[#111827] hover:bg-slate-50 hover:text-[#1769AA]">
                                            <i data-lucide="megaphone" class="w-4 h-4 text-purple-600"></i>
                                            <span>Pengumuman</span>
                                        </a>
                                    </div>

                                    <div class="pt-1 border-t border-slate-100">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit"
                                                    class="mt-transition w-full flex items-center gap-3 px-4 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50">
                                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                                <span>Keluar</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="mt-transition rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#0A192F] hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-[#1769AA]">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="mt-transition inline-flex items-center gap-2 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-4 py-2 text-xs font-black uppercase tracking-wider text-white shadow-sm shadow-[#1769AA]/30 focus:outline-none focus:ring-2 focus:ring-[#1769AA]">
                            <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                            <span>Daftar Captain</span>
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <button type="button"
                        id="mobile-nav-toggle"
                        class="md:hidden inline-flex items-center justify-center rounded-xl p-2 text-slate-600 hover:text-[#0A192F] hover:bg-slate-100 focus:outline-none"
                        aria-label="Buka menu navigasi">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-nav-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-2 shadow-lg">
            <a href="{{ route('home') }}"
               class="block rounded-lg px-3 py-2 text-sm font-bold uppercase tracking-wider {{ request()->routeIs('home') ? 'bg-slate-100 text-[#1769AA]' : 'text-slate-700 hover:bg-slate-50' }}">
                Beranda
            </a>
            <a href="{{ route('tournaments.index') }}"
               class="block rounded-lg px-3 py-2 text-sm font-bold uppercase tracking-wider {{ request()->routeIs('tournaments.*') ? 'bg-slate-100 text-[#1769AA]' : 'text-slate-700 hover:bg-slate-50' }}">
                Turnamen
            </a>

            @auth
                @if (auth()->user()->isOrganizer())
                    <div class="pt-2 border-t border-slate-100 space-y-1">
                        <a href="{{ route('organizer.dashboard') }}"
                           class="block rounded-xl bg-[#0A192F] px-4 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white">
                            Panel Organizer
                        </a>
                    </div>
                @else
                    <div class="pt-2 border-t border-slate-100 space-y-1">
                        <p class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-[#1769AA]">Menu Captain</p>
                        <a href="{{ route('captain.teams') }}" class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
                            Tim &amp; Pendaftaran
                        </a>
                        <a href="{{ route('captain.payments') }}" class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
                            Status Pembayaran
                        </a>
                        <a href="{{ route('captain.history') }}" class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
                            Riwayat Pendaftaran
                        </a>
                        <a href="{{ route('captain.announcements') }}" class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
                            Pengumuman
                        </a>
                    </div>
                @endif

                <div class="pt-2 border-t border-slate-100">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full text-center rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50">
                            Keluar
                        </button>
                    </form>
                </div>
            @else
                <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                    <a href="{{ route('login') }}" class="block text-center rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-slate-700">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="block text-center rounded-xl bg-[#1769AA] px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-white">
                        Daftar Captain
                    </a>
                </div>
            @endauth
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-semibold text-emerald-800 shadow-sm">
                    <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0 text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs font-semibold text-rose-800 shadow-sm">
                    <i data-lucide="alert-triangle" class="w-5 h-5 shrink-0 text-rose-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Deep Navy Esports Footer -->
    <footer class="bg-[#0A192F] text-white border-t border-[#0F2A56] mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <!-- Brand Column -->
                <div class="md:col-span-2 space-y-4">
                    <x-brand-logo variant="dark" :showTagline="true" size="lg" />
                    <p class="text-xs text-slate-300 max-w-md leading-relaxed">
                        MyTournament adalah platform turnamen esports modern untuk komunitas gamer Indonesia. Kelola turnamen sistem bracket eliminasi dan sistem poin battle royale dengan verifikasi pembayaran QRIS dan standings real-time.
                    </p>
                    <div class="flex items-center gap-2 pt-1">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#0F2A56] text-[#38BDF8] text-[10px] font-bold uppercase tracking-wider">
                            <i data-lucide="swords" class="w-3.5 h-3.5"></i> Single Elimination
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#0F2A56] text-amber-300 text-[10px] font-bold uppercase tracking-wider">
                            <i data-lucide="target" class="w-3.5 h-3.5"></i> Point System
                        </span>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div>
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-white mb-3">Menu Kompetisi</h3>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="{{ route('home') }}" class="hover:text-[#38BDF8] mt-transition">Beranda</a></li>
                        <li><a href="{{ route('tournaments.index') }}" class="hover:text-[#38BDF8] mt-transition">Katalog Turnamen</a></li>
                        <li><a href="{{ route('home') }}#cara-kerja" class="hover:text-[#38BDF8] mt-transition">Cara Kerja</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-[#38BDF8] mt-transition">Registrasi Captain</a></li>
                    </ul>
                </div>

                <!-- Supported Games -->
                <div>
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-white mb-3">Game Didukung</h3>
                    <ul class="space-y-1.5 text-xs text-slate-300">
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#38BDF8]"></span>
                            <span>Mobile Legends: Bang Bang</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#38BDF8]"></span>
                            <span>Valorant</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                            <span>Free Fire</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                            <span>PUBG Mobile</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-[#0F2A56] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} <strong class="text-white">MyTournament</strong> &bull; Your Arena. Your Tournament.</p>
                <p class="text-[11px]">Tugas UAS Pemrograman Framework &bull; Laravel 12 &bull; Modern Gaming Platform</p>
            </div>
        </div>
    </footer>

    <script>
        // Dropdown Captain Interaction
        (function () {
            const btn = document.getElementById('captain-dropdown-btn');
            const menu = document.getElementById('captain-dropdown-menu');
            const arrow = document.getElementById('captain-dropdown-arrow');

            if (btn && menu) {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isOpen = !menu.classList.contains('hidden');
                    menu.classList.toggle('hidden', isOpen);
                    btn.setAttribute('aria-expanded', !isOpen);
                    if (arrow) {
                        arrow.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
                    }
                });

                document.addEventListener('click', function (e) {
                    if (!menu.contains(e.target) && !btn.contains(e.target)) {
                        menu.classList.add('hidden');
                        btn.setAttribute('aria-expanded', 'false');
                        if (arrow) arrow.style.transform = 'rotate(0deg)';
                    }
                });
            }

            // Mobile Navigation Toggle
            const navBtn = document.getElementById('mobile-nav-toggle');
            const navMenu = document.getElementById('mobile-nav-menu');
            if (navBtn && navMenu) {
                navBtn.addEventListener('click', function () {
                    navMenu.classList.toggle('hidden');
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
