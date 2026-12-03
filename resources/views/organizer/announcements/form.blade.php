@extends('layouts.organizer')

@section('title', ($announcement->exists ? 'Edit' : 'Buat').' Pengumuman — MyTournament')
@section('page_title', $announcement->exists ? 'Edit Pengumuman' : 'Buat Pengumuman')

@section('content')
<div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
    <form method="POST" action="{{ $announcement->exists ? route('organizer.announcements.update', $announcement) : route('organizer.announcements.store') }}" class="space-y-5">
        @csrf
        @if ($announcement->exists) @method('PUT') @endif
        <div>
            <label for="tournament_id" class="mb-1 block text-sm font-bold text-slate-700">Turnamen</label>
            <select id="tournament_id" name="tournament_id" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#1769AA] focus:outline-none focus:ring-2 focus:ring-blue-100">
                <option value="">Pilih turnamen</option>
                @foreach ($tournaments as $tournament)
                    <option value="{{ $tournament->id }}" @selected(old('tournament_id', $announcement->tournament_id) == $tournament->id)>{{ $tournament->title }}</option>
                @endforeach
            </select>
            @error('tournament_id')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="title" class="mb-1 block text-sm font-bold text-slate-700">Judul</label>
            <input id="title" name="title" value="{{ old('title', $announcement->title) }}" required maxlength="180" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#1769AA] focus:outline-none focus:ring-2 focus:ring-blue-100">
            @error('title')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="content" class="mb-1 block text-sm font-bold text-slate-700">Isi Pengumuman</label>
            <textarea id="content" name="content" rows="8" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#1769AA] focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('content', $announcement->content) }}</textarea>
            @error('content')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="publication_status" class="mb-1 block text-sm font-bold text-slate-700">Status</label>
            <select id="publication_status" name="publication_status" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#1769AA] focus:outline-none focus:ring-2 focus:ring-blue-100">
                <option value="draft" @selected(old('publication_status', $announcement->isPublished() ? 'published' : 'draft') === 'draft')>Draft</option>
                <option value="published" @selected(old('publication_status', $announcement->isPublished() ? 'published' : 'draft') === 'published')>Published</option>
            </select>
            <p class="mt-1 text-xs text-slate-500">Notifikasi dikirim saat draft pertama kali dipublikasikan.</p>
            @error('publication_status')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div class="flex flex-wrap gap-3 border-t border-slate-100 pt-5">
            <button class="rounded-xl bg-[#1769AA] px-5 py-3 text-sm font-bold text-white hover:bg-[#145b91]">Simpan Pengumuman</button>
            <a href="{{ route('organizer.announcements') }}" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-50">Batal</a>
        </div>
    </form>
</div>
@endsection
