@extends('layouts.public')

@section('title', 'Pengumuman Turnamen — MyTournament')

@section('content')
    @include('captain.partials.subnav', ['title' => 'Pengumuman Penyelenggara'])

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @if ($announcements->isNotEmpty())
            <div class="space-y-4">
                @foreach ($announcements as $announcement)
                    <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 shadow-xl space-y-2">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-[#1E2D4A] text-xs">
                            <span class="font-extrabold text-[#38BDF8] flex items-center gap-1.5">
                                <i data-lucide="megaphone" class="w-4 h-4 text-purple-400"></i>
                                {{ $announcement->tournament?->title }} &bull; ({{ $announcement->tournament?->game?->name }})
                            </span>
                            <span class="text-[#94A3B8]">
                                Diterbitkan: {{ $announcement->published_at ? $announcement->published_at->format('d M Y H:i') : '' }}
                            </span>
                        </div>

                        <h3 class="text-base font-black text-[#F8FAFC]">
                            {{ $announcement->title }}
                        </h3>

                        <div class="text-xs text-[#94A3B8] leading-relaxed whitespace-pre-line pt-1">
                            {{ $announcement->content }}
                        </div>

                        <div class="pt-3 flex items-center justify-between text-[11px] text-[#94A3B8] border-t border-[#1E2D4A]">
                            <span>Oleh: <strong class="text-[#F8FAFC]">{{ $announcement->organizer?->name ?? 'Organizer' }}</strong></span>
                            <a href="{{ route('tournaments.show', $announcement->tournament?->slug ?? '#') }}"
                               class="text-[#38BDF8] font-bold hover:underline">
                                Lihat Halaman Turnamen &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="rounded-2xl border border-dashed border-[#1E2D4A] bg-[#17243A]/60 p-12 text-center max-w-lg mx-auto">
                <div class="h-14 w-14 rounded-2xl bg-[#111C32] border border-[#1E2D4A] text-purple-400 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="megaphone" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#F8FAFC]">Belum Ada Pengumuman</h3>
                <p class="text-xs text-[#94A3B8] mt-1.5 leading-relaxed">
                    Pengumuman resmi dari penyelenggara turnamen yang kamu ikuti akan muncul di sini.
                </p>
                <div class="mt-5">
                    <a href="{{ route('tournaments.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#1769AA] to-[#3B82F6] px-5 py-2.5 text-xs font-black uppercase tracking-wider text-white shadow-md shadow-[#1769AA]/30">
                        <i data-lucide="trophy" class="w-4 h-4"></i>
                        <span>Jelajahi Turnamen</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
