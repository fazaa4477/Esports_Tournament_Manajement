@extends('layouts.public')

@section('title', 'Akses Ditolak (403) — MyTournament')

@section('content')
    <div class="max-w-lg mx-auto px-4 sm:px-6 py-20 text-center">
        <div class="rounded-3xl border border-rose-500/30 bg-[#17243A] p-8 sm:p-10 shadow-2xl relative overflow-hidden">
            <div class="mx-auto h-16 w-16 rounded-2xl bg-rose-950/60 border border-rose-500/40 text-rose-400 flex items-center justify-center mb-4 shadow-lg shadow-rose-950/30">
                <i data-lucide="shield-alert" class="w-8 h-8"></i>
            </div>
            <span class="text-xs font-black uppercase tracking-widest text-rose-400">Error 403 &bull; Restricted Area</span>
            <h1 class="mt-2 text-2xl sm:text-3xl font-black uppercase text-[#F8FAFC]">Akses Ditolak</h1>
            <p class="mt-3 text-xs sm:text-sm text-[#94A3B8] leading-relaxed">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses atau izin untuk membuka halaman ini.' }}
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                @auth
                    @if (auth()->user()->isOrganizer())
                        <a href="{{ route('organizer.dashboard') }}"
                           class="mt-transition inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#1769AA] to-[#3B82F6] px-5 py-2.5 text-xs font-black uppercase tracking-wider text-white shadow-md shadow-[#1769AA]/40">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            <span>Kembali ke Panel Organizer</span>
                        </a>
                    @else
                        <a href="{{ route('captain.teams') }}"
                           class="mt-transition inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#1769AA] to-[#3B82F6] px-5 py-2.5 text-xs font-black uppercase tracking-wider text-white shadow-md shadow-[#1769AA]/40">
                            <i data-lucide="users" class="w-4 h-4"></i>
                            <span>Kembali ke Portal Tim</span>
                        </a>
                    @endif
                @endauth
                <a href="{{ route('home') }}"
                   class="mt-transition inline-flex items-center gap-2 rounded-xl border border-[#1E2D4A] bg-[#111C32] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#94A3B8] hover:text-[#F8FAFC] hover:bg-[#17243A]">
                    <i data-lucide="home" class="w-4 h-4"></i>
                    <span>Ke Beranda</span>
                </a>
            </div>
        </div>
    </div>
@endsection
