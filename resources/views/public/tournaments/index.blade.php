@extends('layouts.public')

@section('title', 'Katalog Turnamen Esports — MyTournament')

@section('content')
    <!-- Catalog Header Banner (Clean Navy Contrast) -->
    <div class="bg-gradient-to-r from-[#0A192F] via-[#0F2A56] to-[#0A192F] text-white py-12 border-b border-[#0F2A56]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#38BDF8]">
                    Kompetisi Resmi
                </span>
                <h1 class="text-3xl sm:text-4xl font-black uppercase tracking-tight text-white mt-1">
                    Katalog Turnamen Esports
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 mt-2 leading-relaxed">
                    Pilih turnamen terbuka untuk Mobile Legends, Valorant, Free Fire, dan PUBG Mobile. Daftarkan skuadmu sebelum slot habis!
                </p>
            </div>

            <!-- Search & Filter Controls (Golrox clean search & filter style) -->
            <form method="GET" action="{{ route('tournaments.index') }}" class="mt-8 grid grid-cols-1 sm:grid-cols-12 gap-3">
                <!-- Search input -->
                <div class="sm:col-span-5 relative">
                    <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama turnamen..."
                           class="w-full rounded-xl border border-white/20 bg-white/10 pl-10 pr-4 py-2.5 text-xs text-white placeholder:text-slate-400 focus:bg-white focus:text-[#111827] focus:placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#38BDF8]">
                </div>

                <!-- Game filter -->
                <div class="sm:col-span-3">
                    <select name="game"
                            class="w-full rounded-xl border border-white/20 bg-white/10 px-3.5 py-2.5 text-xs text-white focus:bg-white focus:text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#38BDF8]">
                        <option value="" class="text-slate-800">Semua Game</option>
                        @foreach ($games as $game)
                            <option value="{{ $game->slug }}" {{ request('game') === $game->slug ? 'selected' : '' }} class="text-slate-800">
                                {{ $game->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status filter -->
                <div class="sm:col-span-2">
                    <select name="competition_status"
                            class="w-full rounded-xl border border-white/20 bg-white/10 px-3.5 py-2.5 text-xs text-white focus:bg-white focus:text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#38BDF8]">
                        <option value="" class="text-slate-800">Semua Status Kompetisi</option>
                        <option value="upcoming" {{ request('competition_status') === 'upcoming' ? 'selected' : '' }} class="text-slate-800">Upcoming</option>
                        <option value="ongoing" {{ request('competition_status') === 'ongoing' ? 'selected' : '' }} class="text-slate-800">Ongoing</option>
                        <option value="finished" {{ request('competition_status') === 'finished' ? 'selected' : '' }} class="text-slate-800">Finished</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <select name="registration_status" class="w-full rounded-xl border border-white/20 bg-white/10 px-3.5 py-2.5 text-xs text-white focus:bg-white focus:text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#38BDF8]">
                        <option value="" class="text-slate-800">Semua Status Pendaftaran</option>
                        <option value="open" {{ request('registration_status') === 'open' ? 'selected' : '' }} class="text-slate-800">Open</option>
                        <option value="closed" {{ request('registration_status') === 'closed' ? 'selected' : '' }} class="text-slate-800">Closed</option>
                    </select>
                </div>

                <!-- Action Button -->
                <div class="sm:col-span-2 flex gap-2">
                    <button type="submit"
                            class="flex-1 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-4 py-2.5 text-xs font-black uppercase tracking-wider text-white mt-transition flex items-center justify-center gap-1.5 shadow-md">
                        <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                        <span>Filter</span>
                    </button>
                    @if (request()->hasAny(['search', 'game', 'competition_status', 'registration_status']))
                        <a href="{{ route('tournaments.index') }}"
                           class="rounded-xl border border-white/20 bg-white/10 px-3 py-2.5 text-xs font-bold text-slate-300 hover:text-white flex items-center justify-center"
                           title="Reset filter">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Tournaments Grid (Clean light background with white cards) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if ($tournaments->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($tournaments as $tournament)
                    <x-tournament-card :tournament="$tournament" />
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-10">
                {{ $tournaments->links() }}
            </div>
        @else
            <!-- Clean Empty State -->
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center max-w-lg mx-auto shadow-sm">
                <div class="h-14 w-14 rounded-2xl bg-slate-100 text-[#1769AA] flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="search-x" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#111827]">Tidak Ada Turnamen Ditemukan</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    Tidak ada turnamen yang cocok dengan filter pencarian Anda. Coba ganti kata kunci atau reset filter.
                </p>
                <div class="mt-5">
                    <a href="{{ route('tournaments.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-bold text-[#1769AA] hover:bg-slate-100 mt-transition">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        <span>Reset Semua Filter</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
