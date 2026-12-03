@extends('layouts.organizer')

@section('title', 'Bracket & Klasemen — Organizer Panel')
@section('page_title', 'Visualisasi Bracket & Klasemen')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-black uppercase text-[#111827]">Bracket &amp; Standings Overview</h2>
                <p class="text-xs text-slate-500">Pantau bagan single elimination dan leaderboard poin per turnamen.</p>
            </div>
        </div>

        @if ($tournaments->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($tournaments as $t)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-black uppercase tracking-wider text-[#1769AA]">
                                {{ $t->game?->name }} ({{ ucfirst($t->game?->scoring_type) }})
                            </span>
                            <span class="text-xs font-mono font-bold text-amber-600">
                                Kompetisi {{ $t->status }} · Pendaftaran {{ $t->registration_status }}
                            </span>
                        </div>
                        <h3 class="text-base font-black text-[#111827]">{{ $t->title }}</h3>
                        <p class="text-xs text-slate-500">
                            Maksimal Slot: {{ $t->max_slots }} Tim &bull; Tersedia: {{ $t->remaining_slots }} Slot
                        </p>
                        <div class="flex flex-wrap justify-end gap-4 border-t border-slate-100 pt-3">
                            @if ($t->game?->scoring_type === 'points')
                                <a href="{{ route('organizer.tournaments.points', $t->id) }}" class="flex items-center gap-1 text-xs font-bold text-[#1769AA] hover:underline">
                                    <span>Kelola Points System</span><i data-lucide="settings-2" class="h-3.5 w-3.5"></i>
                                </a>
                            @endif
                            <a href="{{ route('tournaments.show', $t->slug) }}" class="flex items-center gap-1 text-xs font-bold text-[#1769AA] hover:underline">
                                <span>Lihat turnamen</span><i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center max-w-lg mx-auto shadow-sm">
                <div class="h-14 w-14 rounded-2xl bg-slate-100 text-[#1769AA] flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="network" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#111827]">Belum Ada Data Kompetisi</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    Setelah Anda membuat turnamen dan memasukkan skor pertandingan/ronde, visualisasi bracket dan klasemen akan muncul di sini.
                </p>
            </div>
        @endif
    </div>
@endsection
