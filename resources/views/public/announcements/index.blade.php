@extends('layouts.public')
@section('title', 'Pengumuman Turnamen — MyTournament')
@section('content')
<main class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-6"><p class="text-xs font-bold uppercase tracking-wider text-[#1769AA]">Informasi Resmi</p><h1 class="mt-1 text-2xl font-black text-[#0A192F]">Pengumuman Turnamen</h1></div>
    <div class="space-y-4">
        @forelse ($announcements as $announcement)
            <a href="{{ route('announcements.show', $announcement) }}" class="block rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-blue-200 hover:shadow-md">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500"><span class="font-bold text-[#1769AA]">{{ $announcement->tournament?->title ?? 'Turnamen' }}</span><time>{{ $announcement->published_at?->format('d M Y H:i') }}</time></div>
                <h2 class="mt-2 text-lg font-extrabold text-[#0A192F]">{{ $announcement->title }}</h2><p class="mt-1 line-clamp-3 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $announcement->content }}</p>
            </a>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">Belum ada pengumuman yang dipublikasikan.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $announcements->links() }}</div>
</main>
@endsection
