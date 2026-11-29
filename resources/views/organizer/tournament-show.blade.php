@extends('layouts.organizer')
@section('title',$tournament->title.' — Organizer')
@section('page_title','Detail Turnamen')
@section('content')
<div class="space-y-6">
    @if(session('verification_reopened'))
        <div role="status" class="flex gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
            <i data-lucide="circle-check" class="mt-0.5 h-5 w-5 shrink-0"></i>
            <div><h2 class="font-bold">Verifikasi Pembayaran Aktif Kembali</h2><p class="mt-1 text-sm">Jadwal turnamen telah diperbarui. Aksi verifikasi pembayaran dapat dilakukan kembali sebelum waktu mulai yang baru.</p></div>
        </div>
    @endif
    <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><div class="flex flex-wrap items-start justify-between gap-4"><div><h2 class="text-xl font-black">{{ $tournament->title }}</h2><p class="mt-1 text-sm text-slate-500">{{ $tournament->game?->name }} · {{ ucfirst($tournament->status) }}</p></div><div class="flex flex-wrap gap-2"><a class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-bold text-white" href="{{ route('organizer.tournaments.edit',$tournament->id) }}">Edit Turnamen</a>@if($tournament->status===\App\Models\Tournament::STATUS_FINISHED)<form method="POST" action="{{ route('organizer.tournaments.reopen',$tournament->id) }}" onsubmit="return confirm('Buka kembali turnamen ini dengan status ongoing?')">@csrf<button class="rounded-lg border border-amber-300 bg-amber-50 px-4 py-2 text-sm font-bold text-amber-900">Buka Kembali Turnamen</button></form>@endif</div></div>
        <div class="grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-4"><p class="rounded-xl bg-slate-50 p-3">Biaya: Rp {{ number_format($tournament->entry_fee,0,',','.') }}</p><p class="rounded-xl bg-slate-50 p-3">Prize: Rp {{ number_format($tournament->prize_pool,0,',','.') }}</p><p class="rounded-xl bg-slate-50 p-3">Slot tersisa: {{ $tournament->remaining_slots }}/{{ $tournament->max_slots }}</p><p class="rounded-xl bg-slate-50 p-3">Roster: {{ $tournament->core_players_per_team }} inti + maks. {{ $tournament->max_substitutes_per_team }} cadangan</p></div>
        <p class="text-sm text-slate-600">Open Registration: {{ $tournament->open_registration_at?->format('d M Y H:i') ?? '—' }} · Tutup: {{ $tournament->close_registration_at?->format('d M Y H:i') ?? '—' }}</p><p class="whitespace-pre-line text-sm text-slate-600">{{ $tournament->description }}</p>
        @if($tournament->poster_path)<img class="max-h-72 rounded-xl" src="{{ asset('storage/'.$tournament->poster_path) }}" alt="Poster turnamen">@endif
        <a class="inline-flex rounded-lg border px-4 py-2 text-sm font-bold" href="{{ route('tournaments.show',$tournament->slug) }}">Lihat halaman publik</a>
    </section>
    <section class="space-y-4"><header><h2 class="text-lg font-black">Tim dan roster pendaftar</h2><p class="text-sm text-slate-500">Riwayat tim tetap terlihat, termasuk percobaan yang ditolak atau kedaluwarsa.</p></header>
        @forelse($tournament->teams as $team)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><div class="flex flex-wrap justify-between gap-3"><div><h3 class="font-black">{{ $team->name }} <span class="font-mono text-[#1769AA]">[{{ $team->tag }}]</span></h3><p class="text-xs text-slate-500">Captain: {{ $team->captain?->name }} · Kontak: {{ $team->contact_phone }}</p></div><span class="h-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-bold uppercase">{{ $team->registration?->status ?? 'Tanpa registrasi' }}</span></div>
                @if($team->players->isNotEmpty())<div class="mt-4 grid gap-4 md:grid-cols-2"><div><h4 class="mb-2 text-xs font-black uppercase text-[#1769AA]">Pemain inti</h4><ul class="space-y-2">@forelse($team->players->where('player_type','starter') as $player)<li class="rounded-lg bg-slate-50 p-3 text-sm"><b>{{ $player->name }}</b> · {{ $player->nickname }}<span class="block text-xs text-slate-500">{{ $player->role }}</span></li>@empty<li class="text-xs text-slate-400">Belum ada data.</li>@endforelse</ul></div><div><h4 class="mb-2 text-xs font-black uppercase text-[#1769AA]">Pemain cadangan</h4><ul class="space-y-2">@forelse($team->players->where('player_type','reserve') as $player)<li class="rounded-lg bg-slate-50 p-3 text-sm"><b>{{ $player->name }}</b> · {{ $player->nickname }}<span class="block text-xs text-slate-500">{{ $player->role }}</span></li>@empty<li class="text-xs text-slate-400">Tidak ada pemain cadangan.</li>@endforelse</ul></div></div>@else<p class="mt-3 rounded-lg bg-slate-50 p-3 text-xs text-slate-500">Roster lama: <span class="whitespace-pre-line">{{ $team->roster }}</span></p>@endif
            </article>
        @empty<div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Belum ada tim yang mendaftar.</div>@endforelse
    </section>
</div>
@endsection
