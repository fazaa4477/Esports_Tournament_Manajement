@extends('layouts.public')

@section('title', 'Live Bracket — '.$tournament->title)

@section('content')
    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('tournaments.show', $tournament->slug) }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#1769AA] hover:text-blue-800">
            <span aria-hidden="true">←</span> Kembali ke turnamen
        </a>

        <header class="my-6 rounded-3xl bg-gradient-to-r from-[#0A192F] via-[#0F2A56] to-[#0A192F] p-6 text-white shadow-lg sm:p-8">
            <p class="text-xs font-bold uppercase tracking-widest text-sky-300">Live Bracket · {{ $tournament->game?->name }}</p>
            <h1 class="mt-2 text-2xl font-black sm:text-3xl">{{ $tournament->title }}</h1>
            <p class="mt-2 text-sm text-slate-300">Single Elimination · diperbarui saat halaman dimuat</p>
        </header>

        @php($rounds = $tournament->matches->sortBy('id')->groupBy('round_name'))
        @forelse ($rounds as $roundName => $roundMatches)
            <section class="mb-8" aria-labelledby="public-round-{{ \Illuminate\Support\Str::slug($roundName) }}">
                <div class="mb-4 flex items-center gap-3">
                    <h2 id="public-round-{{ \Illuminate\Support\Str::slug($roundName) }}" class="text-lg font-black uppercase tracking-wide text-[#0A192F]">{{ $roundName }}</h2>
                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-[#1769AA]">{{ $roundMatches->count() }} match</span>
                    <span class="h-px flex-1 bg-slate-200"></span>
                </div>

                <div class="grid gap-4 lg:grid-cols-2">
                    @foreach ($roundMatches->sortBy('match_number') as $match)
                        @php($hasScore = $match->status === \App\Models\MatchModel::STATUS_COMPLETED || $match->score_a > 0 || $match->score_b > 0)
                        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/80 px-5 py-3">
                                <p class="text-xs font-black uppercase text-[#1769AA]">Match {{ $match->match_number }}</p>
                                <div class="flex items-center gap-2">
                                    @if ($match->scheduled_at)<time datetime="{{ $match->scheduled_at->toIso8601String() }}" class="text-[11px] text-slate-500">{{ $match->scheduled_at->format('d M Y, H:i') }}</time>@endif
                                    <span class="rounded-full px-2.5 py-1 text-[10px] font-black uppercase {{ $match->status === \App\Models\MatchModel::STATUS_COMPLETED ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $match->status }}</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] items-center gap-3 px-5 py-6 text-center">
                                <div class="min-w-0">
                                    <p class="break-words text-sm font-extrabold {{ $match->winner_team_id == $match->team_a_id && $match->winner_team_id ? 'text-emerald-700' : 'text-slate-800' }}">
                                        {{ $match->teamA?->name ?? ($match->teamASourceMatch ? 'Menunggu Pemenang '.$match->teamASourceMatch->round_name.' Match '.$match->teamASourceMatch->match_number : 'Peserta belum ditentukan') }}
                                    </p>
                                    <p class="mt-2 font-mono text-2xl font-black text-[#0A192F]">{{ $hasScore ? $match->score_a : '—' }}</p>
                                    @if ($match->winner_team_id && $match->winner_team_id == $match->team_a_id)<span class="mt-1 inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[9px] font-black uppercase text-emerald-700">Pemenang</span>@endif
                                </div>
                                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">VS</span>
                                <div class="min-w-0">
                                    <p class="break-words text-sm font-extrabold {{ $match->winner_team_id == $match->team_b_id && $match->winner_team_id ? 'text-emerald-700' : 'text-slate-800' }}">
                                        {{ $match->teamB?->name ?? ($match->teamBSourceMatch ? 'Menunggu Pemenang '.$match->teamBSourceMatch->round_name.' Match '.$match->teamBSourceMatch->match_number : 'Peserta belum ditentukan') }}
                                    </p>
                                    <p class="mt-2 font-mono text-2xl font-black text-[#0A192F]">{{ $hasScore ? $match->score_b : '—' }}</p>
                                    @if ($match->winner_team_id && $match->winner_team_id == $match->team_b_id)<span class="mt-1 inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[9px] font-black uppercase text-emerald-700">Pemenang</span>@endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center shadow-sm">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-[#1769AA]"><i data-lucide="trophy" class="h-7 w-7"></i></div>
                <h2 class="font-black text-[#0A192F]">Bracket belum tersedia</h2>
                <p class="mt-1 text-sm text-slate-500">Pertandingan akan tampil setelah Organizer menyusunnya.</p>
            </div>
        @endforelse
    </main>
@endsection
