@extends('layouts.public')

@section('title', 'Live Standings — '.$tournament->title)

@section('content')
    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('tournaments.show', $tournament->slug) }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#1769AA] hover:text-blue-800">← Kembali ke turnamen</a>
        <header class="my-6 rounded-3xl bg-gradient-to-r from-[#0A192F] via-[#0F2A56] to-[#0A192F] p-6 text-white shadow-lg sm:p-8">
            <p class="text-xs font-bold uppercase tracking-widest text-sky-300">Live Standings · {{ $tournament->game?->name }}</p>
            <h1 class="mt-2 text-2xl font-black sm:text-3xl">{{ $tournament->title }}</h1>
            <p class="mt-2 text-sm text-slate-300">Klasemen diperbarui saat halaman dimuat.</p>
        </header>

        @if ($standings->isNotEmpty())
            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500">
                        <tr><th class="p-4">Rank</th><th class="p-4">Tim</th><th class="p-4 text-center">Placement</th><th class="p-4 text-center">Kill</th><th class="p-4 text-center">{{ $winLabel }}</th><th class="p-4 text-right">Total Poin</th><th class="p-4">Rincian ronde</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($standings as $score)
                            <tr class="align-top hover:bg-slate-50/70">
                                <td class="p-4 font-black text-[#1769AA]">#{{ $score['rank'] }}</td>
                                <td class="p-4 font-bold text-slate-800">{{ $score['team']->name }}</td>
                                <td class="p-4 text-center">{{ $score['placement_points'] }}</td>
                                <td class="p-4 text-center">{{ $score['kill_points'] }}</td>
                                <td class="p-4 text-center">{{ $score['win_count'] }}</td>
                                <td class="p-4 text-right font-black text-[#0A192F]">{{ $score['total_points'] }}</td>
                                <td class="p-4">
                                    @if (count($score['rounds']))
                                        <details class="min-w-40">
                                            <summary class="cursor-pointer text-xs font-bold text-[#1769AA]">Lihat detail</summary>
                                            <div class="mt-2 space-y-2">
                                                @foreach ($score['rounds'] as $roundNumber => $round)
                                                    <div class="rounded-lg bg-slate-50 p-2 text-[11px] text-slate-600">
                                                        <p class="font-bold text-slate-800">Ronde {{ $roundNumber }} · {{ $round['total_points'] }} poin</p>
                                                        <p>Rank {{ $round['placement_rank'] ?? '—' }} ({{ $round['placement_points'] }} placement) · {{ $round['kill_count'] ?? '—' }} kill ({{ $round['kill_points'] }} poin)</p>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </details>
                                    @else
                                        <span class="text-xs text-slate-400">Belum ada hasil</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500">
                <p class="font-bold text-slate-800">Belum ada tim terverifikasi</p>
                <p class="mt-1 text-sm">Tim yang registrasinya telah diverifikasi akan muncul di Live Standings.</p>
            </div>
        @endif
    </main>
@endsection
