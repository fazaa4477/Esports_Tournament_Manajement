@extends('layouts.public')
@section('title','Live Bracket — '.$tournament->title)
@section('content')
<main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <a href="{{ route('tournaments.show',$tournament->slug) }}" class="text-sm font-bold text-[#1769AA]">← Kembali ke turnamen</a>
    <header class="my-6 rounded-2xl bg-[#0A192F] p-6 text-white"><p class="text-xs font-bold uppercase text-sky-300">Live Bracket · {{ $tournament->game?->name }}</p><h1 class="mt-2 text-2xl font-black">{{ $tournament->title }}</h1></header>
    @forelse($tournament->matches as $match)
        <article class="mb-3 grid gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:grid-cols-[1fr_auto_1fr_auto] sm:items-center"><div><p class="text-xs uppercase text-slate-500">{{ $match->round_name }} · Match {{ $match->match_number }}</p><p class="font-bold {{ $match->winner_team_id === $match->team_a_id ? 'text-emerald-700' : '' }}">{{ $match->teamA?->name ?? ($match->teamASourceMatch ? 'Menunggu Pemenang '.$match->teamASourceMatch->round_name.' Match '.$match->teamASourceMatch->match_number : 'TBA') }} <span class="font-mono">{{ $match->score_a }}</span></p></div><span class="text-xs font-black text-slate-400">VS</span><p class="font-bold {{ $match->winner_team_id === $match->team_b_id ? 'text-emerald-700' : '' }}">{{ $match->teamB?->name ?? ($match->teamBSourceMatch ? 'Menunggu Pemenang '.$match->teamBSourceMatch->round_name.' Match '.$match->teamBSourceMatch->match_number : 'TBA') }} <span class="font-mono">{{ $match->score_b }}</span></p><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold uppercase">{{ $match->status }}</span></article>
    @empty
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center"><p class="font-bold">Bracket belum tersedia</p><p class="mt-1 text-sm text-slate-500">Bagan akan tampil setelah Organizer menambahkan pertandingan.</p></div>
    @endforelse
</main>
@endsection
