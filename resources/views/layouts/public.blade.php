<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MyTournament — Your Arena. Your Tournament.')</title>
    <x-head-assets />
</head>
<body class="min-h-screen flex flex-col bg-[#0A1020] text-[#F8FAFC] font-sans selection:bg-[#38BDF8] selection:text-[#0A1020]">
    <!-- Top Announcement Bar / Competition Status -->
    <div class="bg-[#111C32] border-b border-[#1E2D4A] text-xs text-[#94A3B8] py-1.5 px-4 text-center hidden sm:block">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <span class="inline-flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="font-semibold text-[#F8FAFC]">MyTournament Arena</span> &bull; Platform Turnamen Esports Terintegrasi
            </span>
            <span class="text-[11px] font-medium text-[#38BDF8]">
                MLBB &bull; Valorant &bull; Free Fire &bull; PUBG Mobile
            </span>
        </div>
    </div>

    <!-- Navigation Header -->
    <header class="sticky top-0 z-40 bg-[#0A1020]/95 backdrop-blur-md border-b border-[#1E2D4A]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-18 items-center justify-between gap-4">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="focus:outline-none focus:ring-2 focus:ring-[#38BDF8] rounded-lg">
                    <x-brand-logo variant="dark" :showTagline="true" size="md" />
                </a>

                <!-- Desktop Main Navigation -->
                <nav class="hidden md:flex items-center gap-1 lg:gap-2" aria-label="Navigasi Utama">
                    <a href="{{ route('home') }}"
                       class="mt-transition px-3 py-2 rounded-lg text-sm font-bold uppercase tracking-wider {{ request()->routeIs('home') ? 'text-[#38BDF8] bg-[#17243A]/80 shadow-inner' : 'text-[#94A3B8] hover:text-[#F8FAFC] hover:bg-[#111C32]' }}">
                        Beranda
                    </a>
                    <a href="{{ route('tournaments.index') }}"
                       class="mt-transition px-3 py-2 rounded-lg text-sm font-bold uppercase tracking-wider {{ request()->routeIs('tournaments.*') ? 'text-[#38BDF8] bg-[#17243A]/80 shadow-inner' : 'text-[#94A3B8] hover:text-[#F8FAFC] hover:bg-[#111C32]' }}">
                        Turnamen
                    </a>
                    <a href="{{ route('home') }}#cara-kerja"
                       class="mt-transition px-3 py-2 rounded-lg text-sm font-bold uppercase tracking-wider text-[#94A3B8] hover:text-[#F8FAFC] hover:bg-[#111C32]">
                        Cara Kerja
                    </a>
                </nav>

                <!-- Desktop Action / Profile Area -->
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        @if (auth()->user()->isOrganizer())
                            <!-- Organizer Quick Action -->
                            <a href="{{ route('organizer.dashboard') }}"
                               class="mt-transition inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-[#1769AA] to-[#3B82F6] px-4 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white shadow-md shadow-[#1769AA]/30 hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[#38BDF8]">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                Panel Organizer
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="mt-transition inline-flex items-center gap-1.5 rounded-lg border border-[#1E2D4A] bg-[#111C32] px-3 py-2 text-xs font-bold text-[#94A3B8] hover:text-rose-400 hover:border-rose-900/50 focus:outline-none">
                                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                                    Keluar
                                </button>
                            </form>
                        @else
                            <!-- Captain Profile Dropdown Menu (No Separate Captain Dashboard Layout) -->
                            <div class="relative" id="captain-dropdown-container">
                                <button type="button"
                                        id="captain-dropdown-btn"
                                        class="mt-transition flex items-center gap-3 rounded-lg border border-[#1E2D4A] bg-[#111C32] hover:bg-[#17243A] px-3 py-2 text-left focus:outline-none focus:ring-2 focus:ring-[#38BDF8]"
                                        aria-expanded="false"
                                        aria-haspopup="true">
                                    <div class="h-8 w-8 rounded-md bg-gradient-to-br from-[#1769AA] to-[#38BDF8] text-white flex items-center justify-center font-black text-sm shadow-inner">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <div class="leading-none text-left">
                                        <p class="text-xs font-bold text-[#F8FAFC] truncate max-w-[120px]">{{ auth()->user()->name }}</p>
                                        <span class="inline-block mt-0.5 text-[10px] font-extrabold uppercase tracking-wider text-[#38BDF8]">
                                            Captain
                                        </span>
                                    </div>
                                    <i data-lucide="chevron-down" class="w-4 h-4 text-[#94A3B8] mt-transition" id="captain-dropdown-arrow"></i>
                                </button>

                                <!-- Dropdown Card -->
                                <div id="captain-dropdown-menu"
                                     class="hidden absolute right-0 mt-2 w-64 rounded-xl border border-[#1E2D4A] bg-[#111C32] shadow-2xl py-2 z-50 transform origin-top-right">
                                    <div class="px-4 py-2.5 border-b border-[#1E2D4A]">
                                        <p class="text-xs text-[#94A3B8]">Masuk sebagai</p>
                                        <p class="text-sm font-bold text-[#F8FAFC] truncate">{{ auth()->user()->name }}</p>
                                        <p class="text-[11px] text-[#38BDF8] font-mono truncate">{{ auth()->user()->email }}</p>
                                    </div>

                                    <div class="py-1">
                                        <a href="{{ route('captain.teams') }}"
                                           class="mt-transition flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-[#F8FAFC] hover:bg-[#17243A] hover:text-[#38BDF8]">
                                            <i data-lucide="users" class="w-4 h-4 text-[#38BDF8]"></i>
                                            <span>Tim &amp; Pendaftaran</span>
                                        </a>

                                        <a href="{{ route('captain.payments') }}"
                                           class="mt-transition flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-[#F8FAFC] hover:bg-[#17243A] hover:text-[#38BDF8]">
                                            <i data-lucide="receipt" class="w-4 h-4 text-emerald-400"></i>
                                            <span>Status Pembayaran</span>
                                        </a>

                                        <a href="{{ route('captain.history') }}"
                                           class="mt-transition flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-[#F8FAFC] hover:bg-[#17243A] hover:text-[#38BDF8]">
                                            <i data-lucide="history" class="w-4 h-4 text-amber-400"></i>
                                            <span>Riwayat Pendaftaran</span>
                                        </a>

                                        <a href="{{ route('captain.announcements') }}"
                                           class="mt-transition flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-[#F8FAFC] hover:bg-[#17243A] hover:text-[#38BDF8]">
                                            <i data-lucide="megaphone" class="w-4 h-4 text-purple-400"></i>
                                            <span>Pengumuman</span>
                                        </a>
                                    </div>

                                    <div class="pt-1 border-t border-[#1E2D4A]">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit"
                                                    class="mt-transition w-full flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-rose-400 hover:bg-rose-950/30">
                                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                                <span>Keluar dari Akun</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="mt-transition rounded-lg px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#F8FAFC] hover:text-[#38BDF8] hover:bg-[#111C32] focus:outline-none focus:ring-2 focus:ring-[#38BDF8]">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="mt-transition inline-flex items-center gap-2 rounded-lg bg-[#1769AA] hover:bg-[#3B82F6] px-4 py-2 text-xs font-extrabold uppercase tracking-wider text-white shadow-md shadow-[#1769AA]/30 esports-border-glow focus:outline-none focus:ring-2 focus:ring-[#38BDF8]">
                            <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                            Daftar Captain
                        </a>
                    @endauth
                </div>

                <!-- Mobile Hamburger Button -->
                <button type="button"
                        id="mobile-nav-toggle"
                        class="md:hidden inline-flex items-center justify-center rounded-lg p-2 text-[#94A3B8] hover:text-white hover:bg-[#111C32] focus:outline-none focus:ring-2 focus:ring-[#38BDF8]"
                        aria-label="Buka menu">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-nav-menu" class="hidden md:hidden border-t border-[#1E2D4A] bg-[#111C32] px-4 py-4 space-y-2">
            <a href="{{ route('home') }}"
               class="block rounded-lg px-3 py-2 text-sm font-bold uppercase tracking-wider {{ request()->routeIs('home') ? 'bg-[#17243A] text-[#38BDF8]' : 'text-[#94A3B8] hover:text-white' }}">
                Beranda
            </a>
            <a href="{{ route('tournaments.index') }}"
               class="block rounded-lg px-3 py-2 text-sm font-bold uppercase tracking-wider {{ request()->routeIs('tournaments.*') ? 'bg-[#17243A] text-[#38BDF8]' : 'text-[#94A3B8] hover:text-white' }}">
                Turnamen
            </a>

            @auth
                @if (auth()->user()->isOrganizer())
                    <div class="pt-2 border-t border-[#1E2D4A] space-y-1">
                        <a href="{{ route('organizer.dashboard') }}"
                           class="block rounded-lg bg-[#1769AA] px-3 py-2.5 text-center text-xs font-extrabold uppercase tracking-wider text-white">
                            Panel Organizer
                        </a>
                    </div>
                @else
                    <div class="pt-2 border-t border-[#1E2D4A] space-y-1">
                        <p class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-[#38BDF8]">Menu Captain</p>
                        <a href="{{ route('captain.teams') }}" class="block rounded-lg px-3 py-2 text-xs font-bold text-[#F8FAFC] hover:bg-[#17243A]">
                            Tim &amp; Pendaftaran
                        </a>
                        <a href="{{ route('captain.payments') }}" class="block rounded-lg px-3 py-2 text-xs font-bold text-[#F8FAFC] hover:bg-[#17243A]">
                            Status Pembayaran
                        </a>
                        <a href="{{ route('captain.history') }}" class="block rounded-lg px-3 py-2 text-xs font-bold text-[#F8FAFC] hover:bg-[#17243A]">
                            Riwayat Pendaftaran
                        </a>
                        <a href="{{ route('captain.announcements') }}" class="block rounded-lg px-3 py-2 text-xs font-bold text-[#F8FAFC] hover:bg-[#17243A]">
                            Pengumuman
                        </a>
                    </div>
                @endif

                <div class="pt-2 border-t border-[#1E2D4A]">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full text-center rounded-lg border border-[#1E2D4A] px-3 py-2 text-xs font-bold text-rose-400 hover:bg-rose-950/20">
                            Keluar
                        </button>
                    </form>
                </div>
            @else
                <div class="pt-3 border-t border-[#1E2D4A] flex flex-col gap-2">
                    <a href="{{ route('login') }}" class="block text-center rounded-lg border border-[#1E2D4A] bg-[#0A1020] px-4 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="block text-center rounded-lg bg-[#1769AA] px-4 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white">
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
                <div class="flex items-center gap-3 rounded-xl border border-emerald-500/30 bg-emerald-950/40 p-4 text-sm text-emerald-200 shadow-lg shadow-emerald-950/20">
                    <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0 text-emerald-400"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="flex items-center gap-3 rounded-xl border border-rose-500/30 bg-rose-950/40 p-4 text-sm text-rose-200 shadow-lg shadow-rose-950/20">
                    <i data-lucide="alert-triangle" class="w-5 h-5 shrink-0 text-rose-400"></i>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Gaming Esports Modern Footer -->
    <footer class="bg-[#0A1020] border-t border-[#1E2D4A] mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Brand Info -->
                <div class="md:col-span-2 space-y-4">
                    <x-brand-logo variant="dark" :showTagline="true" size="lg" />
                    <p class="text-xs text-[#94A3B8] max-w-md leading-relaxed">
                        Platform turnamen esports modern untuk komunitas gamer kompetitif di Indonesia. Kelola turnamen bracket dan sistem poin dengan pendaftaran tim, verifikasi QRIS, dan standings real-time.
                    </p>
                    <div class="flex items-center gap-2 pt-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-[#111C32] border border-[#1E2D4A] text-[10px] font-bold uppercase tracking-wider text-[#38BDF8]">
                            <i data-lucide="swords" class="w-3 h-3"></i> Bracket Elimination
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-[#111C32] border border-[#1E2D4A] text-[10px] font-bold uppercase tracking-wider text-amber-400">
                            <i data-lucide="target" class="w-3 h-3"></i> Points Battle Royale
                        </span>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div>
                    <h3 class="text-xs font-black uppercase tracking-wider text-[#F8FAFC] mb-3">Arena Kompetisi</h3>
                    <ul class="space-y-2 text-xs font-semibold text-[#94A3B8]">
                        <li><a href="{{ route('home') }}" class="hover:text-[#38BDF8] mt-transition">Beranda</a></li>
                        <li><a href="{{ route('tournaments.index') }}" class="hover:text-[#38BDF8] mt-transition">Katalog Turnamen</a></li>
                        <li><a href="{{ route('home') }}#cara-kerja" class="hover:text-[#38BDF8] mt-transition">Cara Kerja</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-[#38BDF8] mt-transition">Registrasi Captain</a></li>
                    </ul>
                </div>

                <!-- Supported Games -->
                <div>
                    <h3 class="text-xs font-black uppercase tracking-wider text-[#F8FAFC] mb-3">Game yang Didukung</h3>
                    <ul class="space-y-1.5 text-xs text-[#94A3B8]">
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

            <div class="mt-8 pt-6 border-t border-[#1E2D4A] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#94A3B8]">
                <p>&copy; {{ date('Y') }} <strong class="text-[#F8FAFC]">MyTournament</strong> &bull; Your Arena. Your Tournament.</p>
                <p class="text-[11px]">Tugas UAS Pemrograman Framework &bull; Laravel 12 &bull; Competitive Esports System</p>
            </div>
        </div>
    </footer>

    <script>
        // Dropdown Captain Profile Interaction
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
