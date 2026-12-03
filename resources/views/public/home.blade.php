@extends('layouts.public')

@section('title', 'MyTournament — Modern Gaming Website & Esports Community Platform')

@section('content')
    <!-- Golrox-Inspired Secondary Quick Navigation Bar -->
    <div class="bg-white border-b border-slate-200 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
                <a href="{{ route('tournaments.index') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-100 hover:bg-[#1769AA] hover:text-white font-bold text-slate-700 mt-transition whitespace-nowrap">
                    <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i>
                    <span>Semua Game</span>
                </a>
                <a href="{{ route('tournaments.index', ['game' => 'mobile-legends-bang-bang']) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-50 hover:bg-[#1769AA] hover:text-white font-semibold text-slate-600 mt-transition whitespace-nowrap">
                    <span>Mobile Legends</span>
                </a>
                <a href="{{ route('tournaments.index', ['game' => 'valorant']) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-50 hover:bg-[#1769AA] hover:text-white font-semibold text-slate-600 mt-transition whitespace-nowrap">
                    <span>Valorant</span>
                </a>
                <a href="{{ route('tournaments.index', ['game' => 'free-fire']) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-50 hover:bg-[#1769AA] hover:text-white font-semibold text-slate-600 mt-transition whitespace-nowrap">
                    <span>Free Fire</span>
                </a>
                <a href="{{ route('tournaments.index', ['game' => 'pubg-mobile']) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-50 hover:bg-[#1769AA] hover:text-white font-semibold text-slate-600 mt-transition whitespace-nowrap">
                    <span>PUBG Mobile</span>
                </a>
            </div>

            <div class="hidden lg:flex items-center gap-4 text-[11px] font-bold text-slate-500">
                <a href="#cara-kerja" class="hover:text-[#1769AA] flex items-center gap-1">
                    <i data-lucide="help-circle" class="w-3.5 h-3.5 text-[#1769AA]"></i>
                    <span>Cara Kerja</span>
                </a>
                <span class="text-slate-300">|</span>
                <span class="flex items-center gap-1 text-emerald-600">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                    <span>Sistem Verifikasi Fairplay</span>
                </span>
            </div>
        </div>
    </div>

    <!-- MAIN HERO SHOWCASE (Golrox-Inspired Navy Curved Container) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12">
        <div class="rounded-3xl bg-gradient-to-br from-[#0A192F] via-[#0F2A56] to-[#0A192F] p-6 sm:p-10 text-white shadow-xl relative overflow-hidden">
            <!-- Background Vector Glow & Graphic -->
            <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-[#1769AA]/20 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Top Trust / Metric Badges (Directly inspired by Golrox's 3 metric badges) -->
            <div class="flex flex-wrap items-center gap-3 sm:gap-6 pb-8 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-[#38BDF8]">
                        <i data-lucide="trophy" class="w-5 h-5 text-amber-300"></i>
                    </div>
                    <div>
                        <p class="text-sm font-black text-white">4 Game Resmi</p>
                        <p class="text-[11px] text-slate-300">MLBB, Valo, FF, PUBGM</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-emerald-400">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-sm font-black text-white">100% Terverifikasi</p>
                        <p class="text-[11px] text-slate-300">Pembayaran QRIS Panitia</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-[#38BDF8]">
                        <i data-lucide="activity" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-sm font-black text-white">Live Standings</p>
                        <p class="text-[11px] text-slate-300">Bracket &amp; Skor Otomatis</p>
                    </div>
                </div>
            </div>

            <!-- Hero Two-Column Layout with AI Artwork -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center pt-8">
                <!-- Left: Headline & Call To Action -->
                <div class="lg:col-span-6 space-y-5 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-bold text-[#38BDF8]">
                        <span class="w-2 h-2 rounded-full bg-[#38BDF8] animate-ping"></span>
                        <span>Arena Esports Komunitas Indonesia</span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl font-black uppercase tracking-tight text-white leading-tight font-sans">
                        YOUR ARENA.<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#38BDF8] to-[#60A5FA]">
                            YOUR TOURNAMENT.
                        </span>
                    </h1>

                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-xl mx-auto lg:mx-0">
                        Temukan kompetisi, bentuk tim, dan buktikan kemampuanmu di arena esports. Platform manajemen turnamen terintegrasi untuk pendaftaran tim, pembayaran QRIS, dan pantau klasemen real-time.
                    </p>

                    <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-3">
                        <a href="{{ route('tournaments.index') }}"
                           class="mt-transition inline-flex items-center gap-2 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-5 py-3 text-xs font-black uppercase tracking-wider text-white shadow-lg shadow-[#1769AA]/40">
                            <i data-lucide="trophy" class="w-4 h-4 text-amber-300"></i>
                            <span>Jelajahi Turnamen</span>
                        </a>

                        @guest
                            <a href="{{ route('register') }}"
                               class="mt-transition inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 hover:bg-white/20 px-5 py-3 text-xs font-bold uppercase tracking-wider text-white">
                                <i data-lucide="user-plus" class="w-4 h-4 text-[#38BDF8]"></i>
                                <span>Daftar Captain</span>
                            </a>
                        @else
                            <a href="{{ route('captain.teams') }}"
                               class="mt-transition inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 hover:bg-white/20 px-5 py-3 text-xs font-bold uppercase tracking-wider text-white">
                                <i data-lucide="users" class="w-4 h-4 text-[#38BDF8]"></i>
                                <span>Kelola Tim Saya</span>
                            </a>
                        @endguest
                    </div>
                </div>

                <!-- Right: Esports Arena Artwork Image (Original AI / Vector Asset) -->
                <div class="lg:col-span-6 relative">
                    <div class="relative rounded-2xl overflow-hidden border border-white/20 shadow-2xl bg-[#0A192F]/80 group">
                        <img src="{{ asset('images/hero-arena.png') }}"
                             alt="Esports Arena MyTournament"
                             class="w-full aspect-[16/9] object-cover group-hover:scale-105 mt-transition">

                        <!-- Floating Live Match Status Overlay -->
                        <div class="absolute bottom-3 left-3 right-3 bg-[#0A192F]/90 backdrop-blur-md rounded-xl p-3 border border-white/10 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2.5">
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span class="font-extrabold text-white">Arena Turnamen Aktif</span>
                            </div>
                            <span class="text-[10px] font-mono text-[#38BDF8]">4 Game &bull; Single &amp; Points</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: Game Categories (Golrox Clean Cards) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#1769AA]">Pilih Game Kamu</span>
                <h2 class="text-xl sm:text-2xl font-black uppercase text-[#111827]">Kategori Game Resmi</h2>
            </div>
            <a href="{{ route('tournaments.index') }}" class="text-xs font-bold text-[#1769AA] hover:underline flex items-center gap-1">
                <span>Lihat Semua</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-4 gap-4">
            <!-- 1. Mobile Legends -->
            <a href="{{ route('tournaments.index', ['game' => 'mobile-legends-bang-bang']) }}"
               class="mt-card-hover min-h-28 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex items-center gap-4">
                <div class="h-14 w-14 rounded-2xl overflow-hidden shrink-0 shadow-sm border border-slate-100 flex items-center justify-center bg-slate-900">
                    <img src="{{ asset('images/games/mlbb.jpg') }}"
                         alt="Mobile Legends"
                         class="w-full h-full object-cover">
                </div>
                <div class="min-w-0 flex-1">
                    <span class="inline-block max-w-full px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-[#1769AA]/10 text-[#1769AA]">
                        Bracket 5v5
                    </span>
                    <h3 class="text-sm font-extrabold text-[#111827] mt-1">Mobile Legends</h3>
                    <p class="text-[11px] text-slate-500">Bang Bang Tournament</p>
                </div>
            </a>

            <!-- 2. Valorant -->
            <a href="{{ route('tournaments.index', ['game' => 'valorant']) }}"
               class="mt-card-hover min-h-28 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex items-center gap-4">
                <div class="h-14 w-14 rounded-2xl overflow-hidden shrink-0 shadow-sm border border-slate-100 flex items-center justify-center bg-slate-900">
                    <img src="{{ asset('images/games/valorant.jpg') }}"
                         alt="Valorant"
                         class="w-full h-full object-cover">
                </div>
                <div class="min-w-0 flex-1">
                    <span class="inline-block max-w-full px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-[#1769AA]/10 text-[#1769AA]">
                        Bracket 5v5
                    </span>
                    <h3 class="text-sm font-extrabold text-[#111827] mt-1">Valorant</h3>
                    <p class="text-[11px] text-slate-500">Tactical Shooter 5v5</p>
                </div>
            </a>

            <!-- 3. Free Fire -->
            <a href="{{ route('tournaments.index', ['game' => 'free-fire']) }}"
               class="mt-card-hover min-h-28 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex items-center gap-4">
                <div class="h-14 w-14 rounded-2xl overflow-hidden shrink-0 shadow-sm border border-slate-100 flex items-center justify-center bg-slate-900">
                    <img src="{{ asset('images/games/freefire.jpg') }}"
                         alt="Free Fire"
                         class="w-full h-full object-cover">
                </div>
                <div class="min-w-0 flex-1">
                    <span class="inline-block max-w-full px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-amber-50 text-amber-700">
                        Points System
                    </span>
                    <h3 class="text-sm font-extrabold text-[#111827] mt-1">Free Fire</h3>
                    <p class="text-[11px] text-slate-500">Battle Royale 4v4</p>
                </div>
            </a>

            <!-- 4. PUBG Mobile -->
            <a href="{{ route('tournaments.index', ['game' => 'pubg-mobile']) }}"
               class="mt-card-hover min-h-28 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex items-center gap-4">
                <div class="h-14 w-14 rounded-2xl overflow-hidden shrink-0 shadow-sm border border-slate-100 flex items-center justify-center bg-slate-900">
                    <img src="{{ asset('images/games/pubgm.jpg') }}"
                         alt="PUBG Mobile"
                         class="w-full h-full object-cover">
                </div>
                <div class="min-w-0 flex-1">
                    <span class="inline-block max-w-full px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-amber-50 text-amber-700">
                        Points System
                    </span>
                    <h3 class="text-sm font-extrabold text-[#111827] mt-1">PUBG Mobile</h3>
                    <p class="text-[11px] text-slate-500">Squad 4v4 Points</p>
                </div>
            </a>
        </div>
    </section>

    <!-- SECTION: Featured Tournaments (Showcase Grid) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex items-center justify-between mb-6">
            <div>
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#1769AA]">Kompetisi Utama</span>
                <h2 class="text-xl sm:text-2xl font-black uppercase text-[#111827]">Turnamen Unggulan</h2>
            </div>
            <a href="{{ route('tournaments.index') }}"
               class="mt-transition inline-flex items-center gap-1.5 text-xs font-bold text-[#1769AA] hover:text-[#0A192F]">
                <span>Lihat Semua Turnamen</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        @if ($featuredTournaments->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($featuredTournaments as $tournament)
                    <x-tournament-card :tournament="$tournament" :featured="$loop->first" />
                @endforeach
            </div>
        @else
            <!-- Clean Empty State -->
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center max-w-lg mx-auto shadow-sm">
                <div class="h-16 w-16 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center text-[#1769AA] mb-4">
                    <img src="{{ asset('images/trophy.svg') }}" alt="Trophy" class="w-10 h-10 object-contain">
                </div>
                <h3 class="text-base font-black uppercase text-[#111827]">Belum Ada Turnamen Aktif</h3>
                <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                    Organizer sedang menyusun jadwal turnamen terbaru. Jika Anda Organizer, buat turnamen pertama Anda melalui Panel Organizer!
                </p>
                <div class="mt-6 flex justify-center gap-3">
                    <a href="{{ route('tournaments.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-4 py-2 text-xs font-bold text-white shadow-sm mt-transition">
                        <i data-lucide="search" class="w-4 h-4"></i>
                        <span>Cari di Katalog</span>
                    </a>
                </div>
            </div>
        @endif
    </section>

    <!-- SECTION: Cara Kerja (How It Works) -->
    <section id="cara-kerja" class="bg-white border-y border-slate-200 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-12">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#1769AA]">Panduan Pemain</span>
                <h2 class="text-2xl sm:text-3xl font-black uppercase text-[#111827] mt-1">Alur Mengikuti Turnamen</h2>
                <p class="text-xs text-slate-500 mt-1.5">
                    4 langkah mudah untuk mulai berkompetisi dari pendaftaran skuad hingga live standings.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Step 1 -->
                <div class="p-6 rounded-2xl border border-slate-200 bg-slate-50/60 flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#1769AA] font-black text-sm flex items-center justify-center mb-4">
                            01
                        </div>
                        <h3 class="text-sm font-black text-[#111827] mb-1.5">Daftar Akun Captain</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Registrasi akun Captain tanpa ribet. Cukup masukkan nama, email, dan nomor WhatsApp aktif.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-200 text-[10px] font-bold text-[#1769AA]">
                        Langsung Akses Portal Tim
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="p-6 rounded-2xl border border-slate-200 bg-slate-50/60 flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#1769AA] font-black text-sm flex items-center justify-center mb-4">
                            02
                        </div>
                        <h3 class="text-sm font-black text-[#111827] mb-1.5">Daftarkan Skuad &amp; Roster</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Pilih turnamen open, masukkan nama tim, tag, nomor kontak, serta daftar susunan roster pemain.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-200 text-[10px] font-bold text-[#1769AA]">
                        Invoice Pendaftaran Terbit
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="p-6 rounded-2xl border border-slate-200 bg-slate-50/60 flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#1769AA] font-black text-sm flex items-center justify-center mb-4">
                            03
                        </div>
                        <h3 class="text-sm font-black text-[#111827] mb-1.5">Bayar QRIS &amp; Verifikasi</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Scan QRIS panitia, upload bukti transfer di menu Status Pembayaran, lalu pantau verifikasi.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-200 text-[10px] font-bold text-emerald-600">
                        Slot Terkunci Aman
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="p-6 rounded-2xl border border-slate-200 bg-slate-50/60 flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#1769AA] font-black text-sm flex items-center justify-center mb-4">
                            04
                        </div>
                        <h3 class="text-sm font-black text-[#111827] mb-1.5">Bertanding &amp; Pantau Skor</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Lihat bagan bracket atau klasemen poin langsung di halaman turnamen hingga babak grand final.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-200 text-[10px] font-bold text-amber-600">
                        Live Standings &amp; Juara
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:gap-5 sm:px-6">
            <div class="flex shrink-0 items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-[#1769AA]"><i data-lucide="megaphone" class="h-5 w-5"></i></span>
                <div><div class="flex items-center gap-2"><h2 class="text-sm font-black text-[#0A192F]">Pengumuman</h2><span class="rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-[#1769AA]">{{ $publishedAnnouncementCount }}</span></div><p class="text-[11px] text-slate-500">Pengumuman aktif</p></div>
            </div>
            <div class="min-w-0 flex-1 border-t border-slate-100 pt-3 sm:border-l sm:border-t-0 sm:pl-5 sm:pt-0">
                @if ($latestAnnouncements->isNotEmpty())
                    @php($announcement = $latestAnnouncements->first())
                    <a href="{{ route('announcements.show', $announcement) }}" class="block truncate text-sm font-extrabold text-[#1769AA] hover:underline">{{ $announcement->title }} <span class="font-medium text-slate-500">— {{ \Illuminate\Support\Str::limit($announcement->content, 110) }}</span></a>
                @else
                    <p class="text-sm text-slate-500">Belum ada pengumuman terbaru.</p>
                @endif
            </div>
            <a href="{{ route('announcements.index') }}" class="shrink-0 text-xs font-bold text-[#1769AA] hover:underline">Lihat semua <span aria-hidden="true">→</span></a>
        </div>
    </section>
@endsection
