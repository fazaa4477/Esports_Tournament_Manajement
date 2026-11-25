@extends('layouts.public')

@section('title', $tournament->title . ' — MyTournament')

@php
    $isBracket = $tournament->game?->scoring_type === 'bracket';
    $statusClasses = match($tournament->status) {
        'open' => 'bg-emerald-950/80 text-emerald-400 border-emerald-500/40',
        'ongoing' => 'bg-blue-950/80 text-blue-400 border-blue-500/40',
        'closed' => 'bg-slate-800 text-slate-300 border-slate-600',
        'finished' => 'bg-purple-950/80 text-purple-300 border-purple-500/40',
        default => 'bg-slate-800 text-slate-400 border-slate-700',
    };

    $statusLabel = match($tournament->status) {
        'open' => 'Pendaftaran Dibuka',
        'ongoing' => 'Sedang Berlangsung',
        'closed' => 'Pendaftaran Ditutup',
        'finished' => 'Turnamen Selesai',
        default => ucfirst($tournament->status),
    };
@endphp

@section('content')
    <!-- Tournament Hero Banner -->
    <div class="relative bg-gradient-to-b from-[#111C32] via-[#0A1020] to-[#0A1020] border-b border-[#1E2D4A] py-12 lg:py-16 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(#38BDF8_1px,transparent_1px)] [background-size:20px_20px] opacity-10"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Breadcrumbs -->
            <div class="flex items-center gap-2 text-xs font-bold text-[#94A3B8] mb-6">
                <a href="{{ route('home') }}" class="hover:text-[#38BDF8]">Beranda</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                <a href="{{ route('tournaments.index') }}" class="hover:text-[#38BDF8]">Turnamen</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                <span class="text-[#F8FAFC] truncate max-w-xs">{{ $tournament->title }}</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Poster Banner Column -->
                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] overflow-hidden shadow-2xl relative">
                        @if ($tournament->poster_path && file_exists(public_path('storage/' . $tournament->poster_path)))
                            <img src="{{ asset('storage/' . $tournament->poster_path) }}"
                                 alt="{{ $tournament->title }}"
                                 class="w-full h-72 sm:h-80 object-cover">
                        @else
                            <div class="w-full h-72 sm:h-80 bg-gradient-to-br from-[#111C32] via-[#17243A] to-[#0A1020] flex flex-col items-center justify-center p-6 text-center">
                                <div class="h-16 w-16 rounded-2xl bg-[#1769AA]/20 border border-[#38BDF8]/40 flex items-center justify-center text-[#38BDF8] mb-3">
                                    <i data-lucide="{{ $isBracket ? 'swords' : 'target' }}" class="w-8 h-8"></i>
                                </div>
                                <span class="text-xs font-black uppercase tracking-widest text-[#38BDF8]">
                                    {{ $tournament->game?->name }}
                                </span>
                                <p class="text-base font-extrabold text-[#F8FAFC] mt-1">{{ $tournament->title }}</p>
                            </div>
                        @endif

                        <div class="p-4 bg-[#111C32] border-t border-[#1E2D4A] flex items-center justify-between text-xs">
                            <span class="font-bold text-[#94A3B8]">Penyelenggara:</span>
                            <span class="font-extrabold text-[#38BDF8]">{{ $tournament->organizer?->name ?? 'Organizer' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Info & Key Data Column -->
                <div class="lg:col-span-7 space-y-6">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-black uppercase tracking-wider border {{ $statusClasses }}">
                                <span class="w-2 h-2 rounded-full {{ $tournament->status === 'open' ? 'bg-emerald-400 animate-ping' : 'bg-current' }}"></span>
                                {{ $statusLabel }}
                            </span>

                            <span class="px-3 py-1 rounded-md text-xs font-black uppercase tracking-wider border {{ $isBracket ? 'bg-[#1769AA]/30 text-[#38BDF8] border-[#38BDF8]/30' : 'bg-amber-950/30 text-amber-300 border-amber-500/30' }}">
                                {{ $isBracket ? 'Bracket Single Elimination' : 'Point System (Battle Royale)' }}
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-4xl font-black uppercase text-[#F8FAFC] tracking-tight leading-tight">
                            {{ $tournament->title }}
                        </h1>
                        <p class="text-sm font-bold text-[#38BDF8] mt-1 flex items-center gap-1.5">
                            <i data-lucide="gamepad-2" class="w-4 h-4"></i>
                            {{ $tournament->game?->name }} &bull; Format {{ $tournament->game?->team_size }} Pemain per Tim
                        </p>
                    </div>

                    <!-- Key Metrics Cards -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="p-3.5 rounded-xl bg-[#17243A] border border-[#1E2D4A]">
                            <span class="text-[10px] font-bold uppercase text-[#94A3B8] block">Prize Pool</span>
                            <span class="text-base font-black text-amber-400 font-mono">
                                Rp {{ number_format($tournament->prize_pool, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#17243A] border border-[#1E2D4A]">
                            <span class="text-[10px] font-bold uppercase text-[#94A3B8] block">Entry Fee</span>
                            <span class="text-base font-black {{ $tournament->entry_fee > 0 ? 'text-[#F8FAFC]' : 'text-emerald-400' }} font-mono">
                                {{ $tournament->entry_fee > 0 ? 'Rp ' . number_format($tournament->entry_fee, 0, ',', '.') : 'GRATIS' }}
                            </span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#17243A] border border-[#1E2D4A]">
                            <span class="text-[10px] font-bold uppercase text-[#94A3B8] block">Slot Tersisa</span>
                            <span class="text-base font-black text-[#38BDF8] font-mono">
                                {{ $tournament->remaining_slots }} / {{ $tournament->max_slots }}
                            </span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#17243A] border border-[#1E2D4A]">
                            <span class="text-[10px] font-bold uppercase text-[#94A3B8] block">Mulai</span>
                            <span class="text-xs font-black text-[#F8FAFC]">
                                {{ $tournament->start_date ? $tournament->start_date->format('d M Y') : 'TBA' }}
                            </span>
                        </div>
                    </div>

                    <!-- Action Box: Registration / Status -->
                    <div class="p-5 rounded-2xl border border-[#38BDF8]/40 bg-gradient-to-r from-[#17243A] to-[#111C32] shadow-xl flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-black uppercase text-[#F8FAFC]">Status Pendaftaran</p>
                            @if ($tournament->status === 'open' && $tournament->remaining_slots > 0)
                                <p class="text-xs text-[#94A3B8]">Tersedia <strong class="text-emerald-400">{{ $tournament->remaining_slots }} slot</strong> lagi untuk tim Anda.</p>
                            @elseif ($tournament->remaining_slots <= 0)
                                <p class="text-xs text-rose-400">Slot pendaftaran telah penuh!</p>
                            @else
                                <p class="text-xs text-[#94A3B8]">Turnamen ini berstatus {{ $statusLabel }}.</p>
                            @endif
                        </div>

                        <div>
                            @if ($tournament->status === 'open' && $tournament->remaining_slots > 0)
                                @auth
                                    @if (auth()->user()->isCaptain())
                                        <a href="{{ route('captain.teams') }}"
                                           class="mt-transition inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#1769AA] to-[#3B82F6] hover:brightness-110 px-6 py-3 text-xs font-black uppercase tracking-wider text-white shadow-lg shadow-[#1769AA]/40">
                                            <i data-lucide="user-plus" class="w-4 h-4 text-amber-300"></i>
                                            <span>Daftarkan Tim Saya</span>
                                        </a>
                                    @else
                                        <a href="{{ route('organizer.dashboard') }}"
                                           class="mt-transition inline-flex items-center gap-2 rounded-xl bg-[#111C32] border border-[#1E2D4A] px-5 py-3 text-xs font-bold uppercase text-[#38BDF8]">
                                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                            <span>Panel Organizer</span>
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}"
                                       class="mt-transition inline-flex items-center gap-2 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-6 py-3 text-xs font-black uppercase tracking-wider text-white shadow-lg">
                                        <i data-lucide="log-in" class="w-4 h-4"></i>
                                        <span>Masuk untuk Mendaftar</span>
                                    </a>
                                @endauth
                            @else
                                <button disabled class="rounded-xl border border-slate-700 bg-slate-800/80 px-6 py-3 text-xs font-bold uppercase text-slate-500 cursor-not-allowed">
                                    {{ $statusLabel }}
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tournament Content Sections: Description, Payment, Bracket/Standings, Teams -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left Main Area (8 cols): Description & Live Competition View -->
            <div class="lg:col-span-8 space-y-10">
                <!-- Description Section -->
                <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 sm:p-8">
                    <h2 class="text-lg font-black uppercase tracking-wider text-[#F8FAFC] flex items-center gap-2 mb-4">
                        <i data-lucide="file-text" class="w-5 h-5 text-[#38BDF8]"></i>
                        <span>Deskripsi &amp; Aturan Turnamen</span>
                    </h2>
                    <div class="prose prose-invert max-w-none text-xs sm:text-sm text-[#94A3B8] leading-relaxed whitespace-pre-line">
                        {{ $tournament->description ?: 'Penyelenggara belum menambahkan deskripsi khusus untuk turnamen ini.' }}
                    </div>
                </div>

                <!-- COMPETITION VIEW: Bracket or Points Standings -->
                <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 sm:p-8">
                    <div class="flex items-center justify-between pb-4 border-b border-[#1E2D4A] mb-6">
                        <div>
                            <span class="text-xs font-black uppercase tracking-wider text-[#38BDF8]">Live View</span>
                            <h2 class="text-lg sm:text-xl font-black uppercase text-[#F8FAFC]">
                                {{ $isBracket ? 'Bagan Pertandingan (Bracket)' : 'Klasemen Perolehan Poin' }}
                            </h2>
                        </div>
                        <span class="px-2.5 py-1 rounded bg-[#111C32] border border-[#1E2D4A] text-[10px] font-bold text-[#94A3B8]">
                            {{ $isBracket ? 'Single Elimination' : 'Points Mode' }}
                        </span>
                    </div>

                    @if ($isBracket)
                        <!-- Bracket Display -->
                        @if ($tournament->matches->isNotEmpty())
                            <div class="space-y-4">
                                @foreach ($tournament->matches as $match)
                                    <div class="p-4 rounded-xl border border-[#1E2D4A] bg-[#111C32] flex items-center justify-between gap-4">
                                        <div class="text-xs font-bold text-[#38BDF8] font-mono">
                                            {{ $match->round_name }} &bull; Match #{{ $match->match_number }}
                                        </div>
                                        <div class="flex items-center gap-4 text-xs font-extrabold text-[#F8FAFC]">
                                            <span class="{{ $match->winner_team_id === $match->team_a_id ? 'text-emerald-400' : '' }}">
                                                {{ $match->teamA?->name ?? 'TBA' }} ({{ $match->score_a }})
                                            </span>
                                            <span class="text-[#94A3B8]">VS</span>
                                            <span class="{{ $match->winner_team_id === $match->team_b_id ? 'text-emerald-400' : '' }}">
                                                {{ $match->teamB?->name ?? 'TBA' }} ({{ $match->score_b }})
                                            </span>
                                        </div>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $match->status === 'completed' ? 'bg-emerald-950 text-emerald-400' : 'bg-slate-800 text-slate-300' }}">
                                            {{ $match->status }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-8 text-center rounded-xl bg-[#111C32] border border-[#1E2D4A] text-xs text-[#94A3B8]">
                                <i data-lucide="swords" class="w-8 h-8 mx-auto text-[#38BDF8] mb-2 opacity-60"></i>
                                <p class="font-bold text-[#F8FAFC]">Bagan Pertandingan Belum Digenerate</p>
                                <p class="mt-1">Pertandingan akan disusun oleh Organizer setelah pendaftaran turnamen ditutup.</p>
                            </div>
                        @endif
                    @else
                        <!-- Points Standings Display -->
                        @if ($tournament->roundScores->isNotEmpty())
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-[#111C32] text-[#94A3B8] uppercase text-[10px] font-black">
                                        <tr>
                                            <th class="p-3">Rank</th>
                                            <th class="p-3">Tim</th>
                                            <th class="p-3 text-center">Placement</th>
                                            <th class="p-3 text-center">Kills</th>
                                            <th class="p-3 text-right">Total Poin</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#1E2D4A]">
                                        @foreach ($tournament->roundScores as $index => $score)
                                            <tr class="hover:bg-[#111C32]/50">
                                                <td class="p-3 font-bold text-[#38BDF8] font-mono">#{{ $index + 1 }}</td>
                                                <td class="p-3 font-bold text-[#F8FAFC]">{{ $score->team?->name }}</td>
                                                <td class="p-3 text-center text-[#94A3B8] font-mono">{{ $score->placement_points }}</td>
                                                <td class="p-3 text-center text-[#94A3B8] font-mono">{{ $score->kill_points }}</td>
                                                <td class="p-3 text-right font-black text-amber-400 font-mono">{{ $score->total_round_points }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-8 text-center rounded-xl bg-[#111C32] border border-[#1E2D4A] text-xs text-[#94A3B8]">
                                <i data-lucide="target" class="w-8 h-8 mx-auto text-amber-400 mb-2 opacity-60"></i>
                                <p class="font-bold text-[#F8FAFC]">Klasemen Skor Belum Tersedia</p>
                                <p class="mt-1">Poin ronde akan diperbarui oleh Organizer saat kompetisi berlangsung.</p>
                            </div>
                        @endif
                    @endif
                </div>

                <!-- Announcements Section -->
                @if ($tournament->announcements->isNotEmpty())
                    <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 sm:p-8 space-y-4">
                        <h2 class="text-base font-black uppercase text-[#F8FAFC] flex items-center gap-2">
                            <i data-lucide="megaphone" class="w-5 h-5 text-purple-400"></i>
                            <span>Pengumuman Khusus Turnamen</span>
                        </h2>
                        <div class="space-y-3">
                            @foreach ($tournament->announcements as $announcement)
                                <div class="p-4 rounded-xl border border-[#1E2D4A] bg-[#111C32] space-y-1">
                                    <div class="flex items-center justify-between text-[11px] text-[#94A3B8]">
                                        <span class="font-bold text-[#F8FAFC]">{{ $announcement->title }}</span>
                                        <span>{{ $announcement->published_at?->format('d M Y H:i') }}</span>
                                    </div>
                                    <p class="text-xs text-[#94A3B8] leading-relaxed">{{ $announcement->content }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Sidebar Area (4 cols): Payment Notes, QRIS & Registered Teams -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Payment Information & QRIS Preview -->
                <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 space-y-4">
                    <h3 class="text-sm font-black uppercase tracking-wider text-[#F8FAFC] flex items-center gap-2">
                        <i data-lucide="qr-code" class="w-4 h-4 text-[#38BDF8]"></i>
                        <span>Informasi Pembayaran</span>
                    </h3>

                    <div class="p-3 rounded-xl bg-[#111C32] border border-[#1E2D4A] text-xs space-y-2">
                        <div class="flex justify-between">
                            <span class="text-[#94A3B8]">Biaya Pendaftaran:</span>
                            <span class="font-extrabold text-[#F8FAFC] font-mono">
                                {{ $tournament->entry_fee > 0 ? 'Rp ' . number_format($tournament->entry_fee, 0, ',', '.') : 'Gratis' }}
                            </span>
                        </div>
                        @if ($tournament->payment_notes)
                            <div class="pt-2 border-t border-[#1E2D4A] text-[11px] text-[#94A3B8]">
                                <strong class="text-[#F8FAFC] block mb-1">Catatan Penyelenggara:</strong>
                                {{ $tournament->payment_notes }}
                            </div>
                        @endif
                    </div>

                    @if ($tournament->qris_path && file_exists(public_path('storage/' . $tournament->qris_path)))
                        <div class="text-center p-3 rounded-xl bg-white text-slate-900 border border-slate-200">
                            <p class="text-[10px] font-bold uppercase mb-2 tracking-wider text-slate-600">Scan QRIS Penyelenggara</p>
                            <img src="{{ asset('storage/' . $tournament->qris_path) }}"
                                 alt="QRIS Pembayaran"
                                 class="mx-auto max-h-48 rounded object-contain">
                        </div>
                    @endif
                </div>

                <!-- Registered Teams List -->
                <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-black uppercase tracking-wider text-[#F8FAFC] flex items-center gap-2">
                            <i data-lucide="users" class="w-4 h-4 text-[#38BDF8]"></i>
                            <span>Tim Terdaftar</span>
                        </h3>
                        <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-[#111C32] text-[#38BDF8] border border-[#1E2D4A]">
                            {{ $tournament->teams->count() }} Tim
                        </span>
                    </div>

                    @if ($tournament->teams->isNotEmpty())
                        <div class="space-y-2">
                            @foreach ($tournament->teams as $team)
                                @php
                                    $regStatus = $team->registration?->status ?? 'unpaid';
                                    $regBadge = match($regStatus) {
                                        'verified' => ['text' => 'Terverifikasi', 'class' => 'text-emerald-400 bg-emerald-950/60 border-emerald-500/30'],
                                        'pending' => ['text' => 'Pending', 'class' => 'text-amber-400 bg-amber-950/60 border-amber-500/30'],
                                        default => ['text' => 'Belum Bayar', 'class' => 'text-slate-400 bg-slate-800 border-slate-700'],
                                    };
                                @endphp
                                <div class="p-2.5 rounded-xl bg-[#111C32] border border-[#1E2D4A] flex items-center justify-between gap-2 text-xs">
                                    <div class="truncate">
                                        <span class="font-extrabold text-[#F8FAFC]">{{ $team->name }}</span>
                                        <span class="text-[10px] text-[#38BDF8] font-mono ml-1">[{{ $team->tag }}]</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase border {{ $regBadge['class'] }}">
                                        {{ $regBadge['text'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-[#94A3B8] italic text-center py-4">Belum ada tim yang mendaftar.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
