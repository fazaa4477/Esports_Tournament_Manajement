@extends('layouts.organizer')

@section('title', 'Turnamen Saya — Organizer Panel')
@section('page_title', 'Manajemen Turnamen Saya')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-black uppercase text-[#F8FAFC]">Daftar Turnamen</h2>
                <p class="text-xs text-[#94A3B8]">Kelola turnamen yang dibuat oleh akun Organizer Anda.</p>
            </div>
            <span class="text-xs text-[#38BDF8] font-mono px-3 py-1.5 rounded-xl bg-[#111C32] border border-[#1E2D4A]">
                Formulir CRUD Turnamen Aktif pada Tahap 6
            </span>
        </div>

        @if ($tournaments->isNotEmpty())
            <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#111C32] text-[#94A3B8] uppercase text-[10px] font-black border-b border-[#1E2D4A]">
                            <tr>
                                <th class="p-4">Turnamen</th>
                                <th class="p-4">Game</th>
                                <th class="p-4">Prize Pool</th>
                                <th class="p-4">Slot</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1E2D4A]">
                            @foreach ($tournaments as $t)
                                <tr class="hover:bg-[#111C32]/50 mt-transition">
                                    <td class="p-4">
                                        <span class="font-extrabold text-[#F8FAFC] block">{{ $t->title }}</span>
                                        <span class="text-[10px] text-[#94A3B8]">{{ $t->slug }}</span>
                                    </td>
                                    <td class="p-4 font-bold text-[#38BDF8]">{{ $t->game?->name }}</td>
                                    <td class="p-4 font-mono font-bold text-amber-400">Rp {{ number_format($t->prize_pool, 0, ',', '.') }}</td>
                                    <td class="p-4 font-mono text-[#F8FAFC]">{{ $t->remaining_slots }} / {{ $t->max_slots }}</td>
                                    <td class="p-4">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase border {{ $t->status === 'open' ? 'bg-emerald-950 text-emerald-400 border-emerald-500/30' : 'bg-slate-800 text-slate-300 border-slate-700' }}">
                                            {{ $t->status }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right">
                                        <a href="{{ route('tournaments.show', $t->slug) }}" class="text-xs font-bold text-[#38BDF8] hover:underline">
                                            Lihat Publik
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div>{{ $tournaments->links() }}</div>
        @else
            <div class="rounded-2xl border border-dashed border-[#1E2D4A] bg-[#17243A]/60 p-12 text-center max-w-lg mx-auto">
                <div class="h-14 w-14 rounded-2xl bg-[#111C32] border border-[#1E2D4A] text-amber-400 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="trophy" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#F8FAFC]">Belum Ada Turnamen</h3>
                <p class="text-xs text-[#94A3B8] mt-1.5 leading-relaxed">
                    Anda belum membuat turnamen. Modul form pembuatan turnamen (Poster, Biaya, Slot, QRIS, Catatan Pembayaran) dijadwalkan pada Tahap 6.
                </p>
            </div>
        @endif
    </div>
@endsection
