@extends('layouts.public')

@section('title', $tournament->title . ' — MyTournament')

@php
    $isBracket = $tournament->game?->scoring_type === 'bracket';
    $statusClasses = match($tournament->status) {
        'upcoming' => 'bg-blue-50 text-blue-700 border-blue-200',
        'ongoing' => 'bg-blue-50 text-blue-700 border-blue-200',
        'finished' => 'bg-purple-50 text-purple-700 border-purple-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };

    $statusLabel = match($tournament->status) {
        'upcoming' => 'Upcoming',
        'ongoing' => 'Sedang Berlangsung',
        'finished' => 'Turnamen Selesai',
        default => ucfirst($tournament->status),
    };

    $gameLogos = [
        'mobile-legends-bang-bang' => 'images/games/mlbb.jpg',
        'valorant' => 'images/games/valorant.jpg',
        'free-fire' => 'images/games/freefire.jpg',
        'pubg-mobile' => 'images/games/pubgm.jpg',
    ];
    $gameLogo = $tournament->game ? ($gameLogos[$tournament->game->slug] ?? null) : null;
    $registrationOpen = $tournament->registration_status === 'open'
        && $tournament->status === 'upcoming'
        && $tournament->remaining_slots > 0
        && (! $tournament->open_registration_at || now()->gte($tournament->open_registration_at))
        && (! $tournament->close_registration_at || now()->lt($tournament->close_registration_at));
@endphp

@section('content')
    <!-- Tournament Hero Banner (Navy Contrast) -->
    <div class="bg-gradient-to-r from-[#0A192F] via-[#0F2A56] to-[#0A192F] text-white py-10 lg:py-14 border-b border-[#0F2A56]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <div class="flex items-center gap-2 text-xs font-bold text-slate-400 mb-6">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                <a href="{{ route('tournaments.index') }}" class="hover:text-white">Turnamen</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                <span class="text-white truncate max-w-xs">{{ $tournament->title }}</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Poster Banner Column -->
                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-white/20 bg-white/10 overflow-hidden shadow-2xl relative">
                        @if ($tournament->poster_path && file_exists(public_path('storage/' . $tournament->poster_path)))
                            <img src="{{ asset('storage/' . $tournament->poster_path) }}"
                                 alt="{{ $tournament->title }}"
                                 class="w-full h-64 sm:h-72 object-cover">
                        @else
                            <div class="w-full h-64 sm:h-72 bg-gradient-to-br from-[#0A192F] via-[#0F2A56] to-[#1769AA] flex flex-col items-center justify-center p-6 text-center">
                                @if ($gameLogo && file_exists(public_path($gameLogo)))
                                    <div class="h-16 w-16 rounded-2xl overflow-hidden mb-3 shadow-xl border-2 border-white/20">
                                        <img src="{{ asset($gameLogo) }}" alt="{{ $tournament->game?->name }}" class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <span class="text-4xl mb-2">{{ $isBracket ? '⚔️' : '🔥' }}</span>
                                @endif
                                <span class="text-xs font-black uppercase tracking-widest text-[#38BDF8]">
                                    {{ $tournament->game?->name }}
                                </span>
                                <p class="text-base font-extrabold text-white mt-1">{{ $tournament->title }}</p>
                            </div>
                        @endif

                        <div class="p-3.5 bg-black/40 backdrop-blur-md border-t border-white/10 flex items-center justify-between text-xs">
                            <span class="text-slate-300">Penyelenggara:</span>
                            <span class="font-bold text-[#38BDF8]">{{ $tournament->organizer?->name ?? 'Organizer' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Info Column -->
                <div class="lg:col-span-7 space-y-5">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="px-3 py-1 rounded-lg text-xs font-extrabold uppercase tracking-wider border {{ $statusClasses }} bg-white">
                                Kompetisi: {{ $statusLabel }}
                            </span>
                            <span class="px-3 py-1 rounded-lg text-xs font-extrabold uppercase tracking-wider border {{ $tournament->registration_status === 'open' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-slate-200 bg-slate-100 text-slate-700' }} bg-white">
                                Pendaftaran: {{ ucfirst($tournament->registration_status) }}
                            </span>
                            <span class="px-3 py-1 rounded-lg text-xs font-extrabold uppercase tracking-wider bg-white/10 text-white border border-white/20">
                                {{ $isBracket ? 'Single Elimination' : 'Points Mode (Battle Royale)' }}
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-4xl font-black uppercase text-white tracking-tight leading-tight">
                            {{ $tournament->title }}
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-300 mt-1 flex items-center gap-1.5 font-medium">
                            <i data-lucide="gamepad-2" class="w-4 h-4 text-[#38BDF8]"></i>
                            <span>{{ $tournament->game?->name }} &bull; Format {{ $tournament->game?->team_size }} Pemain per Tim</span>
                        </p>
                    </div>

                    <!-- Key Metrics (Clean White Cards inside Hero) -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-[#111827]">
                        <div class="p-3.5 rounded-xl bg-white shadow-sm border border-slate-100">
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Prize Pool</span>
                            <span class="text-sm font-black text-amber-600 font-mono">
                                Rp {{ number_format($tournament->prize_pool, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-white shadow-sm border border-slate-100">
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Biaya Daftar</span>
                            <span class="text-sm font-black {{ $tournament->entry_fee > 0 ? 'text-[#111827]' : 'text-emerald-600' }} font-mono">
                                {{ $tournament->entry_fee > 0 ? 'Rp ' . number_format($tournament->entry_fee, 0, ',', '.') : 'GRATIS' }}
                            </span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-white shadow-sm border border-slate-100">
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Slot Sisa</span>
                            <span class="text-sm font-black text-[#1769AA] font-mono">
                                {{ $tournament->remaining_slots }} / {{ $tournament->max_slots }}
                            </span>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/20 bg-white p-4 text-[#111827] shadow-sm">
                        <h2 class="mb-3 text-[10px] font-extrabold uppercase tracking-wider text-[#1769AA]">Jadwal Turnamen</h2>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <div class="min-w-0 rounded-xl bg-slate-50 p-3">
                                <span class="mb-1 block text-[10px] font-bold uppercase text-slate-400">Pendaftaran Dibuka</span>
                                <time datetime="{{ $tournament->open_registration_at?->toIso8601String() }}" class="block text-xs font-extrabold text-[#111827]">
                                    {{ $tournament->open_registration_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Belum ditentukan' }}
                                </time>
                            </div>
                            <div class="min-w-0 rounded-xl bg-slate-50 p-3">
                                <span class="mb-1 block text-[10px] font-bold uppercase text-slate-400">Pendaftaran Ditutup</span>
                                <time datetime="{{ $tournament->close_registration_at?->toIso8601String() }}" class="block text-xs font-extrabold text-[#111827]">
                                    {{ $tournament->close_registration_at?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Belum ditentukan' }}
                                </time>
                            </div>
                            <div class="min-w-0 rounded-xl bg-slate-50 p-3">
                                <span class="mb-1 block text-[10px] font-bold uppercase text-slate-400">Turnamen Dimulai</span>
                                <time datetime="{{ $tournament->start_date?->toIso8601String() }}" class="block text-xs font-extrabold text-[#111827]">
                                    {{ $tournament->start_date?->locale('id')->translatedFormat('d F Y, H:i') ?? 'Belum ditentukan' }}
                                </time>
                            </div>
                        </div>
                    </div>

                    <!-- Action Banner -->
                    <div class="p-4 rounded-2xl bg-white/10 border border-white/20 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold text-white">Status Kompetisi</p>
                            <p class="text-xs text-slate-300">
                                @if ($registrationOpen)
                                    Tersedia <strong class="text-emerald-400">{{ $tournament->remaining_slots }} slot</strong> lagi. Daftarkan skuadmu sekarang!
                                @elseif ($tournament->remaining_slots <= 0)
                                    Slot turnamen telah penuh.
                                @else
                                    Status kompetisi: {{ $statusLabel }}. Pendaftaran {{ $tournament->registration_status === 'open' ? 'dibuka' : 'ditutup' }}.
                                @endif
                            </p>
                        </div>

                        <div>
                            @if ($registrationOpen)
                                @auth
                                    @if (auth()->user()->isCaptain())
                                        <a href="{{ route('tournaments.register.form',$tournament->id) }}" class="inline-flex rounded-xl bg-[#1769AA] px-5 py-2.5 text-xs font-black uppercase text-white">Daftarkan Tim</a>
                                    @else
                                        <a href="{{ route('organizer.dashboard') }}"
                                           class="inline-flex items-center gap-2 rounded-xl bg-white text-[#0A192F] px-4 py-2.5 text-xs font-bold uppercase">
                                            Panel Organizer
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}"
                                       class="mt-transition inline-flex items-center gap-2 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-5 py-2.5 text-xs font-black uppercase tracking-wider text-white shadow-lg">
                                        <i data-lucide="log-in" class="w-4 h-4"></i>
                                        <span>Masuk untuk Mendaftar</span>
                                    </a>
                                @endauth
                            @else
                                <span class="px-4 py-2 rounded-xl bg-white/10 border border-white/20 text-xs font-bold uppercase text-slate-300">
                                    Kompetisi {{ $statusLabel }} · Pendaftaran {{ $tournament->registration_status === 'open' ? 'dibuka' : 'ditutup' }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <a href="{{ $isBracket ? route('tournaments.bracket',$tournament->slug) : route('tournaments.standings',$tournament->slug) }}" class="inline-flex w-fit items-center gap-2 rounded-xl border border-white/20 bg-white px-5 py-3 text-xs font-black uppercase text-[#1769AA] shadow-sm transition hover:bg-blue-50">
                        <i data-lucide="{{ $isBracket ? 'trophy' : 'chart-no-axes-combined' }}" class="h-4 w-4"></i>
                        {{ $isBracket ? 'Lihat Live Bracket' : 'Lihat Live Standings' }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid (Clean Light Background) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left (8 cols): Description & Competition Live View -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Description Card -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#111827] flex items-center gap-2 mb-3">
                        <i data-lucide="file-text" class="w-4 h-4 text-[#1769AA]"></i>
                        <span>Deskripsi &amp; Aturan Turnamen</span>
                    </h2>
                    <div class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                        {{ $tournament->description ?: 'Penyelenggara belum menambahkan deskripsi khusus.' }}
                    </div>
                </div>

            </div>

            <!-- Right (4 cols): Payment Info & Registered Teams -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Payment Notes & QRIS Card -->
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#111827] flex items-center gap-1.5">
                        <i data-lucide="qr-code" class="w-4 h-4 text-[#1769AA]"></i>
                        <span>Informasi Pembayaran</span>
                    </h3>

                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-2">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Biaya Pendaftaran:</span>
                            <span class="font-black text-[#111827] font-mono">
                                {{ $tournament->entry_fee > 0 ? 'Rp ' . number_format($tournament->entry_fee, 0, ',', '.') : 'Gratis' }}
                            </span>
                        </div>
                    </div>
                    @if (filled($tournament->payment_notes))
                        <div class="rounded-xl border border-slate-200 p-3 text-[11px] text-slate-600 whitespace-pre-line">
                            <strong class="text-[#111827] block mb-1">Catatan Pembayaran</strong>{{ $tournament->payment_notes }}
                        </div>
                    @endif
                </div>

                <!-- Registered Teams Card -->
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#111827] flex items-center gap-1.5">
                            <i data-lucide="users" class="w-4 h-4 text-[#1769AA]"></i>
                            <span>Tim Terdaftar</span>
                        </h3>
                        <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-slate-100 text-slate-700">
                            {{ $tournament->teams->count() }} Tim
                        </span>
                    </div>

                    @if ($tournament->teams->isNotEmpty())
                        <div class="space-y-2 max-h-60 overflow-y-auto">
                            @foreach ($tournament->teams as $team)
                                @php
                                    $regStatus = $team->registration?->status ?? 'unpaid';
                                    $regBadge = match($regStatus) {
                                        'verified' => ['text' => 'Terverifikasi', 'class' => 'text-emerald-700 bg-emerald-50 border-emerald-200'],
                                        'pending' => ['text' => 'Pending', 'class' => 'text-amber-700 bg-amber-50 border-amber-200'],
                                        default => ['text' => 'Unpaid', 'class' => 'text-slate-600 bg-slate-100 border-slate-200'],
                                    };
                                @endphp
                                <div class="p-2.5 rounded-xl border border-slate-100 bg-slate-50 flex items-center justify-between gap-2 text-xs">
                                    <div class="truncate">
                                        <span class="font-extrabold text-[#111827]">{{ $team->name }}</span>
                                        <span class="text-[10px] text-[#1769AA] font-mono ml-1">[{{ $team->tag }}]</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase border {{ $regBadge['class'] }}">
                                        {{ $regBadge['text'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic text-center py-4">Belum ada tim yang mendaftar.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
