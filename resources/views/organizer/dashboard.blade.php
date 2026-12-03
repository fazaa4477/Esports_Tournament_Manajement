@extends('layouts.organizer')

@section('title', 'Dashboard Organizer — MyTournament')
@section('page_title', 'Dashboard Overview')

@section('content')
    <div class="space-y-8">
        <!-- Welcome Banner (Golrox Style Curved Navy Container) -->
        <div class="rounded-3xl bg-gradient-to-r from-[#0A192F] via-[#0F2A56] to-[#0A192F] p-6 sm:p-8 text-white shadow-md relative overflow-hidden">
            <div class="relative z-10 max-w-2xl space-y-2">
                <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#38BDF8]">
                    Panel Kontrol Penyelenggara
                </span>
                <h2 class="text-xl sm:text-2xl font-black uppercase text-white">
                    Selamat Datang, {{ $user->name }}
                </h2>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Kelola seluruh kompetisi esports, verifikasi pembayaran invoice QRIS dari tim peserta, kelola jadwal pertandingan, dan pantau bracket secara langsung dari panel ini.
                </p>
            </div>
        </div>

        <!-- Real Database Metrics Grid (Clean White Cards) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Tournaments -->
            <div class="p-5 rounded-2xl border border-slate-200 bg-white shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Total Turnamen</span>
                    <span class="text-2xl font-black text-[#111827] font-mono mt-1 block">
                        {{ $totalTournaments }}
                    </span>
                    <span class="text-[10px] text-[#1769AA] font-bold">Dibuat oleh akun Anda</span>
                </div>
                <div class="h-12 w-12 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[#1769AA]">
                    <i data-lucide="trophy" class="w-6 h-6"></i>
                </div>
            </div>

            <!-- Active Tournaments -->
            <div class="p-5 rounded-2xl border border-slate-200 bg-white shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Turnamen Aktif</span>
                    <span class="text-2xl font-black text-emerald-600 font-mono mt-1 block">
                        {{ $activeTournaments }}
                    </span>
                    <span class="text-[10px] text-emerald-600 font-bold">Open / Ongoing</span>
                </div>
                <div class="h-12 w-12 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                    <i data-lucide="flame" class="w-6 h-6"></i>
                </div>
            </div>

            <!-- Pending Payments -->
            <div class="p-5 rounded-2xl border border-slate-200 bg-white shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Pending Invoice</span>
                    <span class="text-2xl font-black text-amber-600 font-mono mt-1 block">
                        {{ $pendingPayments }}
                    </span>
                    <span class="text-[10px] text-amber-600 font-bold">Perlu diverifikasi</span>
                </div>
                <div class="h-12 w-12 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600">
                    <i data-lucide="clock" class="w-6 h-6"></i>
                </div>
            </div>

            <!-- Verified Teams -->
            <div class="p-5 rounded-2xl border border-slate-200 bg-white shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Tim Terverifikasi</span>
                    <span class="text-2xl font-black text-[#1769AA] font-mono mt-1 block">
                        {{ $verifiedTeams }}
                    </span>
                    <span class="text-[10px] text-cyan-600 font-bold">Slot terkunci aman</span>
                </div>
                <div class="h-12 w-12 rounded-2xl bg-sky-50 border border-sky-100 flex items-center justify-center text-[#1769AA]">
                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                </div>
            </div>
        </div>

        <!-- 2 Columns: Recent Tournaments & Recent Registrations -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Tournaments -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-xs font-black uppercase tracking-wider text-[#111827] flex items-center gap-2">
                        <i data-lucide="trophy" class="w-4 h-4 text-amber-500"></i>
                        <span>Turnamen Terbaru Saya</span>
                    </h3>
                    <a href="{{ route('organizer.tournaments') }}" class="text-[11px] font-bold text-[#1769AA] hover:underline">
                        Lihat Semua
                    </a>
                </div>

                @if ($recentTournaments->isNotEmpty())
                    <div class="space-y-3">
                        @foreach ($recentTournaments as $t)
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-3 text-xs">
                                <div>
                                    <h4 class="font-bold text-[#111827]">{{ $t->title }}</h4>
                                    <p class="text-[11px] text-slate-500">{{ $t->game?->name }} &bull; Sisa Slot: {{ $t->remaining_slots }}/{{ $t->max_slots }}</p>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase border {{ $t->status === 'upcoming' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                    Kompetisi {{ $t->status }}
                                </span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase border {{ $t->registration_status === 'open' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                    Pendaftaran {{ $t->registration_status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-8 text-center text-xs text-slate-400">
                        <p class="font-bold text-[#111827]">Belum ada turnamen yang dibuat</p>
                        <p class="mt-1">Buat turnamen untuk mulai menerima pendaftaran dan mengelola kompetisi Anda.</p>
                    </div>
                @endif
            </div>

            <!-- Recent Registrations -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-xs font-black uppercase tracking-wider text-[#111827] flex items-center gap-2">
                        <i data-lucide="receipt" class="w-4 h-4 text-emerald-600"></i>
                        <span>Pendaftaran &amp; Pembayaran Terbaru</span>
                    </h3>
                    <a href="{{ route('organizer.payments') }}" class="text-[11px] font-bold text-[#1769AA] hover:underline">
                        Lihat Semua
                    </a>
                </div>

                @if ($recentRegistrations->isNotEmpty())
                    <div class="space-y-3">
                        @foreach ($recentRegistrations as $r)
                            @php
                                $rBadge = match($r->status) {
                                    'verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                            @endphp
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-3 text-xs">
                                <div>
                                    <span class="font-bold text-[#111827]">{{ $r->team?->name }}</span>
                                    <p class="text-[11px] text-slate-500">{{ $r->tournament?->title }} &bull; {{ $r->invoice_code }}</p>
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
                    <div class="py-8 text-center text-xs text-slate-400">
                        <p class="font-bold text-[#111827]">Belum ada data registrasi masuk</p>
                        <p class="mt-1">Pendaftaran dari Captain akan muncul di sini secara real-time.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
