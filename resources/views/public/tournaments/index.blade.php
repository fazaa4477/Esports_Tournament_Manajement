@extends('layouts.public')

@section('title', 'Katalog Turnamen Esports — MyTournament')

@section('content')
    <div class="bg-gradient-to-b from-[#111C32] to-[#0A1020] border-b border-[#1E2D4A] py-10 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="text-xs font-black uppercase tracking-widest text-[#38BDF8]">
                    Kompetisi Resmi
                </span>
                <h1 class="text-3xl sm:text-5xl font-black uppercase text-[#F8FAFC] tracking-tight mt-1">
                    Katalog Turnamen Esports
                </h1>
                <p class="text-xs sm:text-sm text-[#94A3B8] mt-2">
                    Jelajahi kompetisi aktif dari Mobile Legends, Valorant, Free Fire, dan PUBG Mobile. Daftarkan tim kamu sebelum slot habis!
                </p>
            </div>

            <!-- Search & Filter Controls -->
            <form method="GET" action="{{ route('tournaments.index') }}" class="mt-8 grid grid-cols-1 sm:grid-cols-12 gap-3">
                <!-- Search input -->
                <div class="sm:col-span-5 relative">
                    <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-[#94A3B8]"></i>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama turnamen..."
                           class="w-full rounded-xl border border-[#1E2D4A] bg-[#17243A] pl-10 pr-4 py-2.5 text-xs text-[#F8FAFC] placeholder:text-[#94A3B8] focus:border-[#38BDF8] focus:outline-none focus:ring-1 focus:ring-[#38BDF8]">
                </div>

                <!-- Game filter -->
                <div class="sm:col-span-3">
                    <select name="game"
                            class="w-full rounded-xl border border-[#1E2D4A] bg-[#17243A] px-3.5 py-2.5 text-xs text-[#F8FAFC] focus:border-[#38BDF8] focus:outline-none focus:ring-1 focus:ring-[#38BDF8]">
                        <option value="">Semua Game</option>
                        @foreach ($games as $game)
                            <option value="{{ $game->slug }}" {{ request('game') === $game->slug ? 'selected' : '' }}>
                                {{ $game->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status filter -->
                <div class="sm:col-span-2">
                    <select name="status"
                            class="w-full rounded-xl border border-[#1E2D4A] bg-[#17243A] px-3.5 py-2.5 text-xs text-[#F8FAFC] focus:border-[#38BDF8] focus:outline-none focus:ring-1 focus:ring-[#38BDF8]">
                        <option value="">Semua Status</option>
                        <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                        <option value="ongoing" {{ request('status') === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                        <option value="finished" {{ request('status') === 'finished' ? 'selected' : '' }}>Finished</option>
                    </select>
                </div>

                <!-- Action Button -->
                <div class="sm:col-span-2 flex gap-2">
                    <button type="submit"
                            class="flex-1 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-4 py-2.5 text-xs font-black uppercase tracking-wider text-white mt-transition flex items-center justify-center gap-1.5 shadow-md">
                        <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                        <span>Filter</span>
                    </button>
                    @if (request()->hasAny(['search', 'game', 'status']))
                        <a href="{{ route('tournaments.index') }}"
                           class="rounded-xl border border-[#1E2D4A] bg-[#111C32] px-3 py-2.5 text-xs font-bold text-[#94A3B8] hover:text-[#F8FAFC] flex items-center justify-center"
                           title="Reset filter">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Tournaments Grid -->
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
            <!-- Empty State -->
            <div class="rounded-2xl border border-dashed border-[#1E2D4A] bg-[#17243A]/60 p-12 text-center max-w-xl mx-auto">
                <div class="h-14 w-14 rounded-2xl bg-[#111C32] border border-[#1E2D4A] text-[#38BDF8] flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="search-x" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#F8FAFC]">Tidak Ada Turnamen Ditemukan</h3>
                <p class="text-xs text-[#94A3B8] mt-1.5 leading-relaxed">
                    Tidak ada turnamen yang cocok dengan kriteria pencarian Anda. Coba ganti kata kunci atau reset filter.
                </p>
                <div class="mt-5">
                    <a href="{{ route('tournaments.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-[#111C32] border border-[#1E2D4A] px-4 py-2 text-xs font-bold text-[#38BDF8] hover:bg-[#17243A] mt-transition">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        <span>Reset Semua Filter</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
