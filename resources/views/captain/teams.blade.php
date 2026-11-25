@extends('layouts.public')

@section('title', 'Tim & Pendaftaran Saya — MyTournament')

@section('content')
    @include('captain.partials.subnav', ['title' => 'Tim & Pendaftaran Turnamen'])

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @if ($teams->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($teams as $team)
                    @php
                        $reg = $team->registration;
                        $statusBadge = match($reg?->status) {
                            'verified' => ['text' => 'Terverifikasi', 'class' => 'bg-emerald-950/80 text-emerald-400 border-emerald-500/40'],
                            'pending' => ['text' => 'Menunggu Verifikasi', 'class' => 'bg-amber-950/80 text-amber-300 border-amber-500/40'],
                            'rejected' => ['text' => 'Pembayaran Ditolak', 'class' => 'bg-rose-950/80 text-rose-300 border-rose-500/40'],
                            default => ['text' => 'Belum Bayar', 'class' => 'bg-slate-800 text-slate-300 border-slate-600'],
                        };
                    @endphp
                    <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 shadow-xl flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <span class="text-[10px] font-black uppercase tracking-wider text-[#38BDF8]">
                                        {{ $team->tournament?->game?->name ?? 'Esports Game' }}
                                    </span>
                                    <h3 class="text-lg font-black uppercase text-[#F8FAFC]">
                                        {{ $team->name }} <span class="text-[#38BDF8] font-mono">[{{ $team->tag }}]</span>
                                    </h3>
                                    <p class="text-xs text-[#94A3B8] mt-0.5">
                                        Turnamen: <strong class="text-[#F8FAFC]">{{ $team->tournament?->title }}</strong>
                                    </p>
                                </div>
                                <span class="px-2.5 py-1 rounded text-[10px] font-extrabold uppercase border {{ $statusBadge['class'] }}">
                                    {{ $statusBadge['text'] }}
                                </span>
                            </div>

                            <!-- Team Details -->
                            <div class="mt-4 p-3.5 rounded-xl bg-[#111C32] border border-[#1E2D4A] text-xs space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-[#94A3B8]">Kontak Captain:</span>
                                    <span class="font-bold text-[#F8FAFC]">{{ $team->contact_phone }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-[#94A3B8]">Kode Invoice:</span>
                                    <span class="font-mono font-bold text-[#38BDF8]">{{ $reg?->invoice_code ?? '-' }}</span>
                                </div>
                                <div class="pt-2 border-t border-[#1E2D4A]">
                                    <span class="text-[#94A3B8] block mb-1">Roster Pemain:</span>
                                    <p class="text-[#F8FAFC] font-mono whitespace-pre-line text-[11px] bg-[#0A1020] p-2 rounded border border-[#1E2D4A]">{{ $team->roster }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Links -->
                        <div class="pt-2 flex items-center justify-between border-t border-[#1E2D4A] text-xs">
                            <a href="{{ route('tournaments.show', $team->tournament?->slug ?? '#') }}"
                               class="font-bold text-[#38BDF8] hover:underline flex items-center gap-1">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                <span>Lihat Turnamen</span>
                            </a>
                            <a href="{{ route('captain.payments') }}"
                               class="inline-flex items-center gap-1.5 rounded-lg bg-[#111C32] hover:bg-[#1769AA] px-3 py-1.5 text-xs font-bold text-[#F8FAFC] border border-[#1E2D4A] mt-transition">
                                <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
                                <span>Status Bayar</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="rounded-2xl border border-dashed border-[#1E2D4A] bg-[#17243A]/60 p-12 text-center max-w-lg mx-auto">
                <div class="h-14 w-14 rounded-2xl bg-[#111C32] border border-[#1E2D4A] text-[#38BDF8] flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="users" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#F8FAFC]">Belum Ada Tim Terdaftar</h3>
                <p class="text-xs text-[#94A3B8] mt-1.5 leading-relaxed">
                    Kamu belum mendaftarkan tim ke turnamen manapun. Cari turnamen yang sedang berstatus open dan mulai berkompetisi!
                </p>
                <div class="mt-5">
                    <a href="{{ route('tournaments.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#1769AA] to-[#3B82F6] px-5 py-2.5 text-xs font-black uppercase tracking-wider text-white shadow-md shadow-[#1769AA]/30">
                        <i data-lucide="trophy" class="w-4 h-4"></i>
                        <span>Cari Turnamen Sekarang</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
