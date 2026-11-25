@extends('layouts.organizer')

@section('title', 'Dashboard Organizer — MyTournament')
@section('page_title', 'Dashboard Overview')

@section('content')
    <div class="space-y-8">
        <!-- Welcome Card -->
        <div class="rounded-2xl border border-[#1E2D4A] bg-gradient-to-r from-[#17243A] via-[#111C32] to-[#0A1020] p-6 shadow-xl relative overflow-hidden">
            <div class="relative z-10 max-w-2xl space-y-2">
                <span class="text-xs font-black uppercase tracking-widest text-[#38BDF8]">
                    Panel Kontrol Penyelenggara
                </span>
                <h2 class="text-xl sm:text-2xl font-black uppercase text-[#F8FAFC]">
                    Selamat Datang, {{ $user->name }}
                </h2>
                <p class="text-xs text-[#94A3B8] leading-relaxed">
                    Kelola seluruh kompetisi turnamen, verifikasi pembayaran invoice QRIS dari tim, atur jadwal pertandingan, dan pantau bracket secara langsung dari panel ini.
                </p>
            </div>
        </div>

        <!-- Real Database Metrics Grid (No fake stats) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Tournaments -->
            <div class="p-5 rounded-2xl border border-[#1E2D4A] bg-[#17243A] shadow-lg flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-[#94A3B8] block">Total Turnamen</span>
                    <span class="text-2xl font-black text-[#F8FAFC] font-mono mt-1 block">
                        {{ $totalTournaments }}
                    </span>
                    <span class="text-[10px] text-[#38BDF8] font-bold">Dibuat oleh akun Anda</span>
                </div>
                <div class="h-12 w-12 rounded-xl bg-[#111C32] border border-[#1E2D4A] flex items-center justify-center text-[#38BDF8]">
                    <i data-lucide="trophy" class="w-6 h-6"></i>
                </div>
            </div>

            <!-- Active Tournaments -->
            <div class="p-5 rounded-2xl border border-[#1E2D4A] bg-[#17243A] shadow-lg flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-[#94A3B8] block">Turnamen Aktif</span>
                    <span class="text-2xl font-black text-emerald-400 font-mono mt-1 block">
                        {{ $activeTournaments }}
                    </span>
                    <span class="text-[10px] text-emerald-400 font-bold">Status Open / Ongoing</span>
                </div>
                <div class="h-12 w-12 rounded-xl bg-[#111C32] border border-[#1E2D4A] flex items-center justify-center text-emerald-400">
                    <i data-lucide="flame" class="w-6 h-6"></i>
                </div>
            </div>

            <!-- Pending Payments -->
            <div class="p-5 rounded-2xl border border-[#1E2D4A] bg-[#17243A] shadow-lg flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-[#94A3B8] block">Menunggu Verifikasi</span>
                    <span class="text-2xl font-black text-amber-400 font-mono mt-1 block">
                        {{ $pendingPayments }}
                    </span>
                    <span class="text-[10px] text-amber-400 font-bold">Perlu diproses panitia</span>
                </div>
                <div class="h-12 w-12 rounded-xl bg-[#111C32] border border-[#1E2D4A] flex items-center justify-center text-amber-400">
                    <i data-lucide="clock" class="w-6 h-6"></i>
                </div>
            </div>

            <!-- Verified Teams -->
            <div class="p-5 rounded-2xl border border-[#1E2D4A] bg-[#17243A] shadow-lg flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-[#94A3B8] block">Tim Terverifikasi</span>
                    <span class="text-2xl font-black text-cyan-400 font-mono mt-1 block">
                        {{ $verifiedTeams }}
                    </span>
                    <span class="text-[10px] text-cyan-400 font-bold">Slot terkunci aman</span>
                </div>
                <div class="h-12 w-12 rounded-xl bg-[#111C32] border border-[#1E2D4A] flex items-center justify-center text-cyan-400">
                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                </div>
            </div>
        </div>

        <!-- 2 Columns: Recent Tournaments & Recent Registrations -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Tournaments -->
            <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 shadow-xl space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[#1E2D4A]">
                    <h3 class="text-xs font-black uppercase tracking-wider text-[#F8FAFC] flex items-center gap-2">
                        <i data-lucide="trophy" class="w-4 h-4 text-amber-400"></i>
                        <span>Turnamen Terbaru Saya</span>
                    </h3>
                    <a href="{{ route('organizer.tournaments') }}" class="text-[11px] font-bold text-[#38BDF8] hover:underline">
                        Lihat Semua
                    </a>
                </div>

                @if ($recentTournaments->isNotEmpty())
                    <div class="space-y-3">
                        @foreach ($recentTournaments as $t)
                            <div class="p-3.5 rounded-xl bg-[#111C32] border border-[#1E2D4A] flex items-center justify-between gap-3 text-xs">
                                <div>
                                    <h4 class="font-bold text-[#F8FAFC]">{{ $t->title }}</h4>
                                    <p class="text-[11px] text-[#94A3B8]">{{ $t->game?->name }} &bull; Sisa Slot: {{ $t->remaining_slots }}/{{ $t->max_slots }}</p>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase border {{ $t->status === 'open' ? 'bg-emerald-950 text-emerald-400 border-emerald-500/30' : 'bg-slate-800 text-slate-300 border-slate-700' }}">
                                    {{ $t->status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-8 text-center text-xs text-[#94A3B8]">
                        <p class="font-bold text-[#F8FAFC]">Belum ada turnamen yang dibuat</p>
                        <p class="mt-1">Modul pembuatan turnamen lengkap akan diaktifkan pada Tahap 6.</p>
                    </div>
                @endif
            </div>

            <!-- Recent Registrations -->
            <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 shadow-xl space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[#1E2D4A]">
                    <h3 class="text-xs font-black uppercase tracking-wider text-[#F8FAFC] flex items-center gap-2">
                        <i data-lucide="receipt" class="w-4 h-4 text-emerald-400"></i>
                        <span>Pendaftaran &amp; Pembayaran Terbaru</span>
                    </h3>
                    <a href="{{ route('organizer.payments') }}" class="text-[11px] font-bold text-[#38BDF8] hover:underline">
                        Lihat Semua
                    </a>
                </div>

                @if ($recentRegistrations->isNotEmpty())
                    <div class="space-y-3">
                        @foreach ($recentRegistrations as $r)
                            @php
                                $rBadge = match($r->status) {
                                    'verified' => 'bg-emerald-950 text-emerald-400 border-emerald-500/30',
                                    'pending' => 'bg-amber-950 text-amber-300 border-amber-500/30',
                                    'rejected' => 'bg-rose-950 text-rose-300 border-rose-500/30',
                                    default => 'bg-slate-800 text-slate-300 border-slate-700',
                                };
                            @endphp
                            <div class="p-3.5 rounded-xl bg-[#111C32] border border-[#1E2D4A] flex items-center justify-between gap-3 text-xs">
                                <div>
                                    <span class="font-bold text-[#F8FAFC]">{{ $r->team?->name }}</span>
                                    <p class="text-[11px] text-[#94A3B8]">{{ $r->tournament?->title }} &bull; {{ $r->invoice_code }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase border {{ $rBadge }}">
                                        {{ $r->status }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-8 text-center text-xs text-[#94A3B8]">
                        <p class="font-bold text-[#F8FAFC]">Belum ada data registrasi masuk</p>
                        <p class="mt-1">Pendaftaran dari Captain akan muncul di sini secara real-time.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
