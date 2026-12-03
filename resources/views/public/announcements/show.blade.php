@extends('layouts.public')
@section('title', $announcement->title.' — MyTournament')
@section('content')
<main class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
    <a href="{{ route('announcements.index') }}" class="text-sm font-bold text-[#1769AA] hover:underline">← Semua Pengumuman</a>
    <article class="mt-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
        <p class="text-xs font-bold uppercase tracking-wide text-[#1769AA]">{{ $announcement->tournament?->title ?? 'Turnamen' }}</p>
        <h1 class="mt-2 text-2xl font-black leading-tight text-[#0A192F] sm:text-3xl">{{ $announcement->title }}</h1>
        <p class="mt-3 text-xs text-slate-500">Dipublikasikan {{ $announcement->published_at?->format('d M Y, H:i') }}</p>
        <div class="mt-7 whitespace-pre-line text-sm leading-7 text-slate-700">{{ $announcement->content }}</div>
        @if ($announcement->tournament)
            <a class="mt-8 inline-flex rounded-xl bg-[#1769AA] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#145b91]" href="{{ route('tournaments.show', $announcement->tournament->slug) }}">Lihat Turnamen</a>
        @endif
    </article>
</main>
@endsection
