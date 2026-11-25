@extends('layouts.public')

@section('title', 'Pengumuman Turnamen — MyTournament')

@section('content')
    @include('captain.partials.subnav', ['title' => 'Pengumuman Penyelenggara'])

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @if ($announcements->isNotEmpty())
            <div class="space-y-4">
                @foreach ($announcements as $announcement)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-2">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100 text-xs">
                            <span class="font-extrabold text-[#1769AA] flex items-center gap-1.5">
                                <i data-lucide="megaphone" class="w-4 h-4 text-purple-600"></i>
                                {{ $announcement->tournament?->title }} &bull; ({{ $announcement->tournament?->game?->name }})
                            </span>
                            <span class="text-slate-400">
                                Diterbitkan: {{ $announcement->published_at ? $announcement->published_at->format('d M Y H:i') : '' }}
                            </span>
                        </div>

                        <h3 class="text-base font-black text-[#111827]">
                            {{ $announcement->title }}
                        </h3>

                        <div class="text-xs text-slate-600 leading-relaxed whitespace-pre-line pt-1">
                            {{ $announcement->content }}
                        </div>

                        <div class="pt-3 flex items-center justify-between text-[11px] text-slate-500 border-t border-slate-100">
                            <span>Penyelenggara: <strong class="text-[#111827]">{{ $announcement->organizer?->name ?? 'Organizer' }}</strong></span>
                            <a href="{{ route('tournaments.show', $announcement->tournament?->slug ?? '#') }}"
                               class="text-[#1769AA] font-bold hover:underline">
                                Lihat Halaman Turnamen &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Clean Empty State -->
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center max-w-lg mx-auto shadow-sm">
                <div class="h-14 w-14 rounded-2xl bg-slate-100 text-purple-600 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="megaphone" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#111827]">Belum Ada Pengumuman</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    Pengumuman resmi dari penyelenggara turnamen yang kamu ikuti akan muncul di sini.
                </p>
                <div class="mt-5">
                    <a href="{{ route('tournaments.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-5 py-2.5 text-xs font-black uppercase tracking-wider text-white shadow-sm">
                        <i data-lucide="trophy" class="w-4 h-4"></i>
                        <span>Jelajahi Turnamen</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
