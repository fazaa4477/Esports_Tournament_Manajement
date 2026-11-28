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
                            'verified' => ['text' => 'Terverifikasi', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                            'pending' => ['text' => 'Menunggu Verifikasi', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                            'rejected' => ['text' => 'Ditolak', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
                            'expired' => ['text' => 'Kedaluwarsa', 'class' => 'bg-slate-100 text-slate-700 border-slate-300'],
                            default => ['text' => 'Belum Bayar', 'class' => 'bg-slate-100 text-slate-700 border-slate-200'],
                        };
                    @endphp
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <span class="text-[10px] font-black uppercase tracking-wider text-[#1769AA]">
                                        {{ $team->tournament?->game?->name ?? 'Esports Game' }}
                                    </span>
                                    <h3 class="text-base sm:text-lg font-black uppercase text-[#111827]">
                                        {{ $team->name }} <span class="text-[#1769AA] font-mono">[{{ $team->tag }}]</span>
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Turnamen: <strong class="text-[#111827]">{{ $team->tournament?->title }}</strong>
                                    </p>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold uppercase border {{ $statusBadge['class'] }}">
                                    {{ $statusBadge['text'] }}
                                </span>
                            </div>

                            <!-- Team Details Box -->
                            <div class="mt-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Kontak WhatsApp:</span>
                                    <span class="font-bold text-[#111827]">{{ $team->contact_phone }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Kode Invoice:</span>
                                    <span class="font-mono font-bold text-[#1769AA]">{{ $reg?->invoice_code ?? '-' }}</span>
                                </div>
                                <div class="pt-2 border-t border-slate-200">
                                    <span class="text-slate-500 block mb-1">Roster Skuad:</span>
                                    <p class="text-slate-800 font-mono whitespace-pre-line text-[11px] bg-white p-2.5 rounded-lg border border-slate-200">{{ $team->roster }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Links -->
                        <div class="pt-2 flex items-center justify-between border-t border-slate-100 text-xs">
                            <a href="{{ route('tournaments.show', $team->tournament?->slug ?? '#') }}"
                               class="font-bold text-[#1769AA] hover:underline flex items-center gap-1">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                <span>Lihat Halaman Turnamen</span>
                            </a>
                            <a href="{{ route('captain.payments') }}"
                               class="inline-flex items-center gap-1.5 rounded-xl bg-slate-100 hover:bg-[#1769AA] hover:text-white px-3 py-1.5 text-xs font-bold text-slate-700 mt-transition">
                                <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
                                <span>Lihat Invoice</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Clean Empty State -->
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center max-w-lg mx-auto shadow-sm">
                <div class="h-14 w-14 rounded-2xl bg-slate-100 text-[#1769AA] flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="users" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#111827]">Belum Ada Tim Terdaftar</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    Kamu belum mendaftarkan skuad ke turnamen manapun. Cari turnamen terbuka dan daftarkan tim kamu sekarang!
                </p>
                <div class="mt-5">
                    <a href="{{ route('tournaments.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-5 py-2.5 text-xs font-black uppercase tracking-wider text-white shadow-sm">
                        <i data-lucide="trophy" class="w-4 h-4"></i>
                        <span>Cari Turnamen Terbuka</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
