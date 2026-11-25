@extends('layouts.organizer')

@section('title', 'Kelola Pertandingan — Organizer Panel')
@section('page_title', 'Manajemen Pertandingan')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-black uppercase text-[#F8FAFC]">Jadwal &amp; Hasil Pertandingan</h2>
                <p class="text-xs text-[#94A3B8]">Atur bagan pertandingan bracket dan input skor per ronde.</p>
            </div>
            <span class="text-xs text-[#38BDF8] font-mono px-3 py-1.5 rounded-xl bg-[#111C32] border border-[#1E2D4A]">
                Logika Bracket &amp; Skor Aktif pada Tahap 7
            </span>
        </div>

        @if ($matches->isNotEmpty())
            <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#111C32] text-[#94A3B8] uppercase text-[10px] font-black border-b border-[#1E2D4A]">
                            <tr>
                                <th class="p-4">Turnamen</th>
                                <th class="p-4">Ronde &amp; Match</th>
                                <th class="p-4">Tim A vs Tim B</th>
                                <th class="p-4">Skor</th>
                                <th class="p-4">Pemenang</th>
                                <th class="p-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1E2D4A]">
                            @foreach ($matches as $m)
                                <tr class="hover:bg-[#111C32]/50 mt-transition">
                                    <td class="p-4 font-bold text-[#F8FAFC]">{{ $m->tournament?->title }}</td>
                                    <td class="p-4 font-mono text-[#38BDF8]">{{ $m->round_name }} #{{ $m->match_number }}</td>
                                    <td class="p-4 font-extrabold text-[#F8FAFC]">
                                        {{ $m->teamA?->name ?? 'TBA' }} vs {{ $m->teamB?->name ?? 'TBA' }}
                                    </td>
                                    <td class="p-4 font-mono font-bold">{{ $m->score_a }} - {{ $m->score_b }}</td>
                                    <td class="p-4 font-bold text-emerald-400">{{ $m->winner?->name ?? '-' }}</td>
                                    <td class="p-4 uppercase text-[10px] font-bold">{{ $m->status }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div>{{ $matches->links() }}</div>
        @else
            <div class="rounded-2xl border border-dashed border-[#1E2D4A] bg-[#17243A]/60 p-12 text-center max-w-lg mx-auto">
                <div class="h-14 w-14 rounded-2xl bg-[#111C32] border border-[#1E2D4A] text-[#38BDF8] flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="swords" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#F8FAFC]">Belum Ada Pertandingan</h3>
                <p class="text-xs text-[#94A3B8] mt-1.5 leading-relaxed">
                    Pertandingan bracket dan round score poin diatur saat turnamen telah memasuki babak ongoing.
                </p>
            </div>
        @endif
    </div>
@endsection
