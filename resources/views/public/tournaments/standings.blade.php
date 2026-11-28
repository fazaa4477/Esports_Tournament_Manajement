@extends('layouts.public')
@section('title','Live Standings — '.$tournament->title)
@section('content')
<main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <a href="{{ route('tournaments.show',$tournament->slug) }}" class="text-sm font-bold text-[#1769AA]">← Kembali ke turnamen</a>
    <header class="my-6 rounded-2xl bg-[#0A192F] p-6 text-white"><p class="text-xs font-bold uppercase text-sky-300">Live Standings · {{ $tournament->game?->name }}</p><h1 class="mt-2 text-2xl font-black">{{ $tournament->title }}</h1></header>
    <section class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        @if($standings->isNotEmpty())
            <table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="p-4">Rangking</th><th class="p-4">Tim</th><th class="p-4 text-center">Placement</th><th class="p-4 text-center">Kill</th><th class="p-4 text-right">Total Poin</th></tr></thead><tbody class="divide-y divide-slate-100">
                @foreach($standings as $index=>$score)<tr><td class="p-4 font-bold text-[#1769AA]">#{{ $index+1 }}</td><td class="p-4 font-bold">{{ $score['team']?->name ?? 'Tim tidak tersedia' }}</td><td class="p-4 text-center">{{ $score['placement_points'] }}</td><td class="p-4 text-center">{{ $score['kill_points'] }}</td><td class="p-4 text-right font-black">{{ $score['total_points'] }}</td></tr>@endforeach
            </tbody></table>
        @else
            <div class="p-12 text-center text-slate-500"><p class="font-bold text-slate-800">Klasemen belum tersedia</p><p class="mt-1 text-sm">Data poin akan muncul setelah Organizer memasukkan skor pertandingan.</p></div>
        @endif
    </section>
</main>
@endsection
