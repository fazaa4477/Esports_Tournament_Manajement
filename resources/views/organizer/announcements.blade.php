@extends('layouts.organizer')

@section('title', 'Pengumuman — Organizer Panel')
@section('page_title', 'Kelola Pengumuman Turnamen')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-black uppercase text-[#F8FAFC]">Pengumuman Penyelenggara</h2>
                <p class="text-xs text-[#94A3B8]">Publikasikan informasi penting, jadwal tanding, dan aturan untuk peserta.</p>
            </div>
            <span class="text-xs text-purple-400 font-mono px-3 py-1.5 rounded-xl bg-[#111C32] border border-[#1E2D4A]">
                CRUD Pengumuman &amp; Draft Aktif pada Tahap 8
            </span>
        </div>

        @if ($announcements->isNotEmpty())
            <div class="space-y-4">
                @foreach ($announcements as $ann)
                    <div class="p-5 rounded-2xl border border-[#1E2D4A] bg-[#17243A] shadow-xl space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-extrabold text-[#38BDF8]">{{ $ann->tournament?->title }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $ann->isPublished() ? 'bg-emerald-950 text-emerald-400' : 'bg-slate-800 text-slate-400' }}">
                                {{ $ann->isPublished() ? 'Dipublikasikan' : 'Draft' }}
                            </span>
                        </div>
                        <h3 class="text-base font-black text-[#F8FAFC]">{{ $ann->title }}</h3>
                        <p class="text-xs text-[#94A3B8] leading-relaxed">{{ $ann->content }}</p>
                    </div>
                @endforeach
            </div>
            <div>{{ $announcements->links() }}</div>
        @else
            <div class="rounded-2xl border border-dashed border-[#1E2D4A] bg-[#17243A]/60 p-12 text-center max-w-lg mx-auto">
                <div class="h-14 w-14 rounded-2xl bg-[#111C32] border border-[#1E2D4A] text-purple-400 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="megaphone" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#F8FAFC]">Belum Ada Pengumuman</h3>
                <p class="text-xs text-[#94A3B8] mt-1.5 leading-relaxed">
                    Fitur pembuatan pengumuman turnamen dan opsi simpan draft dijadwalkan pada Tahap 8.
                </p>
            </div>
        @endif
    </div>
@endsection
