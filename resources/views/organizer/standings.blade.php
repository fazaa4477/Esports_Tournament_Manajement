@extends('layouts.organizer')

@section('title', 'Bracket & Klasemen — Organizer Panel')
@section('page_title', 'Visualisasi Bracket & Klasemen')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-black uppercase text-[#F8FAFC]">Bracket &amp; Standings Overview</h2>
                <p class="text-xs text-[#94A3B8]">Pantau bagan single elimination dan leaderboard poin per turnamen.</p>
            </div>
            <span class="text-xs text-cyan-400 font-mono px-3 py-1.5 rounded-xl bg-[#111C32] border border-[#1E2D4A]">
                Visualisasi Dinamis Aktif pada Tahap 7
            </span>
        </div>

        @if ($tournaments->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($tournaments as $t)
                    <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 shadow-xl space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-black uppercase tracking-wider text-[#38BDF8]">
                                {{ $t->game?->name }} ({{ ucfirst($t->game?->scoring_type) }})
                            </span>
                            <span class="text-xs font-mono font-bold text-amber-400">
                                {{ $t->status }}
                            </span>
                        </div>
                        <h3 class="text-base font-black text-[#F8FAFC]">{{ $t->title }}</h3>
                        <p class="text-xs text-[#94A3B8]">
                            Maksimal Slot: {{ $t->max_slots }} Tim &bull; Tersedia: {{ $t->remaining_slots }} Slot
                        </p>
                        <div class="pt-3 border-t border-[#1E2D4A] flex justify-end">
                            <a href="{{ route('tournaments.show', $t->slug) }}"
                               class="text-xs font-bold text-[#38BDF8] hover:underline flex items-center gap-1">
                                <span>Buka Live View</span>
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-[#1E2D4A] bg-[#17243A]/60 p-12 text-center max-w-lg mx-auto">
                <div class="h-14 w-14 rounded-2xl bg-[#111C32] border border-[#1E2D4A] text-cyan-400 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="network" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#F8FAFC]">Belum Ada Data Kompetisi</h3>
                <p class="text-xs text-[#94A3B8] mt-1.5 leading-relaxed">
                    Setelah Anda membuat turnamen dan memasukkan skor pertandingan/ronde, visualisasi bracket dan klasemen akan muncul di sini.
                </p>
            </div>
        @endif
    </div>
@endsection
