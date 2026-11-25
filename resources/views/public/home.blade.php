@extends('layouts.public')

@section('title', 'MyTournament — Your Arena. Your Tournament.')

@section('content')
    <!-- HERO SECTION: Gaming Esports Competitive Experience -->
    <section class="relative overflow-hidden bg-gradient-to-b from-[#0A1020] via-[#111C32] to-[#0A1020] border-b border-[#1E2D4A] py-16 sm:py-24 lg:py-28">
        <!-- Background Grid & Arena Glow -->
        <div class="absolute inset-0 bg-[radial-gradient(#38BDF8_1px,transparent_1px)] [background-size:24px_24px] opacity-10"></div>
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[550px] h-[300px] bg-[#1769AA]/20 blur-[120px] pointer-events-none rounded-full"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left Column: Esports Messaging & CTAs -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-[#38BDF8]/40 bg-[#17243A]/90 shadow-sm backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-[#38BDF8] animate-ping"></span>
                        <span class="text-xs font-black uppercase tracking-widest text-[#38BDF8]">
                            Platform Turnamen Esports Modern
                        </span>
                    </div>

                    <h1 class="text-4xl sm:text-6xl lg:text-6xl font-black uppercase tracking-tight text-[#F8FAFC] leading-[1.08] font-sans">
                        YOUR ARENA.<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#38BDF8] via-[#3B82F6] to-[#60A5FA]">
                            YOUR TOURNAMENT.
                        </span>
                    </h1>

                    <p class="text-base sm:text-lg text-[#94A3B8] max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        Temukan kompetisi, bentuk tim, dan buktikan kemampuanmu di arena esports. Dukungan sistem single elimination bracket dan klasemen battle royale poin dalam satu platform.
                    </p>

                    <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-4">
                        <a href="{{ route('tournaments.index') }}"
                           class="mt-transition inline-flex items-center gap-2.5 rounded-xl bg-gradient-to-r from-[#1769AA] to-[#3B82F6] px-6 py-3.5 text-sm font-black uppercase tracking-wider text-white shadow-xl shadow-[#1769AA]/30 esports-border-glow hover:brightness-110 active:scale-[0.99]">
                            <i data-lucide="trophy" class="w-5 h-5 text-amber-300"></i>
                            <span>Jelajahi Turnamen</span>
                        </a>

                        <a href="#cara-kerja"
                           class="mt-transition inline-flex items-center gap-2 rounded-xl border border-[#1E2D4A] bg-[#111C32] px-5 py-3.5 text-sm font-bold uppercase tracking-wider text-[#F8FAFC] hover:bg-[#17243A] hover:border-[#38BDF8]/50">
                            <i data-lucide="play-circle" class="w-5 h-5 text-[#38BDF8]"></i>
                            <span>Lihat Cara Kerja</span>
                        </a>
                    </div>

                    <!-- Quick Highlights HUD -->
                    <div class="pt-6 grid grid-cols-3 gap-3 border-t border-[#1E2D4A]/80 max-w-lg mx-auto lg:mx-0">
                        <div class="p-2.5 rounded-xl bg-[#111C32]/60 border border-[#1E2D4A] text-center lg:text-left">
                            <span class="block text-lg font-black text-amber-400 font-mono">4</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#94A3B8]">Game Resmi</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-[#111C32]/60 border border-[#1E2D4A] text-center lg:text-left">
                            <span class="block text-lg font-black text-[#38BDF8] font-mono">QRIS</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#94A3B8]">Manual Verifikasi</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-[#111C32]/60 border border-[#1E2D4A] text-center lg:text-left">
                            <span class="block text-lg font-black text-emerald-400 font-mono">LIVE</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#94A3B8]">Bracket &amp; Skor</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Visual Esports Arena Card Display -->
                <div class="lg:col-span-5 relative">
                    <div class="relative rounded-3xl border border-[#1E2D4A] bg-gradient-to-br from-[#17243A] to-[#111C32] p-6 shadow-2xl overflow-hidden">
                        <!-- Top HUD Bar -->
                        <div class="flex items-center justify-between pb-4 border-b border-[#1E2D4A] text-xs font-bold text-[#94A3B8]">
                            <span class="flex items-center gap-1.5 text-[#38BDF8]">
                                <i data-lucide="shield" class="w-4 h-4"></i>
                                COMPETITIVE ARENA
                            </span>
                            <span class="px-2 py-0.5 rounded bg-emerald-950 text-emerald-400 border border-emerald-500/30 font-mono text-[10px]">
                                SYSTEM READY
                            </span>
                        </div>

                        <!-- Game Logos Grid Display -->
                        <div class="py-5 grid grid-cols-2 gap-3">
                            <div class="p-3.5 rounded-xl bg-[#0A1020] border border-[#1E2D4A] text-center hover:border-[#38BDF8] mt-transition">
                                <span class="text-2xl mb-1 block">⚔️</span>
                                <p class="text-xs font-black uppercase text-[#F8FAFC]">Mobile Legends</p>
                                <span class="text-[10px] font-bold text-[#38BDF8]">Bracket 5v5</span>
                            </div>

                            <div class="p-3.5 rounded-xl bg-[#0A1020] border border-[#1E2D4A] text-center hover:border-[#38BDF8] mt-transition">
                                <span class="text-2xl mb-1 block">🎯</span>
                                <p class="text-xs font-black uppercase text-[#F8FAFC]">Valorant</p>
                                <span class="text-[10px] font-bold text-[#38BDF8]">Bracket 5v5</span>
                            </div>

                            <div class="p-3.5 rounded-xl bg-[#0A1020] border border-[#1E2D4A] text-center hover:border-[#38BDF8] mt-transition">
                                <span class="text-2xl mb-1 block">🔥</span>
                                <p class="text-xs font-black uppercase text-[#F8FAFC]">Free Fire</p>
                                <span class="text-[10px] font-bold text-amber-400">Points 4v4</span>
                            </div>

                            <div class="p-3.5 rounded-xl bg-[#0A1020] border border-[#1E2D4A] text-center hover:border-[#38BDF8] mt-transition">
                                <span class="text-2xl mb-1 block">🎧</span>
                                <p class="text-xs font-black uppercase text-[#F8FAFC]">PUBG Mobile</p>
                                <span class="text-[10px] font-bold text-amber-400">Points 4v4</span>
                            </div>
                        </div>

                        <!-- Captain Experience Highlight Card -->
                        <div class="mt-2 p-4 rounded-xl bg-[#0A1020]/90 border border-[#38BDF8]/30 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-extrabold text-[#F8FAFC]">Punya Skuad Esports?</p>
                                <p class="text-[11px] text-[#94A3B8]">Daftar gratis sebagai Captain &amp; kelola pendaftaran tim.</p>
                            </div>
                            @guest
                                <a href="{{ route('register') }}"
                                   class="shrink-0 rounded-lg bg-[#38BDF8] hover:bg-[#3B82F6] text-[#0A1020] px-3 py-1.5 text-xs font-black uppercase tracking-wider mt-transition">
                                    Daftar
                                </a>
                            @else
                                <a href="{{ route('tournaments.index') }}"
                                   class="shrink-0 rounded-lg bg-[#1769AA] hover:bg-[#3B82F6] text-white px-3 py-1.5 text-xs font-bold uppercase tracking-wider mt-transition">
                                    Ikuti
                                </a>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: Supported Game Categories -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-black uppercase tracking-wider text-[#38BDF8]">Pilih Cabang Kompetisi</span>
                <h2 class="text-2xl sm:text-3xl font-black uppercase text-[#F8FAFC]">Game yang Didukung</h2>
            </div>
            <p class="text-xs text-[#94A3B8] max-w-sm">
                Setiap game memiliki sistem penghitungan skor otomatis sesuai aturan resminya.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse ($games as $game)
                @php
                    $isBracket = $game->scoring_type === 'bracket';
                    $badgeColor = $isBracket ? 'bg-[#1769AA]/30 text-[#38BDF8] border-[#38BDF8]/30' : 'bg-amber-950/30 text-amber-300 border-amber-500/30';
                    $iconEmoji = match($game->slug) {
                        'mobile-legends-bang-bang' => '⚔️',
                        'valorant' => '🎯',
                        'free-fire' => '🔥',
                        'pubg-mobile' => '🎧',
                        default => '🎮',
                    };
                @endphp
                <a href="{{ route('tournaments.index', ['game' => $game->slug]) }}"
                   class="mt-card-hover group relative flex flex-col justify-between rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-5 shadow-lg overflow-hidden">
                    <div class="flex items-start justify-between gap-2 mb-4">
                        <span class="text-3xl p-2 rounded-xl bg-[#111C32] border border-[#1E2D4A]">
                            {{ $iconEmoji }}
                        </span>
                        <span class="px-2.5 py-1 rounded text-[10px] font-black uppercase tracking-wider border {{ $badgeColor }}">
                            {{ $isBracket ? 'Single Elimination' : 'Point System' }}
                        </span>
                    </div>

                    <div>
                        <h3 class="text-base font-extrabold text-[#F8FAFC] group-hover:text-[#38BDF8] mt-transition">
                            {{ $game->name }}
                        </h3>
                        <p class="mt-1 text-xs text-[#94A3B8]">
                            Format: <strong class="text-[#F8FAFC]">{{ $game->team_size }} Pemain per Tim</strong>
                        </p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-[#1E2D4A] flex items-center justify-between text-xs text-[#38BDF8] font-bold">
                        <span>Lihat Turnamen</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 mt-transition"></i>
                    </div>
                </a>
            @empty
                <div class="col-span-4 p-8 text-center text-sm text-[#94A3B8] bg-[#17243A] rounded-2xl border border-[#1E2D4A]">
                    Data game sedang dimuat...
                </div>
            @endforelse
        </div>
    </section>

    <!-- SECTION: Featured Tournaments -->
    <section class="bg-[#111C32]/60 border-y border-[#1E2D4A] py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-black uppercase tracking-wider text-amber-400">Kompetisi Terkini</span>
                    <h2 class="text-2xl sm:text-3xl font-black uppercase text-[#F8FAFC]">Turnamen Unggulan</h2>
                </div>
                <a href="{{ route('tournaments.index') }}"
                   class="mt-transition inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-wider text-[#38BDF8] hover:text-[#F8FAFC]">
                    <span>Jelajahi Semua Turnamen</span>
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </a>
            </div>

            @if ($featuredTournaments->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($featuredTournaments as $tournament)
                        <x-tournament-card :tournament="$tournament" />
                    @endforeach
                </div>
            @else
                <!-- Authentic Esports Empty State -->
                <div class="rounded-2xl border border-dashed border-[#1E2D4A] bg-[#17243A]/60 p-10 sm:p-14 text-center">
                    <div class="h-16 w-16 mx-auto rounded-2xl bg-[#111C32] border border-[#1E2D4A] flex items-center justify-center text-[#38BDF8] mb-4">
                        <i data-lucide="trophy" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-lg font-black uppercase text-[#F8FAFC]">Belum Ada Turnamen yang Dibuka</h3>
                    <p class="mt-2 text-xs sm:text-sm text-[#94A3B8] max-w-md mx-auto leading-relaxed">
                        Organizer sedang menyiapkan turnamen terbaru. Jika Anda seorang Organizer, buat turnamen pertama Anda melalui Panel Organizer!
                    </p>
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('tournaments.index') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-[#1769AA] px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#3B82F6] mt-transition">
                            <i data-lucide="search" class="w-4 h-4"></i>
                            Katalog Turnamen
                        </a>
                        @auth
                            @if (auth()->user()->isOrganizer())
                                <a href="{{ route('organizer.dashboard') }}"
                                   class="inline-flex items-center gap-2 rounded-xl border border-[#1E2D4A] bg-[#111C32] px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-[#38BDF8] hover:bg-[#17243A] mt-transition">
                                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                                    Buat Turnamen Baru
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- SECTION: Cara Kerja (How It Works) -->
    <section id="cara-kerja" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-black uppercase tracking-wider text-[#38BDF8]">Panduan Pemain</span>
            <h2 class="text-2xl sm:text-4xl font-black uppercase text-[#F8FAFC] mt-1">Alur Kompetisi MyTournament</h2>
            <p class="text-xs sm:text-sm text-[#94A3B8] mt-2">
                4 langkah mudah untuk mulai berkompetisi dari pendaftaran hingga pengumuman juara.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative">
            <!-- Step 1 -->
            <div class="relative rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 flex flex-col justify-between">
                <div>
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#1769AA]/30 border border-[#38BDF8]/40 text-[#38BDF8] font-black text-sm font-mono mb-4">
                        01
                    </span>
                    <h3 class="text-base font-extrabold text-[#F8FAFC] mb-2">Daftar Akun Captain</h3>
                    <p class="text-xs text-[#94A3B8] leading-relaxed">
                        Buat akun Captain dalam hitungan detik. Cukup isi nama, email, dan nomor WhatsApp aktif.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-[#1E2D4A] text-[11px] font-bold text-[#38BDF8]">
                    Akses Langsung Tanpa Admin
                </div>
            </div>

            <!-- Step 2 -->
            <div class="relative rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 flex flex-col justify-between">
                <div>
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#1769AA]/30 border border-[#38BDF8]/40 text-[#38BDF8] font-black text-sm font-mono mb-4">
                        02
                    </span>
                    <h3 class="text-base font-extrabold text-[#F8FAFC] mb-2">Daftarkan Tim &amp; Skuad</h3>
                    <p class="text-xs text-[#94A3B8] leading-relaxed">
                        Pilih turnamen open, masukkan nama tim, tag, nomor kontak, serta daftar susunan roster pemain.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-[#1E2D4A] text-[11px] font-bold text-[#38BDF8]">
                    Invoice Otomatis Terbit
                </div>
            </div>

            <!-- Step 3 -->
            <div class="relative rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 flex flex-col justify-between">
                <div>
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#1769AA]/30 border border-[#38BDF8]/40 text-[#38BDF8] font-black text-sm font-mono mb-4">
                        03
                    </span>
                    <h3 class="text-base font-extrabold text-[#F8FAFC] mb-2">Bayar QRIS &amp; Verifikasi</h3>
                    <p class="text-xs text-[#94A3B8] leading-relaxed">
                        Scan QRIS panitia, upload bukti transfer di menu Status Pembayaran, lalu pantau verifikasi dari Organizer.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-[#1E2D4A] text-[11px] font-bold text-[#38BDF8]">
                    Slot Terkunci Aman
                </div>
            </div>

            <!-- Step 4 -->
            <div class="relative rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 flex flex-col justify-between">
                <div>
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#1769AA]/30 border border-[#38BDF8]/40 text-[#38BDF8] font-black text-sm font-mono mb-4">
                        04
                    </span>
                    <h3 class="text-base font-extrabold text-[#F8FAFC] mb-2">Bertanding &amp; Pantau Skor</h3>
                    <p class="text-xs text-[#94A3B8] leading-relaxed">
                        Lihat bracket pertandingan atau klasemen poin secara live di halaman detail turnamen hingga babak final.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-[#1E2D4A] text-[11px] font-bold text-[#38BDF8]">
                    Live Bracket &amp; Standings
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: Latest Announcements (if available) -->
    @if ($latestAnnouncements->isNotEmpty())
        <section class="bg-[#111C32]/60 border-t border-[#1E2D4A] py-14">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <span class="text-xs font-black uppercase tracking-wider text-purple-400">Info Resmi</span>
                        <h2 class="text-xl sm:text-2xl font-black uppercase text-[#F8FAFC]">Pengumuman Penyelenggara</h2>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach ($latestAnnouncements as $announcement)
                        <div class="rounded-xl border border-[#1E2D4A] bg-[#17243A] p-5 shadow-sm space-y-2">
                            <div class="flex items-center justify-between text-[11px] text-[#94A3B8]">
                                <span class="font-bold text-[#38BDF8] truncate max-w-[150px]">
                                    {{ $announcement->tournament?->title ?? 'Turnamen' }}
                                </span>
                                <span>{{ $announcement->published_at ? $announcement->published_at->format('d M Y') : '' }}</span>
                            </div>
                            <h3 class="text-sm font-bold text-[#F8FAFC]">{{ $announcement->title }}</h3>
                            <p class="text-xs text-[#94A3B8] line-clamp-3 leading-relaxed">{{ $announcement->content }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- SECTION: Arena CTA -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="rounded-3xl border border-[#38BDF8]/30 bg-gradient-to-r from-[#17243A] via-[#111C32] to-[#0A1020] p-8 sm:p-12 text-center relative overflow-hidden esports-glow">
            <div class="max-w-2xl mx-auto space-y-4">
                <span class="inline-block text-xs font-black uppercase tracking-widest text-[#38BDF8]">
                    Arena Kompetisi Menunggumu
                </span>
                <h2 class="text-2xl sm:text-4xl font-black uppercase text-[#F8FAFC] leading-tight">
                    Siap Membuktikan Kemampuan Skuad Kamu?
                </h2>
                <p class="text-xs sm:text-sm text-[#94A3B8] leading-relaxed">
                    Daftar turnamen terbuka sekarang, raih prize pool, dan buktikan tim kamu menjadi yang terbaik di MyTournament.
                </p>
                <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('tournaments.index') }}"
                       class="mt-transition inline-flex items-center gap-2 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-6 py-3 text-xs font-black uppercase tracking-wider text-white shadow-lg shadow-[#1769AA]/40">
                        <i data-lucide="trophy" class="w-4 h-4 text-amber-300"></i>
                        <span>Lihat Semua Turnamen</span>
                    </a>
                    @guest
                        <a href="{{ route('register') }}"
                           class="mt-transition inline-flex items-center gap-2 rounded-xl border border-[#1E2D4A] bg-[#111C32] px-6 py-3 text-xs font-bold uppercase tracking-wider text-[#F8FAFC] hover:bg-[#17243A]">
                            <i data-lucide="user-plus" class="w-4 h-4 text-[#38BDF8]"></i>
                            <span>Daftar Captain Sekarang</span>
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>
@endsection
