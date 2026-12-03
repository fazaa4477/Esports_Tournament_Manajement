@extends('layouts.organizer')

@section('title', 'Pengumuman — Organizer Panel')
@section('page_title', 'Kelola Pengumuman Turnamen')

@section('content')
    <div class="space-y-6">
        @if (session('success'))<div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>@endif
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-black uppercase text-[#111827]">Pengumuman Penyelenggara</h2>
                <p class="text-xs text-slate-500">Publikasikan informasi penting, jadwal tanding, dan aturan untuk peserta.</p>
            </div>
            <a href="{{ route('organizer.announcements.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#1769AA] px-4 py-2.5 text-xs font-bold text-white hover:bg-[#145b91]"><i data-lucide="plus" class="h-4 w-4"></i> Buat Pengumuman</a>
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
                        <div class="flex flex-wrap gap-2 pt-2">
                            <a href="{{ route('organizer.announcements.edit', $ann) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Edit</a>
                            @if ($ann->isPublished()) <a href="{{ route('announcements.show', $ann) }}" class="rounded-lg border border-blue-200 px-3 py-2 text-xs font-bold text-[#1769AA] hover:bg-blue-50">Lihat Publik</a> @endif
                            <form method="POST" action="{{ route('organizer.announcements.destroy', $ann) }}" onsubmit="return confirm('Hapus pengumuman ini?')">@csrf @method('DELETE')<button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50">Hapus</button></form>
                        </div>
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
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Mulai dengan membuat pengumuman untuk turnamen yang kamu kelola.</p>
            </div>
        @endif
    </div>
@endsection
