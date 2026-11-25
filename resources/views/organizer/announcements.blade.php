@extends('layouts.organizer')

@section('title', 'Pengumuman — Organizer Panel')
@section('page_title', 'Kelola Pengumuman Turnamen')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-black uppercase text-[#111827]">Pengumuman Penyelenggara</h2>
                <p class="text-xs text-slate-500">Publikasikan informasi penting, jadwal tanding, dan aturan untuk peserta.</p>
            </div>
            <span class="text-xs text-purple-700 font-mono px-3 py-1.5 rounded-xl bg-purple-50 border border-purple-200">
                CRUD Pengumuman &amp; Draft Aktif pada Tahap 8
            </span>
        </div>

        @if ($announcements->isNotEmpty())
            <div class="space-y-4">
                @foreach ($announcements as $ann)
                    <div class="p-5 rounded-2xl border border-slate-200 bg-white shadow-sm space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-extrabold text-[#1769AA]">{{ $ann->tournament?->title }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $ann->isPublished() ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                                {{ $ann->isPublished() ? 'Dipublikasikan' : 'Draft' }}
                            </span>
                        </div>
                        <h3 class="text-base font-black text-[#111827]">{{ $ann->title }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $ann->content }}</p>
                    </div>
                @endforeach
            </div>
            <div>{{ $announcements->links() }}</div>
        @else
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center max-w-lg mx-auto shadow-sm">
                <div class="h-14 w-14 rounded-2xl bg-slate-100 text-purple-600 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="megaphone" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#111827]">Belum Ada Pengumuman</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    Fitur pembuatan pengumuman turnamen dan opsi simpan draft dijadwalkan pada Tahap 8.
                </p>
            </div>
        @endif
    </div>
@endsection
