@extends('layouts.organizer')

@section('title', 'Kelola Pertandingan — Organizer Panel')
@section('page_title', 'Manajemen Pertandingan')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-black uppercase text-[#111827]">Jadwal &amp; Hasil Pertandingan</h2>
                <p class="text-xs text-slate-500">Atur bagan pertandingan bracket dan input skor per ronde.</p>
            </div>
            <span class="text-xs text-[#1769AA] font-mono px-3 py-1.5 rounded-xl bg-blue-50 border border-blue-200">
                Logika Bracket &amp; Skor Aktif pada Tahap 7
            </span>
        </div>

        @if ($matches->isNotEmpty())
            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-extrabold border-b border-slate-200">
                            <tr>
                                <th class="p-4">Turnamen</th>
                                <th class="p-4">Ronde &amp; Match</th>
                                <th class="p-4">Tim A vs Tim B</th>
                                <th class="p-4">Skor</th>
                                <th class="p-4">Pemenang</th>
                                <th class="p-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($matches as $m)
                                <tr class="hover:bg-slate-50 mt-transition">
                                    <td class="p-4 font-bold text-[#111827]">{{ $m->tournament?->title }}</td>
                                    <td class="p-4 font-mono text-[#1769AA]">{{ $m->round_name }} #{{ $m->match_number }}</td>
                                    <td class="p-4 font-extrabold text-[#111827]">
                                        {{ $m->teamA?->name ?? ($m->teamASourceMatch ? 'Menunggu Pemenang '.$m->teamASourceMatch->round_name.' Match '.$m->teamASourceMatch->match_number : 'TBA') }}
                                        vs
                                        {{ $m->teamB?->name ?? ($m->teamBSourceMatch ? 'Menunggu Pemenang '.$m->teamBSourceMatch->round_name.' Match '.$m->teamBSourceMatch->match_number : 'TBA') }}
                                    </td>
                                    <td class="p-4 font-mono font-bold">{{ $m->score_a }} - {{ $m->score_b }}</td>
                                    <td class="p-4 font-bold text-emerald-600">{{ $m->winner?->name ?? '-' }}</td>
                                    <td class="p-4 uppercase text-[10px] font-bold">{{ $m->status }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div>{{ $matches->links() }}</div>
        @else
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center max-w-lg mx-auto shadow-sm">
                <div class="h-14 w-14 rounded-2xl bg-slate-100 text-[#1769AA] flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="swords" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#111827]">Belum Ada Pertandingan</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    Pertandingan bracket dan skor ronde diatur saat turnamen telah memasuki babak ongoing.
                </p>
            </div>
        @endif
    </div>
@endsection
